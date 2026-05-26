@extends('layouts.admin')
@section('title', 'Manage Ads')

@section('content')
<h1 class="mb-1">Ad Management</h1>
<p class="text-secondary mb-4" style="font-size:0.875rem;">Configure Google AdSense and Google AdMob, manage placements across the site</p>

{{-- Global Settings --}}
<div class="sa-card sa-card-body mb-4">
    <form action="{{ route('admin.ads.settings') }}" method="POST">
        @csrf
        @method('PUT')

        {{-- Tabs --}}
        <ul class="nav nav-tabs mb-3" role="tablist" style="border-bottom:1px solid var(--sa-border-light);">
            <li class="nav-item">
                <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#tab-adsense" style="font-size:0.8125rem;font-weight:600;">
                    <i class="bi bi-google"></i> Google AdSense
                </button>
            </li>
            <li class="nav-item">
                <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-admob" style="font-size:0.8125rem;font-weight:600;">
                    <i class="bi bi-phone"></i> Google AdMob
                </button>
            </li>
        </ul>

        <div class="tab-content">
            {{-- AdSense Tab --}}
            <div class="tab-pane fade show active" id="tab-adsense">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="sa-label">AdSense Publisher ID</label>
                        <input type="text" name="adsense_client_id" class="sa-input" value="{{ $settings['adsense_client_id'] }}" placeholder="ca-pub-XXXXXXXXXXXXXXXX">
                        <div style="font-size:0.6875rem;color:var(--sa-text-muted);margin-top:0.25rem;">Found in AdSense → Account → Account information</div>
                        @error('adsense_client_id')<div class="sa-error">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="sa-label">AdSense Status</label>
                        <select name="ads_enabled" class="sa-input">
                            <option value="1" {{ $settings['ads_enabled'] == '1' ? 'selected' : '' }}>Enabled</option>
                            <option value="0" {{ $settings['ads_enabled'] == '0' ? 'selected' : '' }}>Disabled</option>
                        </select>
                    </div>
                    <div class="col-12">
                        <label class="sa-label">ads.txt Content</label>
                        <textarea name="ads_txt" class="sa-input" rows="2" placeholder="google.com, pub-XXXXXXXXXXXXXXXX, DIRECT, f08c47fec0942fa0" style="font-family:monospace;font-size:0.8125rem;">{{ $settings['ads_txt'] }}</textarea>
                        <div style="font-size:0.6875rem;color:var(--sa-text-muted);margin-top:0.25rem;">Written to <code>/ads.txt</code> for Google verification</div>
                    </div>
                </div>
            </div>

            {{-- AdMob Tab --}}
            <div class="tab-pane fade" id="tab-admob">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="sa-label">AdMob App ID</label>
                        <input type="text" name="admob_app_id" class="sa-input" value="{{ $settings['admob_app_id'] }}" placeholder="ca-app-pub-XXXXXXXXXXXXXXXX~YYYYYYYYYY">
                        <div style="font-size:0.6875rem;color:var(--sa-text-muted);margin-top:0.25rem;">Use the Google AdMob app ID for your Android or iOS app container.</div>
                        @error('admob_app_id')<div class="sa-error">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="sa-label">Google AdMob Status</label>
                        <select name="admob_enabled" class="sa-input">
                            <option value="1" {{ $settings['admob_enabled'] == '1' ? 'selected' : '' }}>Enabled</option>
                            <option value="0" {{ $settings['admob_enabled'] == '0' ? 'selected' : '' }}>Disabled</option>
                        </select>
                    </div>
                    <div class="col-12">
                        <div class="sa-alert" style="background:var(--sa-bg);border:1px solid var(--sa-border);color:var(--sa-text-secondary);font-size:0.8125rem;">
                            <i class="bi bi-info-circle"></i>
                            AdMob placements can use a <strong>Google ad unit ID</strong> with a native/webview bridge, or a full <strong>custom embed snippet</strong> when you have one. Legacy Mobi embed code is no longer rendered.
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-3">
            <button type="submit" class="sa-btn sa-btn-primary sa-btn-sm">Save All Settings</button>
        </div>
    </form>
</div>

