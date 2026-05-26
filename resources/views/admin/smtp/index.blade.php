@extends('layouts.admin')
@section('title', 'Mail Infrastructure')

@section('content')
<div class="container-fluid px-0">

    {{-- ── Page header ──────────────────────────────────────────────────── --}}
    <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 mb-4">
        <div>
            <div class="d-flex align-items-center gap-2 mb-1">
                <span class="sa-badge {{ $status['class'] }}">
                    <i class="bi {{ $status['icon'] }}"></i> {{ $status['label'] }}
                </span>
                @if(config('mail.default') === 'log')
                <span class="sa-badge sa-badge-warning">
                    <i class="bi bi-journal-text"></i> Log mode
                </span>
                @endif
            </div>
            <h1 class="mb-1">Mail Infrastructure</h1>
            <p class="text-secondary mb-0" style="font-size:0.875rem;">
                Configure outbound email, test deliverability, and audit every message your platform sends.
            </p>
        </div>
        <div class="d-flex gap-2 flex-wrap">
            <form method="POST" action="{{ route('admin.smtp.reset') }}"
                  onsubmit="return confirm('Reset all SMTP settings to env defaults?');">
                @csrf
                <button class="sa-btn sa-btn-outline sa-btn-sm">
                    <i class="bi bi-arrow-counterclockwise"></i> Reset
                </button>
            </form>
            <a href="{{ route('admin.smtp.logs') }}" class="sa-btn sa-btn-outline sa-btn-sm">
                <i class="bi bi-list-ul"></i> Logs
            </a>
        </div>
    </div>

    {{-- ── KPI strip ───────────────────────────────────────────────────── --}}
    <div class="row g-3 mb-4">
        @php
            $kpis = [
                ['label' => 'Sent Today',    'value' => $stats['today_sent'],    'icon' => 'bi-send-check',  'tone' => 'success'],
                ['label' => 'Failed Today',  'value' => $stats['today_failed'],  'icon' => 'bi-x-circle',    'tone' => $stats['today_failed'] > 0 ? 'danger' : 'muted'],
                ['label' => 'Success Rate',  'value' => $stats['success_rate'] !== null ? $stats['success_rate'] . '%' : '—', 'icon' => 'bi-graph-up', 'tone' => 'info'],
                ['label' => 'All-Time',      'value' => $stats['all_time_total'],'icon' => 'bi-archive',     'tone' => 'muted'],
            ];
            $toneColors = ['success' => '#2E7D57', 'danger' => '#C0392B', 'info' => '#1565C0', 'muted' => '#6B6B6B'];
        @endphp
        @foreach($kpis as $kpi)
        <div class="col-6 col-lg-3">
            <div class="sa-card sa-card-body" style="padding:1rem;">
                <div class="d-flex align-items-center gap-3">
                    <div style="width:44px;height:44px;border-radius:12px;background:{{ $toneColors[$kpi['tone']] }}1A;color:{{ $toneColors[$kpi['tone']] }};display:flex;align-items:center;justify-content:center;font-size:1.25rem;flex-shrink:0;">
                        <i class="bi {{ $kpi['icon'] }}"></i>
                    </div>
                    <div style="min-width:0;">
                        <div style="font-size:1.5rem;font-weight:800;line-height:1.1;color:var(--sa-text);">{{ $kpi['value'] }}</div>
                        <div style="font-size:0.75rem;color:var(--sa-text-muted);">{{ $kpi['label'] }}</div>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    {{-- ── Health banner ───────────────────────────────────────────────── --}}
    @if(!empty($health['issues']))
    <div class="sa-card sa-card-body mb-4" style="border-left:4px solid var(--sa-warning);background:#FFF9F0;">
        <div class="d-flex align-items-start gap-3">
            <i class="bi bi-exclamation-triangle-fill" style="color:var(--sa-warning);font-size:1.25rem;margin-top:2px;"></i>
            <div>
                <strong style="font-size:0.9375rem;">Mail system needs attention</strong>
                <ul style="margin:0.5rem 0 0;padding-left:1.25rem;font-size:0.8125rem;color:var(--sa-text-secondary);">
                    @foreach($health['issues'] as $issue)
                    <li>{{ $issue }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
    @endif

    {{-- ── Tab nav ─────────────────────────────────────────────────────── --}}
    <div class="sa-card mb-3" style="padding:0;">
        <div style="overflow-x:auto;-webkit-overflow-scrolling:touch;">
            <div class="d-flex" style="border-bottom:2px solid var(--sa-border-light);min-width:max-content;">
                @php
                    $tabs = [
                        'config'  => ['icon' => 'bi-gear',         'label' => 'Configuration'],
                        'presets' => ['icon' => 'bi-grid-3x3-gap', 'label' => 'Provider Presets'],
                        'test'    => ['icon' => 'bi-send',         'label' => 'Test & Diagnostics'],
                        'logs'    => ['icon' => 'bi-list-ul',      'label' => 'Recent Activity'],
                    ];
                @endphp
                @foreach($tabs as $key => $tab)
                <button type="button" class="smtp-tab-btn {{ $loop->first ? 'active' : '' }}"
                        data-tab="{{ $key }}"
                        style="padding:0.875rem 1.25rem;font-size:0.8125rem;font-weight:600;border:none;background:none;color:var(--sa-text-secondary);cursor:pointer;white-space:nowrap;border-bottom:3px solid transparent;transition:all 0.2s;">
                    <i class="bi {{ $tab['icon'] }}"></i> {{ $tab['label'] }}
                </button>
                @endforeach
            </div>
        </div>
    </div>

    {{-- ═══════════════════ TAB: Configuration ═══════════════════ --}}
    <div class="smtp-tab-panel active" id="tab-config">
        <form method="POST" action="{{ route('admin.smtp.update') }}">
            @csrf @method('PUT')

            <div class="sa-card sa-card-body mb-3">
                <div class="d-flex align-items-center gap-2 mb-3">
                    <div style="width:36px;height:36px;border-radius:10px;background:linear-gradient(135deg,var(--sa-red),#8F2323);color:#fff;display:flex;align-items:center;justify-content:center;">
                        <i class="bi bi-envelope-paper"></i>
                    </div>
                    <div>
                        <h3 class="mb-0" style="font-size:1.0625rem;">SMTP Connection</h3>
                        <p class="mb-0 text-secondary" style="font-size:0.75rem;">All credentials are encrypted at rest.</p>
                    </div>
                </div>

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="sa-label">Enable Custom SMTP</label>
                        <select name="enabled" class="sa-input">
                            <option value="1" {{ $settings['enabled'] == '1' ? 'selected' : '' }}>Enabled — use these settings</option>
                            <option value="0" {{ $settings['enabled'] == '0' ? 'selected' : '' }}>Disabled — fall back to .env</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="sa-label">Mail Transport</label>
                        <select name="transport" class="sa-input" id="smtpTransport">
                            <option value="smtp"     {{ $settings['transport'] === 'smtp'     ? 'selected' : '' }}>SMTP (external server)</option>
                            <option value="mail"     {{ $settings['transport'] === 'mail'     ? 'selected' : '' }}>PHP mail() function</option>
                            <option value="sendmail" {{ $settings['transport'] === 'sendmail' ? 'selected' : '' }}>Sendmail binary</option>
                        </select>
                    </div>
                </div>

                <div id="smtpFields" style="margin-top:1rem;">
                    <div class="row g-3">
                        <div class="col-md-8">
                            <label class="sa-label">SMTP Host</label>
                            <input type="text" name="host" class="sa-input"
                                   value="{{ old('host', $settings['host']) }}"
                                   placeholder="smtp.example.com">
                        </div>
                        <div class="col-md-2">
                            <label class="sa-label">Port</label>
                            <input type="number" name="port" class="sa-input"
                                   value="{{ old('port', $settings['port']) }}"
                                   placeholder="587">
                        </div>
                        <div class="col-md-2">
                            <label class="sa-label">Encryption</label>
                            <select name="encryption" class="sa-input">
                                <option value="tls"  {{ $settings['encryption'] === 'tls'  ? 'selected' : '' }}>TLS</option>
                                <option value="ssl"  {{ $settings['encryption'] === 'ssl'  ? 'selected' : '' }}>SSL</option>
                                <option value="none" {{ $settings['encryption'] === 'none' ? 'selected' : '' }}>None</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="sa-label">Username</label>
                            <input type="text" name="username" class="sa-input" autocomplete="off"
                                   value="{{ old('username', $settings['username']) }}"
                                   placeholder="me@example.com">
                        </div>
                        <div class="col-md-6">
                            <label class="sa-label">
                                Password
                                @if($settings['password_set'])
                                <span class="sa-badge sa-badge-muted" style="font-size:0.6875rem;margin-left:0.375rem;">stored</span>
                                @endif
                            </label>
                            <input type="password" name="password" class="sa-input" autocomplete="new-password"
                                   placeholder="{{ $settings['password_set'] ? '•••••• (leave empty to keep)' : 'Enter SMTP password' }}">
                        </div>
                        <div class="col-md-4">
                            <label class="sa-label">Timeout (seconds)</label>
                            <input type="number" name="timeout" class="sa-input"
                                   value="{{ old('timeout', $settings['timeout']) }}"
                                   placeholder="30">
                        </div>
                        <div class="col-md-8">
                            <label class="sa-label">EHLO / Local Domain</label>
                            <input type="text" name="local_domain" class="sa-input"
                                   value="{{ old('local_domain', $settings['local_domain']) }}"
                                   placeholder="your-domain.com">
                        </div>
                    </div>
                </div>
            </div>

            {{-- Identity --}}
            <div class="sa-card sa-card-body mb-3">
                <h3 class="mb-3" style="font-size:1.0625rem;"><i class="bi bi-person-badge" style="color:var(--sa-red);"></i> Sender Identity</h3>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="sa-label">From Name</label>
                        <input type="text" name="from_name" class="sa-input" required
                               value="{{ old('from_name', $settings['from_name']) }}">
                    </div>
                    <div class="col-md-6">
                        <label class="sa-label">From Address</label>
                        <input type="email" name="from_address" class="sa-input" required
                               value="{{ old('from_address', $settings['from_address']) }}">
                    </div>
                    <div class="col-md-6">
                        <label class="sa-label">Reply-To Name <small class="text-muted">(optional)</small></label>
                        <input type="text" name="reply_to_name" class="sa-input"
                               value="{{ old('reply_to_name', $settings['reply_to_name']) }}">
                    </div>
                    <div class="col-md-6">
                        <label class="sa-label">Reply-To Address <small class="text-muted">(optional)</small></label>
                        <input type="email" name="reply_to_address" class="sa-input"
                               value="{{ old('reply_to_address', $settings['reply_to_address']) }}">
                    </div>
                </div>
            </div>

            <div class="d-flex justify-content-end gap-2">
                <button type="submit" class="sa-btn sa-btn-red">
                    <i class="bi bi-check-circle"></i> Save Configuration
                </button>
            </div>
        </form>
    </div>

    {{-- ═══════════════════ TAB: Provider Presets ═══════════════════ --}}
    <div class="smtp-tab-panel" id="tab-presets">
        <div class="sa-card sa-card-body mb-3">
            <h3 class="mb-1" style="font-size:1.0625rem;"><i class="bi bi-grid-3x3-gap" style="color:var(--sa-red);"></i> One-click Provider Presets</h3>
            <p class="text-secondary mb-3" style="font-size:0.8125rem;">
                Apply pre-configured host/port/encryption defaults for any provider. After applying, switch to the Configuration tab and enter your credentials.
            </p>
            <div class="row g-3">
                @foreach($presets as $key => $preset)
                <div class="col-md-6 col-lg-4">
                    <form method="POST" action="{{ route('admin.smtp.preset') }}"
                          onsubmit="return confirm('Apply {{ $preset['name'] }} preset? This overwrites the current host, port, and encryption.');">
                        @csrf
                        <input type="hidden" name="preset" value="{{ $key }}">
                        <button type="submit" class="smtp-preset-card">
                            <div class="d-flex align-items-center gap-3 mb-2">
                                <div style="width:44px;height:44px;border-radius:11px;background:{{ $preset['color'] }}1A;color:{{ $preset['color'] }};display:flex;align-items:center;justify-content:center;font-size:1.5rem;flex-shrink:0;">
                                    <i class="bi {{ $preset['icon'] }}"></i>
                                </div>
                                <div style="text-align:left;min-width:0;">
                                    <div style="font-weight:700;font-size:0.9375rem;color:var(--sa-text);">{{ $preset['name'] }}</div>
                                    <div style="font-size:0.75rem;color:var(--sa-text-muted);">{{ $preset['tagline'] }}</div>
                                </div>
                            </div>
                            <div style="font-size:0.75rem;color:var(--sa-text-secondary);text-align:left;line-height:1.4;">
                                {{ $preset['help'] }}
                            </div>
                            @if($preset['host'])
                            <div style="margin-top:0.5rem;font-size:0.6875rem;color:var(--sa-text-muted);font-family:monospace;">
                                {{ $preset['host'] }}:{{ $preset['port'] }} · {{ strtoupper($preset['encryption']) }}
                            </div>
                            @endif
                        </button>
                    </form>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- ═══════════════════ TAB: Test & Diagnostics ═══════════════════ --}}
    <div class="smtp-tab-panel" id="tab-test">
        <div class="sa-card sa-card-body mb-3">
            <h3 class="mb-3" style="font-size:1.0625rem;"><i class="bi bi-send" style="color:var(--sa-red);"></i> Send Test Email</h3>
            <p class="text-secondary mb-3" style="font-size:0.8125rem;">
                Sends a configuration snapshot to the address below using your saved SMTP settings.
                If the email arrives, your platform is ready to send transactional mail.
            </p>
            <form method="POST" action="{{ route('admin.smtp.test') }}" class="d-flex gap-2 flex-wrap">
                @csrf
                <input type="email" name="test_email" class="sa-input" style="flex:1;min-width:240px;"
                       value="{{ auth()->user()?->email }}"
                       placeholder="me@example.com" required>
                <button type="submit" class="sa-btn sa-btn-red">
                    <i class="bi bi-send"></i> Send Test
                </button>
            </form>

            @if($summary['last_tested_at'])
            <div class="mt-4 p-3" style="background:var(--sa-bg);border-radius:var(--sa-radius);border-left:3px solid {{ $summary['last_test_status'] === 'sent' ? 'var(--sa-success)' : 'var(--sa-danger)' }};">
                <div style="font-size:0.75rem;color:var(--sa-text-muted);font-weight:700;text-transform:uppercase;letter-spacing:0.05em;margin-bottom:0.375rem;">
                    Last Test
                    <span class="sa-badge {{ $summary['last_test_status'] === 'sent' ? 'sa-badge-success' : 'sa-badge-danger' }}" style="margin-left:0.375rem;font-size:0.625rem;">
                        {{ $summary['last_test_status'] === 'sent' ? 'Success' : 'Failed' }}
                    </span>
                </div>
                <div style="font-size:0.8125rem;color:var(--sa-text);margin-bottom:0.25rem;">
                    <strong>{{ $summary['last_test_recipient'] }}</strong> ·
                    <span style="color:var(--sa-text-muted);">{{ $summary['last_tested_at'] }}</span>
                </div>
                <div style="font-size:0.8125rem;color:var(--sa-text-secondary);">{{ $summary['last_test_message'] }}</div>
            </div>
            @endif
        </div>

        <div class="sa-card sa-card-body">
            <h3 class="mb-3" style="font-size:1rem;"><i class="bi bi-info-circle" style="color:var(--sa-red);"></i> Deliverability Tips</h3>
            <ul style="font-size:0.8125rem;color:var(--sa-text-secondary);line-height:1.7;margin:0;padding-left:1.25rem;">
                <li><strong>SPF:</strong> Publish a TXT record at your domain authorising your SMTP provider's servers.</li>
                <li><strong>DKIM:</strong> Add the DKIM CNAMEs/TXT records provided by your SMTP service to sign outgoing mail.</li>
                <li><strong>DMARC:</strong> Add a <code>_dmarc</code> TXT record (e.g. <code>v=DMARC1; p=quarantine; rua=mailto:...</code>) to monitor abuse.</li>
                <li><strong>From address:</strong> Always use an address on a domain you own. Avoid <code>noreply@</code> if your reputation is new.</li>
                <li><strong>Shared hosting:</strong> If port 587/465 is blocked, switch to <em>PHP mail()</em> or <em>Sendmail</em>.</li>
            </ul>
        </div>
    </div>

    {{-- ═══════════════════ TAB: Recent Activity ═══════════════════ --}}
    <div class="smtp-tab-panel" id="tab-logs">
        <div class="sa-card sa-card-body">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <h3 class="mb-0" style="font-size:1.0625rem;"><i class="bi bi-list-ul" style="color:var(--sa-red);"></i> Recent Mail Activity</h3>
                <a href="{{ route('admin.smtp.logs') }}" class="sa-btn sa-btn-outline sa-btn-sm">
                    View all <i class="bi bi-arrow-right"></i>
                </a>
            </div>

            @if($recentLogs->isEmpty())
            <div style="text-align:center;padding:2rem 0;color:var(--sa-text-muted);font-size:0.875rem;">
                <i class="bi bi-inbox" style="font-size:2rem;display:block;margin-bottom:0.5rem;"></i>
                No emails sent yet. Send a test to verify your configuration.
            </div>
            @else
            <div class="table-responsive">
                <table class="table mb-0" style="font-size:0.8125rem;">
                    <thead style="background:var(--sa-bg);">
                        <tr>
                            <th style="padding:0.625rem;font-size:0.6875rem;text-transform:uppercase;font-weight:700;color:var(--sa-text-muted);">When</th>
                            <th style="padding:0.625rem;font-size:0.6875rem;text-transform:uppercase;font-weight:700;color:var(--sa-text-muted);">Recipient</th>
                            <th style="padding:0.625rem;font-size:0.6875rem;text-transform:uppercase;font-weight:700;color:var(--sa-text-muted);">Subject</th>
                            <th style="padding:0.625rem;font-size:0.6875rem;text-transform:uppercase;font-weight:700;color:var(--sa-text-muted);">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recentLogs as $log)
                        <tr>
                            <td style="padding:0.625rem;color:var(--sa-text-muted);white-space:nowrap;">
                                {{ $log->created_at->diffForHumans(short: true) }}
                            </td>
                            <td style="padding:0.625rem;font-weight:600;">{{ $log->to_address }}</td>
                            <td style="padding:0.625rem;color:var(--sa-text-secondary);">{{ Str::limit($log->subject ?? '—', 50) }}</td>
                            <td style="padding:0.625rem;">
                                @if($log->status === 'sent')
                                <span class="sa-badge sa-badge-success" style="font-size:0.6875rem;"><i class="bi bi-check"></i> Sent</span>
                                @elseif($log->status === 'failed')
                                <span class="sa-badge sa-badge-danger" style="font-size:0.6875rem;" title="{{ $log->error }}"><i class="bi bi-x"></i> Failed</span>
                                @else
                                <span class="sa-badge sa-badge-muted" style="font-size:0.6875rem;"><i class="bi bi-clock"></i> {{ ucfirst($log->status) }}</span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @endif
        </div>
    </div>
</div>

@push('scripts')
<script>
(function() {
    const tabs   = document.querySelectorAll('.smtp-tab-btn');
    const panels = document.querySelectorAll('.smtp-tab-panel');
    tabs.forEach(tab => {
        tab.addEventListener('click', () => {
            tabs.forEach(t => t.classList.remove('active'));
            panels.forEach(p => p.classList.remove('active'));
            tab.classList.add('active');
            document.getElementById('tab-' + tab.dataset.tab)?.classList.add('active');
        });
    });

    // Transport-aware SMTP-only field visibility
    const transport  = document.getElementById('smtpTransport');
    const smtpFields = document.getElementById('smtpFields');
    function syncFields() {
        if (!smtpFields) return;
        smtpFields.style.display = transport?.value === 'smtp' ? '' : 'none';
    }
    transport?.addEventListener('change', syncFields);
    syncFields();
})();
</script>
@endpush
@endsection
