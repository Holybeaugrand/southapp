@extends('layouts.app')
@section('title', 'Edit Listing')

@push('styles')
<style>
.svc-fields { display: none; }
.svc-fields.visible { display: block; }
.svc-tag-grid { display: flex; flex-wrap: wrap; gap: 0.5rem; }
.svc-tag {
    display: inline-flex; align-items: center; gap: 0.25rem;
    padding: 0.375rem 0.75rem; border-radius: 2rem;
    border: 1.5px solid var(--sa-border); background: var(--sa-card);
    font-size: 0.8125rem; font-weight: 500; cursor: pointer;
    transition: var(--sa-transition); user-select: none;
}
.svc-tag:hover { border-color: var(--sa-red-border); color: var(--sa-red); }
.svc-tag input[type=radio] { display: none; }
.svc-tag.selected {
    background: var(--sa-red-light); border-color: var(--sa-red);
    color: var(--sa-red); font-weight: 600;
}
.svc-divider {
    display: flex; align-items: center; gap: 0.75rem;
    margin: 1rem 0 0.75rem; color: var(--sa-text-muted); font-size: 0.75rem;
}
.svc-divider::before, .svc-divider::after {
    content: ''; flex: 1; height: 1px; background: var(--sa-border-light);
}
</style>
@endpush