{{-- Status indicators --}}
<div class="row g-2 mb-4">
    <div class="col-md-6">
        <div class="sa-card p-3 d-flex align-items-center gap-3">
            <div style="width:36px;height:36px;border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:1.125rem;{{ $settings['adsense_client_id'] && $settings['ads_enabled'] == '1' ? 'background:#E8F5E9;color:#2E7D32;' : 'background:var(--sa-bg);color:var(--sa-text-muted);' }}">
                <i class="bi bi-google"></i>
            </div>
            <div>
                <strong style="font-size:0.8125rem;">Google AdSense</strong>
                <div style="font-size:0.6875rem;color:var(--sa-text-muted);">
                    @if($settings['adsense_client_id'] && $settings['ads_enabled'] == '1')
                        <span style="color:#2E7D32;">Live</span> — {{ $settings['adsense_client_id'] }}
                    @elseif($settings['adsense_client_id'])
                        Paused
                    @else
                        Not configured
                    @endif
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="sa-card p-3 d-flex align-items-center gap-3">
            <div style="width:36px;height:36px;border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:1.125rem;{{ $settings['admob_app_id'] && $settings['admob_enabled'] == '1' ? 'background:#E8F5E9;color:#2E7D32;' : 'background:var(--sa-bg);color:var(--sa-text-muted);' }}">
                <i class="bi bi-phone"></i>
            </div>
            <div>
                <strong style="font-size:0.8125rem;">Google AdMob</strong>
                <div style="font-size:0.6875rem;color:var(--sa-text-muted);">
                    @if($settings['admob_app_id'] && $settings['admob_enabled'] == '1')
                        <span style="color:#2E7D32;">Live</span> — App ID: {{ $settings['admob_app_id'] }}
                    @elseif($settings['admob_app_id'])
                        Paused
                    @else
                        Not configured
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Add Placement --}}
<div class="sa-card sa-card-body mb-4">
    <h3 class="mb-3"><i class="bi bi-plus-circle"></i> Add Ad Placement</h3>
    <form action="{{ route('admin.ads.store') }}" method="POST" id="addPlacementForm">
        @csrf
        <div class="row g-2">
            <div class="col-md-3">
                <label class="sa-label">Name</label>
                <input type="text" name="name" class="sa-input" placeholder="e.g. Homepage Banner" required>
            </div>
            <div class="col-md-2">
                <label class="sa-label">Provider</label>
                <select name="provider" class="sa-input" id="providerSelect" onchange="toggleProviderFields()">
                    <option value="adsense">Google AdSense</option>
                    <option value="admob">Google AdMob</option>
                </select>
            </div>
            <div class="col-md-2" id="slotIdField">
                <label class="sa-label" id="slotIdLabel">Slot ID</label>
                <input type="text" name="slot_id" class="sa-input" id="slotIdInput" placeholder="1234567890">
            </div>
            <div class="col-md-2">
                <label class="sa-label">Format</label>
                <select name="format" class="sa-input">
                    <option value="auto">Auto</option>
                    <option value="horizontal">Horizontal</option>
                    <option value="rectangle">Rectangle</option>
                    <option value="vertical">Vertical</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="sa-label">Position</label>
                <select name="position" class="sa-input">
                    <option value="home_after_hero">Home — After Hero</option>
                    <option value="home_after_featured">Home — After Featured</option>
                    <option value="home_after_latest">Home — After Latest</option>
                    <option value="listings_top">Listings — Top</option>
                    <option value="listings_between">Listings — Between</option>
                    <option value="listing_detail_mid">Detail — Middle</option>
                    <option value="listing_detail_bottom">Detail — Bottom</option>
                    <option value="sidebar">Sidebar</option>
                </select>
            </div>
            <div class="col-12 d-none" id="customCodeField">
                <label class="sa-label">Custom Embed Code <span style="font-weight:400;color:var(--sa-text-muted);" id="customCodeHint">(AdMob only — paste full ad code or bridge snippet here)</span></label>
                <textarea name="custom_code" class="sa-input" rows="3" placeholder="<script>...</script>" style="font-family:monospace;font-size:0.8125rem;"></textarea>
            </div>
            <div class="col-12">
                <button type="submit" class="sa-btn sa-btn-primary sa-btn-sm">Add Placement</button>
            </div>
        </div>
    </form>
</div>

