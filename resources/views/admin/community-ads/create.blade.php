@extends('layouts.admin')

@section('content')
@php $prefill = $prefill ?? []; $business = $business ?? null; @endphp

<div class="mb-4">
    <div class="d-flex align-items-center gap-3">
        <a href="{{ route('admin.community-ads.index') }}" class="sa-btn sa-btn-ghost sa-btn-sm">
            <i class="bi bi-arrow-left"></i>
        </a>
        <div>
            <h1 class="mb-0">Create Community Ad</h1>
            @if($business)
                <p class="text-secondary mb-0" style="font-size:0.875rem;">
                    <i class="bi bi-shop" style="color:var(--sa-red);"></i>
                    Pre-filled from <strong>{{ $business->name }}</strong>
                </p>
            @else
                <p class="text-secondary mb-0" style="font-size:0.875rem;">Create a new advertising campaign</p>
            @endif
        </div>
    </div>
</div>

{{-- ── "Create from Business" quick-select (when not already pre-filled) ── --}}
@if(!$business)
<div class="sa-card sa-card-body mb-4" style="border-left:3px solid var(--sa-red);">
    <div class="d-flex align-items-center gap-2 mb-3">
        <i class="bi bi-magic" style="color:var(--sa-red);font-size:1.125rem;"></i>
        <strong style="font-size:0.9375rem;">Auto-Fill from Existing Business</strong>
    </div>
    <p style="font-size:0.8125rem;color:var(--sa-text-muted);margin-bottom:0.75rem;">
        Select a business to automatically pull its name, logo, description, and contact details into the form below.
    </p>
    <div class="d-flex gap-2">
        <select id="quickBusinessSelect" class="sa-input" style="flex:1;">
            <option value="">— Choose a business to auto-fill —</option>
            @foreach(\App\Models\Business::where('status','active')->orderBy('name')->get() as $biz)
                <option value="{{ route('admin.community-ads.from-business', $biz) }}"
                        data-name="{{ $biz->name }}"
                        data-headline="{{ $biz->name }}"
                        data-description="{{ Str::limit($biz->short_description ?? $biz->description, 160) }}"
                        data-whatsapp="{{ $biz->whatsapp ?? $biz->phone }}"
                        data-cta-url="{{ route('businesses.show', $biz->slug) }}"
                        data-logo="{{ $biz->logo ? asset('storage/'.$biz->logo) : '' }}"
                        data-cover="{{ $biz->cover_image ? asset('storage/'.$biz->cover_image) : '' }}">
                    {{ $biz->name }}
                </option>
            @endforeach
        </select>
        <button type="button" class="sa-btn sa-btn-red" onclick="applyBusinessPrefill()">
            <i class="bi bi-lightning-fill"></i> Auto-Fill
        </button>
    </div>
    <p style="font-size:0.75rem;color:var(--sa-text-muted);margin-top:0.5rem;margin-bottom:0;">
        Or <a href="{{ route('admin.businesses.index') }}" style="color:var(--sa-red);">go to Businesses</a> and click "Create Ad" on a specific business.
    </p>
</div>
@else
<div class="sa-alert sa-alert-success mb-4">
    <i class="bi bi-magic"></i>
    Ad details have been pre-filled from <strong>{{ $business->name }}</strong>. Review and adjust before saving.
</div>
@endif

