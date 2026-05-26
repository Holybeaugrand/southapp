<?php

namespace Tests\Feature;

use App\Mail\SmtpTestMail;
use App\Models\SmtpSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class AdminSmtpSettingsTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_view_smtp_settings_page(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
            'is_active' => true,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.smtp.index'))
            ->assertOk()
            ->assertSee('SMTP / Mail Management');
    }

    public function test_admin_can_save_smtp_settings(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
            'is_active' => true,
        ]);

        $this->actingAs($admin)
            ->put(route('admin.smtp.update'), [
                'enabled' => '1',
                'host' => 'smtp.example.com',
                'port' => 587,
                'encryption' => 'tls',
                'username' => 'mailer@example.com',
                'password' => 'secret-pass',
                'timeout' => 20,
                'local_domain' => 'southapp.co.za',
                'from_name' => 'SouthApp Mail',
                'from_address' => 'no-reply@southapp.co.za',
                'reply_to_name' => 'Support',
                'reply_to_address' => 'support@southapp.co.za',
            ])
            ->assertRedirect(route('admin.smtp.index'));

        $this->assertSame('1', SmtpSetting::get('enabled'));
        $this->assertSame('smtp.example.com', SmtpSetting::get('host'));
        $this->assertSame('secret-pass', SmtpSetting::get('password'));
        $this->assertSame('smtp', config('mail.default'));
        $this->assertSame('smtp.example.com', config('mail.mailers.smtp.host'));
        $this->assertSame('no-reply@southapp.co.za', config('mail.from.address'));
    }

    public function test_admin_can_send_smtp_test_email(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
            'is_active' => true,
        ]);

        SmtpSetting::setMany([
            'enabled' => '1',
            'host' => 'smtp.example.com',
            'port' => '587',
            'encryption' => 'tls',
            'username' => 'mailer@example.com',
            'password' => 'secret-pass',
            'timeout' => '20',
            'local_domain' => 'southapp.co.za',
            'from_name' => 'SouthApp Mail',
            'from_address' => 'no-reply@southapp.co.za',
        ]);

        Mail::fake();

        $this->actingAs($admin)
            ->post(route('admin.smtp.test'), [
                'test_email' => 'ops@example.com',
            ])
            ->assertRedirect(route('admin.smtp.index'));

        Mail::assertSent(SmtpTestMail::class, function (SmtpTestMail $mail) {
            return $mail->hasTo('ops@example.com');
        });

        $this->assertSame('sent', SmtpSetting::get('last_test_status'));
        $this->assertSame('ops@example.com', SmtpSetting::get('last_test_recipient'));
    }

    public function test_admin_can_reset_smtp_settings(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
            'is_active' => true,
        ]);

        SmtpSetting::setMany([
            'enabled' => '1',
            'host' => 'smtp.example.com',
            'port' => '587',
            'encryption' => 'tls',
            'from_name' => 'SouthApp Mail',
            'from_address' => 'no-reply@southapp.co.za',
        ]);

        $this->actingAs($admin)
            ->post(route('admin.smtp.reset'))
            ->assertRedirect(route('admin.smtp.index'));

        $this->assertFalse(SmtpSetting::hasCustomConfig());
        $this->assertNotSame('smtp', config('mail.default'));
    }
}
