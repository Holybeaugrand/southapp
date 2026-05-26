<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Mail;
use Throwable;

class SmtpSetting extends Model
{
    protected $fillable = ['key', 'value'];

    protected static ?array $storedCache = null;

    protected static ?array $baselineConfig = null;

    public const CONFIG_KEYS = [
        'enabled',
        'transport',
        'host',
        'port',
        'encryption',
        'username',
        'password',
        'timeout',
        'local_domain',
        'from_name',
        'from_address',
        'reply_to_name',
        'reply_to_address',
    ];

    public const DIAGNOSTIC_KEYS = [
        'last_tested_at',
        'last_test_status',
        'last_test_recipient',
        'last_test_message',
    ];

    public static function defaults(): array
    {
        $smtp = config('mail.mailers.smtp', []);
        $from = config('mail.from', []);
        $replyTo = config('mail.reply_to', []);

        return [
            'enabled'   => '0',
            'transport' => 'smtp',
            'host' => data_get($smtp, 'host', '127.0.0.1'),
            'port' => (string) data_get($smtp, 'port', 2525),
            'encryption' => data_get($smtp, 'scheme') ?: 'tls',
            'username' => data_get($smtp, 'username', ''),
            'password' => '',
            'timeout' => (string) data_get($smtp, 'timeout', 30),
            'local_domain' => data_get($smtp, 'local_domain') ?: parse_url((string) config('app.url', 'http://localhost'), PHP_URL_HOST) ?: 'localhost',
            'from_name' => data_get($from, 'name', config('app.name', 'SouthApp')),
            'from_address' => data_get($from, 'address', 'hello@example.com'),
            'reply_to_name' => data_get($replyTo, 'name', ''),
            'reply_to_address' => data_get($replyTo, 'address', ''),
            'last_tested_at' => null,
            'last_test_status' => null,
            'last_test_recipient' => null,
            'last_test_message' => null,
        ];
    }

    protected static function stored(): array
    {
        if (static::$storedCache !== null) {
            return static::$storedCache;
        }

        try {
            $rows = static::query()->get(['key', 'value']);
        } catch (Throwable) {
            return static::$storedCache = [];
        }

        $settings = [];

        foreach ($rows as $row) {
            $settings[$row->key] = static::restoreValue($row->key, $row->value);
        }

        return static::$storedCache = $settings;
    }

    public static function effective(): array
    {
        return array_replace(static::defaults(), static::stored());
    }

    public static function get(string $key, mixed $default = null): mixed
    {
        $settings = static::effective();

        return $settings[$key] ?? $default;
    }

    public static function set(string $key, mixed $value): void
    {
        static::updateOrCreate(
            ['key' => $key],
            ['value' => static::prepareValue($key, $value)]
        );

        static::flushCache();
    }

    public static function setMany(array $values): void
    {
        foreach ($values as $key => $value) {
            static::updateOrCreate(
                ['key' => $key],
                ['value' => static::prepareValue($key, $value)]
            );
        }

        static::flushCache();
    }

    public static function clearAll(): void
    {
        try {
            static::query()->delete();
        } catch (Throwable) {
            // Ignore missing-table errors during boot / tests.
        }

        static::flushCache();
    }

    public static function flushCache(): void
    {
        static::$storedCache = null;
    }

    public static function resetRuntimeState(): void
    {
        static::$storedCache = null;
        static::$baselineConfig = null;
    }

    public static function hasCustomConfig(): bool
    {
        $stored = static::stored();

        foreach (static::CONFIG_KEYS as $key) {
            if (array_key_exists($key, $stored)) {
                return true;
            }
        }

        return false;
    }

    public static function isEnabled(): bool
    {
        return static::get('enabled', '0') === '1';
    }

    public static function isConfigured(): bool
    {
        if (! static::hasCustomConfig() || ! static::isEnabled()) {
            return false;
        }

        $transport = static::get('transport', 'smtp');

        // Non-SMTP transports do not require a host/port — they are valid when enabled.
        if (in_array($transport, ['mail', 'sendmail'], true)) {
            return true;
        }

        return trim((string) static::get('host', '')) !== '';
    }