<form method="POST" action="{{ route('admin.community-ads.store') }}" enctype="multipart/form-data" id="adForm">
    @csrf

    <div class="row g-4">
        {{-- ── Main Details ──────────────────────────────────── --}}
        <div class="col-lg-8">

            {{-- Ad Details --}}
            <div class="sa-card sa-card-body mb-4">
                <h3 class="mb-3"><i class="bi bi-info-circle"></i> Ad Details</h3>

                <div class="mb-3">
                    <label class="sa-label">Ad Title <span class="text-danger">*</span></label>
                    <input type="text" name="title" id="adTitle" class="sa-input @error('title') is-invalid @enderror"
                           value="{{ old('title', $prefill['title'] ?? '') }}" required
                           oninput="updatePreview()">
                    <div style="font-size:0.75rem;color:var(--sa-text-muted);margin-top:0.25rem;">Internal campaign name</div>
                    @error('title')<div class="sa-error">{{ $message }}</div>@enderror
                </div>

                <div class="mb-3">
                    <label class="sa-label">Campaign Name</label>
                    <input type="text" name="campaign_name" class="sa-input @error('campaign_name') is-invalid @enderror"
                           value="{{ old('campaign_name') }}">
                    @error('campaign_name')<div class="sa-error">{{ $message }}</div>@enderror
                </div>

                <div class="mb-3">
                    <label class="sa-label">Headline <small class="text-secondary">(shown to users)</small></label>
                    <input type="text" name="headline" id="adHeadline"
                           class="sa-input @error('headline') is-invalid @enderror"
                           value="{{ old('headline', $prefill['headline'] ?? '') }}" maxlength="255"
                           oninput="updatePreview()">
                    @error('headline')<div class="sa-error">{{ $message }}</div>@enderror
                </div>

                <div class="mb-3">
                    <label class="sa-label">Description</label>
                    <textarea name="description" id="adDescription"
                              class="sa-input @error('description') is-invalid @enderror"
                              rows="3" oninput="updatePreview()">{{ old('description', $prefill['description'] ?? '') }}</textarea>
                    @error('description')<div class="sa-error">{{ $message }}</div>@enderror
                </div>

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="sa-label">CTA Text</label>
                        <input type="text" name="cta_text" id="adCtaText"
                               class="sa-input @error('cta_text') is-invalid @enderror"
                               value="{{ old('cta_text', $prefill['cta_text'] ?? 'Learn More') }}"
                               placeholder="Learn More" maxlength="50"
                               oninput="updatePreview()">
                        @error('cta_text')<div class="sa-error">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="sa-label">CTA URL</label>
                        <input type="url" name="cta_url" id="adCtaUrl"
                               class="sa-input @error('cta_url') is-invalid @enderror"
                               value="{{ old('cta_url', $prefill['cta_url'] ?? '') }}"
                               placeholder="https://example.com">
                        @error('cta_url')<div class="sa-error">{{ $message }}</div>@enderror
                    </div>
                </div>

                <div class="row g-3 mt-2">
                    <div class="col-md-6">
                        <label class="sa-label">WhatsApp Number</label>
                        <input type="text" name="whatsapp_number" id="adWhatsapp"
                               class="sa-input @error('whatsapp_number') is-invalid @enderror"
                               value="{{ old('whatsapp_number', $prefill['whatsapp_number'] ?? '') }}"
                               placeholder="+27123456789">
                        @error('whatsapp_number')<div class="sa-error">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="sa-label">Internal Link</label>
                        <input type="text" name="internal_link"
                               class="sa-input @error('internal_link') is-invalid @enderror"
                               value="{{ old('internal_link') }}" placeholder="/listings/123">
                        @error('internal_link')<div class="sa-error">{{ $message }}</div>@enderror
                    </div>
                </div>
            </div>

            {{-- Banner Images --}}
            <div class="sa-card sa-card-body mb-4">
                <h3 class="mb-3"><i class="bi bi-image"></i> Banner Images</h3>
                <p style="font-size:0.8125rem;color:var(--sa-text-muted);margin-bottom:1.5rem;">
                    Upload device-specific banners. If only one image is provided it will be used for all devices.
                </p>

                {{-- Business logo/cover preview if pre-filled --}}
                @if($business && ($business->logo || $business->cover_image))
                <div class="mb-3 p-3" style="background:var(--sa-bg);border-radius:var(--sa-radius);border:1px dashed var(--sa-border);">
                    <div style="font-size:0.75rem;font-weight:600;color:var(--sa-text-muted);margin-bottom:0.5rem;">
                        <i class="bi bi-info-circle"></i> Available from business profile:
                    </div>
                    <div class="d-flex gap-2 flex-wrap">
                        @if($business->logo)
                        <div style="text-align:center;">
                            <img src="{{ asset('storage/'.$business->logo) }}"
                                 style="height:48px;border-radius:8px;object-fit:cover;" alt="Logo">
                            <div style="font-size:0.6875rem;color:var(--sa-text-muted);margin-top:0.25rem;">Logo</div>
                        </div>
                        @endif
                        @if($business->cover_image)
                        <div style="text-align:center;">
                            <img src="{{ asset('storage/'.$business->cover_image) }}"
                                 style="height:48px;border-radius:8px;object-fit:cover;max-width:120px;" alt="Cover">
                            <div style="font-size:0.6875rem;color:var(--sa-text-muted);margin-top:0.25rem;">Cover</div>
                        </div>
                        @endif
                    </div>
                    <p style="font-size:0.75rem;color:var(--sa-text-muted);margin-top:0.5rem;margin-bottom:0;">
                        Upload new banners below or use the business images directly in your ad design.
                    </p>
                </div>
                @endif

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="sa-label">Desktop Banner <small class="text-muted">1200×300px</small></label>
                        <input type="file" name="banner_desktop" class="sa-input @error('banner_desktop') is-invalid @enderror"
                               accept="image/*" onchange="previewBanner(this,'desktop')">
                        <div id="preview-desktop" class="mt-2" style="display:none;">
                            <img style="width:100%;height:60px;object-fit:cover;border-radius:6px;border:1px solid var(--sa-border);">
                        </div>
                        @error('banner_desktop')<div class="sa-error">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="sa-label">Tablet Banner <small class="text-muted">800×200px</small></label>
                        <input type="file" name="banner_tablet" class="sa-input @error('banner_tablet') is-invalid @enderror"
                               accept="image/*" onchange="previewBanner(this,'tablet')">
                        <div id="preview-tablet" class="mt-2" style="display:none;">
                            <img style="width:100%;height:60px;object-fit:cover;border-radius:6px;border:1px solid var(--sa-border);">
                        </div>
                        @error('banner_tablet')<div class="sa-error">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="sa-label">Mobile Banner <small class="text-muted">600×150px</small></label>
                        <input type="file" name="banner_mobile" class="sa-input @error('banner_mobile') is-invalid @enderror"
                               accept="image/*" onchange="previewBanner(this,'mobile')">
                        <div id="preview-mobile" class="mt-2" style="display:none;">
                            <img style="width:100%;height:60px;object-fit:cover;border-radius:6px;border:1px solid var(--sa-border);">
                        </div>
                        @error('banner_mobile')<div class="sa-error">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="sa-label">Universal Banner <small class="text-muted">all devices</small></label>
                        <input type="file" name="banner_all" id="bannerAllInput"
                               class="sa-input @error('banner_all') is-invalid @enderror"
                               accept="image/*" onchange="previewBanner(this,'all');updatePreviewImage(this)">
                        <div id="preview-all" class="mt-2" style="display:none;">
                            <img style="width:100%;height:60px;object-fit:cover;border-radius:6px;border:1px solid var(--sa-border);">
                        </div>
                        @error('banner_all')<div class="sa-error">{{ $message }}</div>@enderror
                    </div>
                </div>
            </div>

            {{-- Placement Assignment --}}
            <div class="sa-card sa-card-body">
                <h3 class="mb-3"><i class="bi bi-grid-3x3"></i> Ad Placements</h3>
                <p style="font-size:0.8125rem;color:var(--sa-text-muted);margin-bottom:1.5rem;">
                    Select where this ad should appear on the platform
                </p>
                <div class="row g-2">
                    @foreach($slots as $slot)
                        <div class="col-md-6">
                            <label class="d-flex align-items-center p-3 border rounded"
                                   style="cursor:pointer;transition:all 0.2s;"
                                   onmouseover="this.style.background='var(--sa-bg)'"
                                   onmouseout="this.style.background='transparent'">
                                <input type="checkbox" name="slots[]" value="{{ $slot->id }}"
                                       {{ in_array($slot->id, old('slots', [])) ? 'checked' : '' }}
                                       class="form-check-input me-2">
                                <div>
                                    <div style="font-weight:600;font-size:0.875rem;">{{ $slot->name }}</div>
                                    <div style="font-size:0.75rem;color:var(--sa-text-muted);">{{ $slot->page }} — {{ $slot->position }}</div>
                                </div>
                            </label>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- ── Sidebar ──────────────────────────────────────── --}}
        <div class="col-lg-4">

            {{-- Live Ad Preview --}}
            <div class="sa-card sa-card-body mb-4" style="position:sticky;top:80px;">
                <h3 class="mb-3" style="font-size:0.875rem;text-transform:uppercase;letter-spacing:0.05em;color:var(--sa-text-muted);">
                    <i class="bi bi-eye"></i> Live Preview
                </h3>

                {{-- Card preview --}}
                <div id="adPreviewCard" style="border:1px solid var(--sa-border);border-radius:var(--sa-radius-lg);overflow:hidden;background:var(--sa-card);">
                    <div id="previewBannerWrap" style="height:120px;background:linear-gradient(135deg,#A62C2C,#c94040);display:flex;align-items:center;justify-content:center;position:relative;overflow:hidden;">
                        <img id="previewBannerImg" src="" alt=""
                             style="width:100%;height:100%;object-fit:cover;display:none;position:absolute;inset:0;">
                        <div id="previewBannerFallback" style="text-align:center;color:rgba(255,255,255,0.7);">
                            <i class="bi bi-image" style="font-size:2rem;"></i>
                            <div style="font-size:0.75rem;margin-top:0.25rem;">Banner Image</div>
                        </div>
                    </div>
                    <div style="padding:0.875rem;">
                        @if($business && $business->logo)
                        <div style="display:flex;align-items:center;gap:0.5rem;margin-bottom:0.5rem;">
                            <img src="{{ asset('storage/'.$business->logo) }}" id="previewLogo"
                                 style="width:32px;height:32px;border-radius:8px;object-fit:cover;">
                            <div>
                                <div id="previewBusinessName" style="font-size:0.75rem;font-weight:700;color:var(--sa-text-muted);">
                                    {{ $business->name }}
                                </div>
                                <div style="font-size:0.625rem;color:var(--sa-text-muted);">Sponsored</div>
                            </div>
                        </div>
                        @else
                        <div style="display:flex;align-items:center;gap:0.5rem;margin-bottom:0.5rem;" id="previewLogoRow">
                            <div id="previewLogo" style="width:32px;height:32px;border-radius:8px;background:var(--sa-red-light);display:flex;align-items:center;justify-content:center;">
                                <i class="bi bi-shop" style="font-size:0.875rem;color:var(--sa-red);"></i>
                            </div>
                            <div>
                                <div id="previewBusinessName" style="font-size:0.75rem;font-weight:700;color:var(--sa-text-muted);">Business Name</div>
                                <div style="font-size:0.625rem;color:var(--sa-text-muted);">Sponsored</div>
                            </div>
                        </div>
                        @endif
                        <div id="previewHeadline"
                             style="font-size:0.9375rem;font-weight:700;line-height:1.3;margin-bottom:0.25rem;min-height:1.2em;color:var(--sa-text);">
                            {{ $prefill['headline'] ?? 'Ad Headline' }}
                        </div>
                        <div id="previewDescription"
                             style="font-size:0.75rem;color:var(--sa-text-secondary);margin-bottom:0.75rem;min-height:1em;line-height:1.4;">
                            {{ $prefill['description'] ?? '' }}
                        </div>
                        <div style="display:flex;gap:0.5rem;flex-wrap:wrap;">
                            <span id="previewCta"
                                  style="display:inline-flex;align-items:center;gap:0.25rem;padding:0.4rem 0.875rem;background:var(--sa-red);color:#fff;border-radius:var(--sa-radius-sm);font-size:0.75rem;font-weight:700;">
                                {{ $prefill['cta_text'] ?? 'Learn More' }}
                            </span>
                            <span id="previewWa"
                                  style="display:{{ !empty($prefill['whatsapp_number']) ? 'inline-flex' : 'none' }};align-items:center;gap:0.25rem;padding:0.4rem 0.875rem;background:#25D366;color:#fff;border-radius:var(--sa-radius-sm);font-size:0.75rem;font-weight:700;">
                                <i class="bi bi-whatsapp"></i> WhatsApp
                            </span>
                        </div>
                    </div>
                </div>

                {{-- Preview device tabs --}}
                <div style="display:flex;gap:0.375rem;margin-top:0.75rem;">
                    @foreach(['card'=>'Card','banner'=>'Banner','mobile'=>'Mobile'] as $pv => $pvLabel)
                        <button type="button" onclick="switchPreviewMode('{{$pv}}')"
                                class="sa-btn sa-btn-ghost sa-btn-sm flex-fill" id="pvBtn{{$pv}}"
                                style="font-size:0.75rem;{{ $pv === 'card' ? 'background:var(--sa-bg);font-weight:700;' : '' }}">
                            {{ $pvLabel }}
                        </button>
                    @endforeach
                </div>

                <p style="font-size:0.6875rem;color:var(--sa-text-muted);text-align:center;margin:0.5rem 0 0;">
                    Preview updates as you type
                </p>
            </div>

            {{-- Advertiser --}}
            <div class="sa-card sa-card-body mb-4">
                <h3 class="mb-3"><i class="bi bi-building"></i> Advertiser</h3>
                <div class="mb-3">
                    <label class="sa-label">Select Advertiser <span class="text-danger">*</span></label>
                    <select name="advertiser_id" class="sa-input @error('advertiser_id') is-invalid @enderror" required>
                        <option value="">Choose advertiser…</option>
                        @foreach($advertisers as $advertiser)
                            <option value="{{ $advertiser->id }}"
                                    {{ old('advertiser_id') == $advertiser->id ? 'selected' : '' }}>
                                {{ $advertiser->business_name }}
                            </option>
                        @endforeach
                    </select>
                    @error('advertiser_id')<div class="sa-error">{{ $message }}</div>@enderror
                </div>
                <a href="{{ route('admin.advertisers.create') }}" class="sa-btn sa-btn-muted w-100" target="_blank">
                    <i class="bi bi-plus-circle"></i> Add New Advertiser
                </a>
            </div>

            {{-- Settings --}}
            <div class="sa-card sa-card-body mb-4">
                <h3 class="mb-3"><i class="bi bi-gear"></i> Settings</h3>
                <div class="mb-3">
                    <label class="sa-label">Ad Type <span class="text-danger">*</span></label>
                    <select name="type" class="sa-input @error('type') is-invalid @enderror" required>
                        @php $selType = old('type', $prefill['type'] ?? 'banner'); @endphp
                        <option value="banner"            {{ $selType === 'banner'            ? 'selected' : '' }}>Banner</option>
                        <option value="card"              {{ $selType === 'card'              ? 'selected' : '' }}>Card</option>
                        <option value="sponsored_listing" {{ $selType === 'sponsored_listing' ? 'selected' : '' }}>Sponsored Listing</option>
                        <option value="featured_business" {{ $selType === 'featured_business' ? 'selected' : '' }}>Featured Business</option>
                        <option value="promotional"       {{ $selType === 'promotional'       ? 'selected' : '' }}>Promotional</option>
                    </select>
                    @error('type')<div class="sa-error">{{ $message }}</div>@enderror
                </div>
                <div class="mb-3">
                    <label class="sa-label">Priority <small class="text-muted">(0–100)</small></label>
                    <input type="number" name="priority" class="sa-input @error('priority') is-invalid @enderror"
                           value="{{ old('priority', 0) }}" min="0" max="100">
                    <div style="font-size:0.75rem;color:var(--sa-text-muted);margin-top:0.25rem;">Higher number shows first</div>
                    @error('priority')<div class="sa-error">{{ $message }}</div>@enderror
                </div>
                <div class="mb-0">
                    <label class="sa-label">Status <span class="text-danger">*</span></label>
                    <select name="status" class="sa-input @error('status') is-invalid @enderror" required>
                        <option value="draft"      {{ old('status') === 'draft'      ? 'selected' : '' }}>Draft</option>
                        <option value="active"     {{ old('status','active') === 'active' ? 'selected' : '' }}>Active</option>
                        <option value="paused"     {{ old('status') === 'paused'     ? 'selected' : '' }}>Paused</option>
                        <option value="scheduled"  {{ old('status') === 'scheduled'  ? 'selected' : '' }}>Scheduled</option>
                    </select>
                    @error('status')<div class="sa-error">{{ $message }}</div>@enderror
                </div>
            </div>

            {{-- Schedule --}}
            <div class="sa-card sa-card-body mb-4">
                <h3 class="mb-3"><i class="bi bi-calendar-event"></i> Schedule & Expiry</h3>
                <div class="mb-3">
                    <label class="sa-label">Start Date</label>
                    <input type="datetime-local" name="starts_at"
                           class="sa-input @error('starts_at') is-invalid @enderror"
                           value="{{ old('starts_at') }}">
                    <div style="font-size:0.75rem;color:var(--sa-text-muted);margin-top:0.25rem;">Leave empty to start immediately</div>
                    @error('starts_at')<div class="sa-error">{{ $message }}</div>@enderror
                </div>
                <div class="mb-3">
                    <label class="sa-label">End / Expiry Date</label>
                    <input type="datetime-local" name="ends_at"
                           class="sa-input @error('ends_at') is-invalid @enderror"
                           value="{{ old('ends_at') }}">
                    <div style="font-size:0.75rem;color:var(--sa-text-muted);margin-top:0.25rem;">Leave empty for no expiry</div>
                    @error('ends_at')<div class="sa-error">{{ $message }}</div>@enderror
                </div>

                {{-- Quick expiry shortcuts --}}
                <div style="display:flex;gap:0.375rem;flex-wrap:wrap;">
                    @foreach(['7 days' => 7, '14 days' => 14, '30 days' => 30, '90 days' => 90] as $label => $days)
                        <button type="button" class="sa-btn sa-btn-ghost sa-btn-sm"
                                style="font-size:0.7rem;"
                                onclick="setExpiry({{ $days }})">
                            {{ $label }}
                        </button>
                    @endforeach
                </div>
            </div>

            {{-- Notes --}}
            <div class="sa-card sa-card-body mb-4">
                <h3 class="mb-3"><i class="bi bi-sticky"></i> Internal Notes</h3>
                <textarea name="notes" class="sa-input @error('notes') is-invalid @enderror" rows="3"
                          placeholder="Internal notes about this campaign…">{{ old('notes') }}</textarea>
                @error('notes')<div class="sa-error">{{ $message }}</div>@enderror
            </div>

            {{-- Actions --}}
            <div class="d-grid gap-2">
                <button type="submit" class="sa-btn sa-btn-red">
                    <i class="bi bi-check-circle"></i> Create Ad
                </button>
                <a href="{{ route('admin.community-ads.index') }}" class="sa-btn sa-btn-muted">
                    <i class="bi bi-x-circle"></i> Cancel
                </a>
            </div>
        </div>
    </div>