@section('content')
<div class="sa-page py-3">
    <h1 class="mb-1">Edit Listing</h1>
    <p class="text-secondary mb-3" style="font-size:0.875rem;">Update your listing details</p>

    @php $svcMeta = $listing->service_meta ?? []; @endphp

    <form action="{{ route('listings.update', $listing) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        {{-- Category --}}
        <div class="sa-card sa-card-body mb-3">
            <h3 class="mb-3">Category</h3>
            <div class="sa-form-group">
                <label class="sa-label">Category</label>
                <select name="category_id" class="sa-input" id="categorySelect" required>
                    @foreach(\App\Models\Category::where('is_active', true)->orderBy('sort_order')->get() as $cat)
                        <option value="{{ $cat->id }}"
                                data-is-service="{{ $cat->is_service ? '1' : '0' }}"
                                {{ $listing->category_id == $cat->id ? 'selected' : '' }}>
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="sa-form-group">
                <label class="sa-label">Subcategory</label>
                <select name="subcategory_id" class="sa-input" id="subcategorySelect">
                    <option value="">Select subcategory</option>
                    @foreach($listing->category->subcategories as $sub)
                        <option value="{{ $sub->id }}" {{ $listing->subcategory_id == $sub->id ? 'selected' : '' }}>
                            {{ $sub->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div id="serviceIndicator" style="{{ $listing->isServiceListing() ? '' : 'display:none;' }}" class="mt-2">
                <div style="display:flex;align-items:center;gap:0.5rem;padding:0.625rem 0.875rem;background:var(--sa-red-light);border:1px solid var(--sa-red-border);border-radius:var(--sa-radius);font-size:0.8125rem;color:var(--sa-red);font-weight:600;">
                    <i class="bi bi-briefcase-fill"></i> Service category — service-specific fields are shown below
                </div>
            </div>
        </div>

        {{-- Photos --}}
        <div class="sa-card sa-card-body mb-3">
            <h3 class="mb-3">Current Photos</h3>
            @if($listing->images->count())
                <div class="sa-upload-preview mb-3">
                    @foreach($listing->images as $img)
                        <div class="sa-upload-thumb {{ $img->is_cover ? 'cover' : '' }}">
                            <img src="{{ asset('storage/' . $img->path) }}" alt="">
                            <label style="position:absolute;top:4px;left:4px;">
                                <input type="checkbox" name="remove_images[]" value="{{ $img->id }}" style="display:none;">
                                <span class="remove-btn"
                                      onclick="this.previousElementSibling.checked = !this.previousElementSibling.checked; this.style.background = this.previousElementSibling.checked ? 'var(--sa-danger)' : 'rgba(0,0,0,0.6)';">&times;</span>
                            </label>
                        </div>
                    @endforeach
                </div>
                <p style="font-size:0.75rem;color:var(--sa-text-muted);">Click &times; to mark photos for removal</p>
            @endif
            <div class="sa-form-group">
                <label class="sa-label">Add More Photos</label>
                <input type="file" name="new_images[]" multiple accept="image/*" class="sa-input">
            </div>
        </div>

        {{-- Details --}}
        <div class="sa-card sa-card-body mb-3">
            <h3 class="mb-3">Details</h3>
            <div class="sa-form-group">
                <label class="sa-label" id="titleLabel">{{ $listing->isServiceListing() ? 'Service Name' : 'Title' }}</label>
                <input type="text" name="title" class="sa-input" value="{{ old('title', $listing->title) }}" required>
                @error('title')<div class="sa-error">{{ $message }}</div>@enderror
            </div>
            <div class="sa-form-group">
                <label class="sa-label">Description</label>
                <textarea name="description" class="sa-input" rows="5" required>{{ old('description', $listing->description) }}</textarea>
            </div>
            <div class="row g-2">
                <div class="col-6">
                    <div class="sa-form-group">
                        <label class="sa-label" id="priceLabel">{{ $listing->isServiceListing() ? 'Starting Price (R)' : 'Price (R)' }}</label>
                        <input type="number" name="price" class="sa-input" value="{{ old('price', $listing->price) }}" required>
                    </div>
                </div>
                <div class="col-6" id="conditionField" style="{{ $listing->isServiceListing() ? 'display:none;' : '' }}">
                    <div class="sa-form-group">
                        <label class="sa-label">Condition</label>
                        <select name="condition" class="sa-input">
                            @foreach(['new'=>'New','like_new'=>'Like New','good'=>'Good','fair'=>'Fair'] as $val => $label)
                                <option value="{{ $val }}" {{ old('condition', $listing->condition) == $val ? 'selected' : '' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>
        </div>

        {{-- ── SERVICE FIELDS ──────────────────────────────────────────── --}}
        <div class="sa-card sa-card-body mb-3 svc-fields {{ $listing->isServiceListing() ? 'visible' : '' }}"
             id="serviceFields">
            <h3 class="mb-1"><span class="text-red"><i class="bi bi-briefcase"></i></span> Service Details</h3>
            <p class="text-secondary mb-3" style="font-size:0.8125rem;">Help clients understand your service offering</p>

            <div class="sa-form-group">
                <label class="sa-label">Pricing Model</label>
                <div class="svc-tag-grid">
                    @php
                        $pricingModels = ['hourly'=>'Per Hour','fixed'=>'Fixed Price','quote'=>'Quote-based','per_project'=>'Per Project','negotiable'=>'Negotiable'];
                        $curPricing = old('service_meta.pricing_model', $svcMeta['pricing_model'] ?? '');
                    @endphp
                    @foreach($pricingModels as $val => $label)
                        <label class="svc-tag {{ $curPricing === $val ? 'selected' : '' }}">
                            <input type="radio" name="service_meta[pricing_model]" value="{{ $val }}"
                                   {{ $curPricing === $val ? 'checked' : '' }}>
                            {{ $label }}
                        </label>
                    @endforeach
                </div>
            </div>

            <div class="sa-form-group">
                <label class="sa-label">Pricing Note <span class="text-secondary" style="font-size:0.75rem;">(optional)</span></label>
                <input type="text" name="service_meta[pricing_note]" class="sa-input"
                       value="{{ old('service_meta.pricing_note', $svcMeta['pricing_note'] ?? '') }}"
                       placeholder="e.g. Minimum call-out fee R350, travel costs extra">
            </div>

            <div class="svc-divider">Delivery</div>

            <div class="sa-form-group">
                <label class="sa-label">Service Delivery</label>
                <div class="svc-tag-grid">
                    @php
                        $remoteOptions = ['remote'=>'Remote / Online','in_person'=>'In-Person Only','both'=>'Remote & In-Person'];
                        $curRemote = old('service_meta.remote_options', $svcMeta['remote_options'] ?? '');
                    @endphp
                    @foreach($remoteOptions as $val => $label)
                        <label class="svc-tag {{ $curRemote === $val ? 'selected' : '' }}">
                            <input type="radio" name="service_meta[remote_options]" value="{{ $val }}"
                                   {{ $curRemote === $val ? 'checked' : '' }}>
                            {{ $label }}
                        </label>
                    @endforeach
                </div>
            </div>

            <div class="sa-form-group">
                <label class="sa-label">Service Areas</label>
                <input type="text" name="service_meta[service_areas]" class="sa-input"
                       value="{{ old('service_meta.service_areas', $svcMeta['service_areas'] ?? '') }}"
                       placeholder="e.g. Johannesburg, Sandton, Midrand">
            </div>

            <div class="svc-divider">Booking</div>

            <div class="sa-form-group">
                <label class="sa-label">Preferred Booking Method</label>
                <div class="svc-tag-grid">
                    @php
                        $bookingOptions = ['whatsapp'=>'WhatsApp','call'=>'Phone Call','email'=>'Email','in_person'=>'Walk-in','online'=>'Online Form'];
                        $curBooking = old('service_meta.booking_preference', $svcMeta['booking_preference'] ?? '');
                    @endphp
                    @foreach($bookingOptions as $val => $label)
                        <label class="svc-tag {{ $curBooking === $val ? 'selected' : '' }}">
                            <input type="radio" name="service_meta[booking_preference]" value="{{ $val }}"
                                   {{ $curBooking === $val ? 'checked' : '' }}>
                            {{ $label }}
                        </label>
                    @endforeach
                </div>
            </div>

            <div class="sa-form-group">
                <label class="sa-label">Estimated Response Time</label>
                <select name="service_meta[response_time]" class="sa-input">
                    <option value="">Select response time</option>
                    @php $curRT = old('service_meta.response_time', $svcMeta['response_time'] ?? ''); @endphp
                    @foreach(['Within 1 hour','Within a few hours','Same day','Within 24 hours','Within 48 hours','1–3 business days'] as $rt)
                        <option value="{{ $rt }}" {{ $curRT === $rt ? 'selected' : '' }}>{{ $rt }}</option>
                    @endforeach
                </select>
            </div>

            <div class="sa-form-group">
                <label class="sa-label">Availability</label>
                <input type="text" name="service_meta[availability]" class="sa-input"
                       value="{{ old('service_meta.availability', $svcMeta['availability'] ?? '') }}"
                       placeholder="e.g. Mon–Fri 8am–5pm, Weekends by appointment">
            </div>

            <div class="svc-divider">Credentials</div>

            <div class="sa-form-group">
                <label class="sa-label">Experience Level</label>
                <div class="svc-tag-grid">
                    @php $curExp = old('service_meta.experience_level', $svcMeta['experience_level'] ?? ''); @endphp
                    @foreach(['entry'=>'Entry Level','intermediate'=>'Intermediate','expert'=>'Expert / Senior'] as $val => $label)
                        <label class="svc-tag {{ $curExp === $val ? 'selected' : '' }}">
                            <input type="radio" name="service_meta[experience_level]" value="{{ $val }}"
                                   {{ $curExp === $val ? 'checked' : '' }}>
                            {{ $label }}
                        </label>
                    @endforeach
                </div>
            </div>

            <div class="sa-form-group mb-0">
                <label class="sa-label">Certifications / Licences <span class="text-secondary" style="font-size:0.75rem;">(optional)</span></label>
                <textarea name="service_meta[certifications]" class="sa-input" rows="2"
                          placeholder="e.g. CETA Accredited, Wireman's Licence, CIDB Registered">{{ old('service_meta.certifications', $svcMeta['certifications'] ?? '') }}</textarea>
            </div>
        </div>

        {{-- Location & Contact --}}
        <div class="sa-card sa-card-body mb-3">
            <h3 class="mb-3">Location & Contact</h3>
            <div class="sa-form-group">
                <label class="sa-label">City</label>
                <select name="city_id" class="sa-input" required>
                    @foreach($cities as $city)
                        <option value="{{ $city->id }}" {{ old('city_id', $listing->city_id) == $city->id ? 'selected' : '' }}>{{ $city->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="sa-form-group">
                <label class="sa-label" id="areaLabel">{{ $listing->isServiceListing() ? 'Primary Location / Base Area' : 'Area' }}</label>
                <input type="text" name="location_detail" class="sa-input"
                       value="{{ old('location_detail', $listing->location_detail) }}">
            </div>
            <div class="sa-form-group">
                <label class="sa-label">WhatsApp</label>
                <input type="tel" name="contact_whatsapp" class="sa-input"
                       value="{{ old('contact_whatsapp', $listing->contact_whatsapp) }}">
            </div>
            <div class="sa-form-group">
                <label class="sa-label">Phone</label>
                <input type="tel" name="contact_phone" class="sa-input"
                       value="{{ old('contact_phone', $listing->contact_phone) }}">
            </div>
            <div class="sa-form-group mb-0" id="emailContactField"
                 style="{{ $listing->isServiceListing() ? '' : 'display:none;' }}">
                <label class="sa-label">Email</label>
                <input type="email" name="contact_email" class="sa-input"
                       value="{{ old('contact_email', $listing->contact_email ?? auth()->user()->email) }}"
                       placeholder="you@example.com">
            </div>
        </div>

        <div class="d-flex gap-2 mb-4">
            <button type="submit" class="sa-btn sa-btn-primary sa-btn-lg flex-fill">
                <i class="bi bi-check-circle"></i> Save Changes
            </button>
        </div>
    </form>

    {{-- Danger zone --}}
    <div class="sa-card sa-card-body mb-4" style="border-color:var(--sa-red-border);">
        <h3 style="color:var(--sa-danger);">Danger Zone</h3>
        <div class="d-flex gap-2 mt-3">
            @if($listing->status === 'active')
                <form action="{{ route('listings.sold', $listing) }}" method="POST">
                    @csrf @method('PATCH')
                    <button type="submit" class="sa-btn sa-btn-outline sa-btn-sm">Mark as Sold</button>
                </form>
            @elseif($listing->status === 'sold')
                <form action="{{ route('listings.active', $listing) }}" method="POST">
                    @csrf @method('PATCH')
                    <button type="submit" class="sa-btn sa-btn-outline sa-btn-sm">Reactivate</button>
                </form>
            @endif
            <form action="{{ route('listings.destroy', $listing) }}" method="POST" onsubmit="return confirm('Are you sure? This cannot be undone.')">
                @csrf @method('DELETE')
                <button type="submit" class="sa-btn sa-btn-danger sa-btn-sm">Delete Listing</button>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
const SERVICE_CATEGORY_IDS = @json($serviceCategories);

const catSelect = document.getElementById('categorySelect');
const subSelect = document.getElementById('subcategorySelect');

catSelect.addEventListener('change', function () {
    const catId = this.value;
    subSelect.innerHTML = '<option value="">Select subcategory</option>';
    if (catId) {
        fetch(`/api/categories/${catId}/subcategories`)
            .then(r => r.json())
            .then(subs => subs.forEach(s => {
                subSelect.innerHTML += `<option value="${s.id}">${s.name}</option>`;
            }));
    }
    toggleServiceMode(catId);
});

function toggleServiceMode(catId) {
    const isService = SERVICE_CATEGORY_IDS.includes(parseInt(catId));
    document.getElementById('serviceFields').classList.toggle('visible', isService);
    document.getElementById('conditionField').style.display = isService ? 'none' : '';
    document.getElementById('serviceIndicator').style.display = isService ? '' : 'none';
    document.getElementById('emailContactField').style.display = isService ? '' : 'none';
    document.getElementById('titleLabel').textContent = isService ? 'Service Name' : 'Title';
    document.getElementById('priceLabel').textContent = isService ? 'Starting Price (R)' : 'Price (R)';
    document.getElementById('areaLabel').textContent = isService ? 'Primary Location / Base Area' : 'Area';
}

document.querySelectorAll('.svc-tag').forEach(tag => {
    tag.addEventListener('click', function () {
        const input = this.querySelector('input[type=radio]');
        if (input) {
            document.querySelectorAll(`.svc-tag input[name="${input.name}"]`).forEach(r => {
                r.closest('.svc-tag').classList.remove('selected');
            });
            this.classList.add('selected');
        }
    });
});
</script>
@endpush
@endsection