    protected static function baselineConfig(): array
    {
        if (static::$baselineConfig !== null) {
            return static::$baselineConfig;
        }

        return static::$baselineConfig = [
            'default' => config('mail.default'),
            'smtp' => config('mail.mailers.smtp', []),
            'from' => config('mail.from', []),
            'reply_to' => config('mail.reply_to', null),
        ];
    }

    public static function applyToConfig(): array
    {
        $settings = static::effective();
        $baseline = static::baselineConfig();

        if (! static::hasCustomConfig()) {
            config([
                'mail.default' => $baseline['default'],
                'mail.mailers.smtp' => $baseline['smtp'],
                'mail.from' => $baseline['from'],
                'mail.reply_to' => $baseline['reply_to'],
            ]);

            static::forgetMailers();

            return $settings;
        }

        $smtpFrom = [
            'address' => $settings['from_address'] ?: data_get($baseline['from'], 'address', config('mail.from.address')),
            'name' => $settings['from_name'] ?: data_get($baseline['from'], 'name', config('mail.from.name')),
        ];

        $smtpReplyTo = $settings['reply_to_address']
            ? [
                'address' => $settings['reply_to_address'],
                'name' => $settings['reply_to_name'] ?: null,
            ]
            : null;

        $transport = $settings['transport'] ?? 'smtp';

        // ── Non-SMTP transports bypass outbound port restrictions (e.g. Hostinger shared hosting) ──
        if (in_array($transport, ['mail', 'sendmail'], true)) {
            $smtpFrom = [
                'address' => $settings['from_address'] ?: data_get($baseline['from'], 'address', config('mail.from.address')),
                'name'    => $settings['from_name']    ?: data_get($baseline['from'], 'name',    config('mail.from.name')),
            ];
            config([
                'mail.default'        => $transport,
                'mail.from'           => $smtpFrom,
                'mail.mailers.mail'   => ['transport' => 'mail'],
                'mail.mailers.sendmail' => [
                    'transport' => 'sendmail',
                    'path'      => '/usr/sbin/sendmail -bs -i',
                ],
            ]);
            static::forgetMailers();
            return $settings;
        }

        $smtpConfig = array_filter([
            'transport' => 'smtp',
            'host' => $settings['host'] ?: data_get($baseline['smtp'], 'host', '127.0.0.1'),
            'port' => (int) ($settings['port'] ?: data_get($baseline['smtp'], 'port', 2525)),
            'username' => $settings['username'] !== '' ? $settings['username'] : data_get($baseline['smtp'], 'username'),
            'password' => $settings['password'] !== '' ? $settings['password'] : data_get($baseline['smtp'], 'password'),
            'timeout' => $settings['timeout'] !== '' ? (int) $settings['timeout'] : data_get($baseline['smtp'], 'timeout'),
            'local_domain' => $settings['local_domain'] ?: data_get($baseline['smtp'], 'local_domain', parse_url((string) config('app.url', 'http://localhost'), PHP_URL_HOST) ?: 'localhost'),
            'scheme' => static::encryptionToScheme($settings['encryption']),
            'from' => $smtpFrom,
            'reply_to' => $smtpReplyTo,
        ], static fn ($value) => ! is_null($value) && $value !== '');

        config([
            'mail.mailers.smtp' => $smtpConfig,
        ]);

        if (static::isConfigured()) {
            config([
                'mail.default' => 'smtp',
                'mail.from' => $smtpFrom,
                'mail.reply_to' => $smtpReplyTo ?: $baseline['reply_to'],
            ]);
        } else {
            config([
                'mail.default' => $baseline['default'],
                'mail.from' => $baseline['from'],
                'mail.reply_to' => $baseline['reply_to'],
            ]);
        }

        static::forgetMailers();

        return $settings;
    }