</form>

@push('scripts')
<script>
// ── Live preview update ───────────────────────────────────
function updatePreview() {
    const headline = document.getElementById('adHeadline')?.value || '';
    const description = document.getElementById('adDescription')?.value || '';
    const ctaText = document.getElementById('adCtaText')?.value || 'Learn More';
    const whatsapp = document.getElementById('adWhatsapp')?.value || '';
    const title = document.getElementById('adTitle')?.value || '';

    const ph = document.getElementById('previewHeadline');
    const pd = document.getElementById('previewDescription');
    const pc = document.getElementById('previewCta');
    const pw = document.getElementById('previewWa');
    const pbn = document.getElementById('previewBusinessName');

    if (ph) ph.textContent = headline || 'Ad Headline';
    if (pd) pd.textContent = description;
    if (pc) pc.textContent = ctaText;
    if (pw) pw.style.display = whatsapp ? 'inline-flex' : 'none';
    if (pbn && !pbn.dataset.fixed) pbn.textContent = title || 'Business Name';
}

// ── Banner image preview ─────────────────────────────────
function previewBanner(input, device) {
    const wrap = document.getElementById(`preview-${device}`);
    if (!input.files[0] || !wrap) return;
    const img = wrap.querySelector('img');
    img.src = URL.createObjectURL(input.files[0]);
    wrap.style.display = '';
}