{{-- Placements Table --}}
<div class="sa-card">
    <div class="p-3" style="border-bottom:1px solid var(--sa-border-light);">
        <h3 class="mb-0" style="font-size:0.9375rem;"><i class="bi bi-layout-text-window"></i> Ad Placements ({{ $placements->count() }})</h3>
    </div>
    <div class="table-responsive">
        <table class="sa-table">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Provider</th>
                    <th>Slot ID</th>
                    <th>Format</th>
                    <th>Position</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($placements as $placement)
                    <tr>
                        <td><strong style="font-size:0.8125rem;">{{ $placement->name }}</strong></td>
                        <td>
                            <span class="sa-badge {{ $placement->provider === 'adsense' ? 'sa-badge-muted' : 'sa-badge-red' }}" style="font-size:0.6875rem;">
                                {{ $placement->provider === 'adsense' ? 'AdSense' : 'AdMob' }}
                            </span>
                        </td>
                        <td>
                            @if($placement->slot_id)
                                <code style="font-size:0.75rem;">{{ $placement->slot_id }}</code>
                            @elseif($placement->custom_code)
                                <span style="font-size:0.75rem;color:var(--sa-text-muted);">Custom code</span>
                            @else
                                <span style="font-size:0.75rem;color:var(--sa-text-muted);">—</span>
                            @endif
                        </td>
                        <td><span class="sa-badge sa-badge-muted" style="font-size:0.6875rem;">{{ ucfirst($placement->format) }}</span></td>
                        <td style="font-size:0.8125rem;">{{ str_replace('_', ' › ', ucfirst($placement->position)) }}</td>
                        <td>
                            <span class="sa-badge {{ $placement->is_active ? 'sa-badge-success' : 'sa-badge-muted' }}">
                                {{ $placement->is_active ? 'Active' : 'Paused' }}
                            </span>
                        </td>
                        <td>
                            <div class="d-flex gap-1">
                                <form action="{{ route('admin.ads.toggle', $placement) }}" method="POST">
                                    @csrf @method('PATCH')
                                    <button class="sa-btn sa-btn-ghost sa-btn-sm" style="font-size:0.75rem;">
                                        {{ $placement->is_active ? 'Pause' : 'Enable' }}
                                    </button>
                                </form>
                                <form action="{{ route('admin.ads.destroy', $placement) }}" method="POST" onsubmit="return confirm('Delete this placement?')">
                                    @csrf @method('DELETE')
                                    <button class="sa-btn sa-btn-ghost sa-btn-sm" style="font-size:0.75rem;color:var(--sa-danger);">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-4 text-muted" style="font-size:0.875rem;">
                            No ad placements yet. Add one above to get started.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- Help --}}
<div class="row g-3 mt-3">
    <div class="col-md-6">
        <div class="sa-card sa-card-body">
            <h3 class="mb-2"><i class="bi bi-google"></i> Google AdSense Setup</h3>
            <ol style="font-size:0.8125rem;color:var(--sa-text-secondary);line-height:2;padding-left:1.25rem;">
                <li>Sign up at <a href="https://www.google.com/adsense" target="_blank" style="color:var(--sa-red);">google.com/adsense</a></li>
                <li>Get your Publisher ID (<code>ca-pub-XXX</code>)</li>
                <li>Paste it in settings and add your ads.txt</li>
                <li>Create ad units and use the Slot ID per placement</li>
                <li>Enable and go live</li>
            </ol>
        </div>
    </div>
    <div class="col-md-6">
        <div class="sa-card sa-card-body">
            <h3 class="mb-2"><i class="bi bi-phone"></i> Google AdMob Setup</h3>
            <ol style="font-size:0.8125rem;color:var(--sa-text-secondary);line-height:2;padding-left:1.25rem;">
                <li>Sign up at <a href="https://admob.google.com" target="_blank" style="color:var(--sa-red);">admob.google.com</a></li>
                <li>Copy your AdMob App ID into the settings tab</li>
                <li>Create ad units and use the Ad Unit ID per placement</li>
                <li>For browser-only pages, prefer AdSense. Use custom code or a native/webview bridge for AdMob placements.</li>
                <li>Enable and go live</li>
            </ol>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function toggleProviderFields() {
        var provider = document.getElementById('providerSelect').value;
        var customField = document.getElementById('customCodeField');
        var slotIdLabel = document.getElementById('slotIdLabel');
        var slotIdInput = document.getElementById('slotIdInput');
        var customCodeHint = document.getElementById('customCodeHint');

        if (provider === 'admob') {
            customField.classList.remove('d-none');
            slotIdLabel.textContent = 'Ad Unit ID';
            slotIdInput.placeholder = 'ca-app-pub-XXXXXXXXXXXXXXXX/YYYYYYYYYY';
            customCodeHint.textContent = '(AdMob only — paste full ad code or bridge snippet here)';
        } else {
            customField.classList.add('d-none');
            slotIdLabel.textContent = 'Slot ID';
            slotIdInput.placeholder = '1234567890';
            customCodeHint.textContent = '(AdMob only — paste full ad code or bridge snippet here)';
        }
    }

    document.addEventListener('DOMContentLoaded', toggleProviderFields);
</script>
@endpush