    /**
     * Map the admin-facing encryption label to the Symfony Mailer DSN scheme.
     *
     * Symfony Mailer (Laravel 9+) only accepts:
     *   "smtp"  — plain SMTP; STARTTLS is negotiated automatically (port 587)
     *   "smtps" — implicit TLS wrapper (port 465, formerly called "ssl")
     *
     * Passing "ssl" directly throws:
     *   The "ssl" scheme is not supported; supported schemes for mailer "smtp" are: "smtp", "smtps"
     */
    public static function encryptionToScheme(?string $encryption): ?string
    {
        return match ($encryption) {
            'ssl'  => 'smtps',   // port 465 — implicit TLS
            'tls'  => 'smtp',    // port 587 — STARTTLS (negotiated)
            default => null,     // 'none' or empty — plain smtp, no encryption
        };
    }

    protected static function prepareValue(string $key, mixed $value): mixed
    {
        if ($key === 'password' && $value !== null && $value !== '') {
            return encrypt((string) $value);
        }

        return $value;
    }

    protected static function restoreValue(string $key, mixed $value): mixed
    {
        if ($key !== 'password' || ! is_string($value) || $value === '') {
            return $value;
        }

        try {
            return decrypt($value);
        } catch (Throwable) {
            return $value;
        }
    }

    protected static function forgetMailers(): void
    {
        if (app()->bound('mail.manager')) {
            Mail::forgetMailers();
        }
    }

    // ── Provider Presets ─────────────────────────────────────────────────────
    /**
     * Pre-configured templates for common SMTP providers.
     * Each entry returns connection defaults that the admin only needs to
     * fill the username/password for.
     */
    public static function providerPresets(): array
    {
        return [
            'hostinger' => [
                'name'        => 'Hostinger',
                'tagline'     => 'cPanel / Plesk / Shared Hosting',
                'icon'        => 'bi-hdd-network',
                'color'       => '#673de6',
                'host'        => 'smtp.hostinger.com',
                'port'        => '465',
                'encryption'  => 'ssl',
                'transport'   => 'smtp',
                'help'        => 'Use the full mailbox address as the username and the mailbox password as the password.',
            ],
            'namecheap' => [
                'name'        => 'Namecheap Private Email',
                'tagline'     => 'Shared / Business Hosting',
                'icon'        => 'bi-hdd-network',
                'color'       => '#de3723',
                'host'        => 'mail.privateemail.com',
                'port'        => '465',
                'encryption'  => 'ssl',
                'transport'   => 'smtp',
                'help'        => 'Use your full email address as username. Port 587 with TLS also works.',
            ],
            'gmail' => [
                'name'        => 'Gmail / Google Workspace',
                'tagline'     => 'App password required',
                'icon'        => 'bi-google',
                'color'       => '#ea4335',
                'host'        => 'smtp.gmail.com',
                'port'        => '587',
                'encryption'  => 'tls',
                'transport'   => 'smtp',
                'help'        => 'Enable 2FA on your Google account, then generate an App Password and use it here.',
            ],
            'outlook' => [
                'name'        => 'Outlook / Microsoft 365',
                'tagline'     => 'office365 / outlook.com',
                'icon'        => 'bi-microsoft',
                'color'       => '#0078d4',
                'host'        => 'smtp.office365.com',
                'port'        => '587',
                'encryption'  => 'tls',
                'transport'   => 'smtp',
                'help'        => 'Use your Microsoft 365 address. Modern auth may require an app password.',
            ],
            'zoho' => [
                'name'        => 'Zoho Mail',
                'tagline'     => 'EU / IN / US regions',
                'icon'        => 'bi-mailbox',
                'color'       => '#e42527',
                'host'        => 'smtp.zoho.com',
                'port'        => '465',
                'encryption'  => 'ssl',
                'transport'   => 'smtp',
                'help'        => 'Replace host with smtp.zoho.eu or smtp.zoho.in for those regions.',
            ],
            'sendgrid' => [
                'name'        => 'SendGrid',
                'tagline'     => 'Transactional API',
                'icon'        => 'bi-send',
                'color'       => '#1a82e2',
                'host'        => 'smtp.sendgrid.net',
                'port'        => '587',
                'encryption'  => 'tls',
                'transport'   => 'smtp',
                'help'        => 'Username is the literal string "apikey". Password is your SendGrid API key.',
            ],
            'mailgun' => [
                'name'        => 'Mailgun',
                'tagline'     => 'Transactional SMTP',
                'icon'        => 'bi-bullseye',
                'color'       => '#f24e26',
                'host'        => 'smtp.mailgun.org',
                'port'        => '587',
                'encryption'  => 'tls',
                'transport'   => 'smtp',
                'help'        => 'Username: postmaster@<your-domain>. Password: SMTP credential from Mailgun.',
            ],
            'postmark' => [
                'name'        => 'Postmark',
                'tagline'     => 'High-deliverability transactional',
                'icon'        => 'bi-envelope-fill',
                'color'       => '#ffde00',
                'host'        => 'smtp.postmarkapp.com',
                'port'        => '587',
                'encryption'  => 'tls',
                'transport'   => 'smtp',
                'help'        => 'Username and password are both your Server API Token.',
            ],
            'brevo' => [
                'name'        => 'Brevo (Sendinblue)',
                'tagline'     => 'Marketing + transactional',
                'icon'        => 'bi-stars',
                'color'       => '#0092ff',
                'host'        => 'smtp-relay.brevo.com',
                'port'        => '587',
                'encryption'  => 'tls',
                'transport'   => 'smtp',
                'help'        => 'Username: your Brevo login email. Password: SMTP key from Brevo console.',
            ],
            'ses' => [
                'name'        => 'Amazon SES',
                'tagline'     => 'AWS Simple Email Service',
                'icon'        => 'bi-cloud-fill',
                'color'       => '#ff9900',
                'host'        => 'email-smtp.us-east-1.amazonaws.com',
                'port'        => '587',
                'encryption'  => 'tls',
                'transport'   => 'smtp',
                'help'        => 'Replace region in host. Generate SMTP credentials from the SES console.',
            ],
            'sendmail' => [
                'name'        => 'PHP mail() / Sendmail',
                'tagline'     => 'Local server / cPanel default',
                'icon'        => 'bi-server',
                'color'       => '#6b7280',
                'host'        => '',
                'port'        => '',
                'encryption'  => 'none',
                'transport'   => 'sendmail',
                'help'        => 'Uses the server\'s mail binary. No host/port needed but deliverability depends on server reputation.',
            ],
        ];
    }