function updatePreviewImage(input) {
    if (!input.files[0]) return;
    const previewImg = document.getElementById('previewBannerImg');
    const fallback = document.getElementById('previewBannerFallback');
    if (previewImg) {
        previewImg.src = URL.createObjectURL(input.files[0]);
        previewImg.style.display = '';
        if (fallback) fallback.style.display = 'none';
    }
}

// ── Preview mode tabs ────────────────────────────────────
function switchPreviewMode(mode) {
    const card = document.getElementById('adPreviewCard');
    document.querySelectorAll('[id^=pvBtn]').forEach(b => {
        b.style.background = '';
        b.style.fontWeight = '';
    });
    const activeBtn = document.getElementById('pvBtn' + mode);
    if (activeBtn) { activeBtn.style.background = 'var(--sa-bg)'; activeBtn.style.fontWeight = '700'; }

    if (mode === 'banner') {
        card.style.borderRadius = '0';
        const bannerWrap = document.getElementById('previewBannerWrap');
        if (bannerWrap) { bannerWrap.style.height = '80px'; }
    } else if (mode === 'mobile') {
        card.style.maxWidth = '280px';
        card.style.margin = '0 auto';
    } else {
        card.style.borderRadius = '';
        card.style.maxWidth = '';
        card.style.margin = '';
        const bannerWrap = document.getElementById('previewBannerWrap');
        if (bannerWrap) { bannerWrap.style.height = '120px'; }
    }
}