    /**
     * Apply a provider preset to the current configuration without overwriting
     * the username/password fields (those are user-specific).
     */
    public static function applyPreset(string $key): array
    {
        $presets = static::providerPresets();
        $preset  = $presets[$key] ?? null;

        if (!$preset) {
            return ['ok' => false, 'message' => 'Unknown provider preset.'];
        }

        static::setMany([
            'transport'   => $preset['transport'],
            'host'        => $preset['host'],
            'port'        => $preset['port'],
            'encryption'  => $preset['encryption'],
        ]);

        return [
            'ok'      => true,
            'message' => "{$preset['name']} preset applied. Now enter your credentials and save.",
            'preset'  => $preset,
        ];
    }

    /**
     * Quick connection health summary used by the admin dashboard.
     */
    public static function healthSummary(): array
    {
        $cfg = static::effective();
        $issues = [];

        if (config('mail.default') === 'log') {
            $issues[] = 'MAIL_MAILER is set to "log" — emails are written to logs only';
        }
        if (empty($cfg['host']) && ($cfg['transport'] ?? '') === 'smtp') {
            $issues[] = 'SMTP host is not set';
        }
        if (empty($cfg['from_address'])) {
            $issues[] = 'From address is empty';
        }
        if (!empty($cfg['last_test_status']) && $cfg['last_test_status'] === 'failed') {
            $issues[] = 'Last delivery test failed: ' . ($cfg['last_test_message'] ?? 'see logs');
        }

        return [
            'healthy'   => empty($issues),
            'issues'    => $issues,
            'transport' => $cfg['transport']   ?? null,
            'host'      => $cfg['host']        ?? null,
            'from'      => $cfg['from_address'] ?? null,
            'last_test' => $cfg['last_tested_at'] ?? null,
        ];
    }
}