// ── Quick expiry shortcuts ───────────────────────────────
function setExpiry(days) {
    const d = new Date();
    d.setDate(d.getDate() + days);
    const pad = n => String(n).padStart(2, '0');
    const val = `${d.getFullYear()}-${pad(d.getMonth()+1)}-${pad(d.getDate())}T${pad(d.getHours())}:${pad(d.getMinutes())}`;
    const endsAt = document.querySelector('[name="ends_at"]');
    if (endsAt) endsAt.value = val;
}

// ── Business quick-select (auto-fill from dropdown) ──────
function applyBusinessPrefill() {
    const sel = document.getElementById('quickBusinessSelect');
    if (!sel || !sel.value) { alert('Please select a business first.'); return; }
    const opt = sel.options[sel.selectedIndex];

    const map = {
        'adTitle':       opt.dataset.name + ' — Featured Business Ad',
        'adHeadline':    opt.dataset.headline,
        'adDescription': opt.dataset.description,
        'adCtaText':     'Visit Business',
        'adWhatsapp':    opt.dataset.whatsapp,
    };

    Object.entries(map).forEach(([id, val]) => {
        const el = document.getElementById(id);
        if (el && val) el.value = val;
    });

    // Update CTA URL (different field name)
    const ctaUrlEl = document.querySelector('[name="cta_url"]');
    if (ctaUrlEl && opt.dataset.ctaUrl) ctaUrlEl.value = opt.dataset.ctaUrl;

    // Update preview logo if business has one
    const logoUrl = opt.dataset.logo;
    const previewLogo = document.getElementById('previewLogo');
    const previewBn = document.getElementById('previewBusinessName');
    if (logoUrl && previewLogo) {
        if (previewLogo.tagName === 'IMG') {
            previewLogo.src = logoUrl;
        } else {
            const img = document.createElement('img');
            img.src = logoUrl;
            img.style.cssText = 'width:32px;height:32px;border-radius:8px;object-fit:cover;';
            previewLogo.replaceWith(img);
        }
    }
    if (previewBn) {
        previewBn.textContent = opt.dataset.name;
        previewBn.dataset.fixed = '1';
    }

    // Update banner preview if cover image exists
    const coverUrl = opt.dataset.cover;
    if (coverUrl) {
        const bannerImg = document.getElementById('previewBannerImg');
        const fallback = document.getElementById('previewBannerFallback');
        if (bannerImg) {
            bannerImg.src = coverUrl;
            bannerImg.style.display = '';
            if (fallback) fallback.style.display = 'none';
        }
    }

    updatePreview();
}
</script>
@endpush
@endsection
