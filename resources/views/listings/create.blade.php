@extends('layouts.app')
@section('title', 'Post a Listing')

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
.svc-tag input[type=radio], .svc-tag input[type=checkbox] { display: none; }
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
    <h1 class="mb-1">Post a Listing</h1>
    <p class="text-secondary mb-3" style="font-size:0.875rem;">Fill in the details to publish your listing</p>

    {{-- Step indicator --}}
    <div class="sa-steps mb-4">
        <div class="sa-step active" id="stepInd1"><div class="sa-step-dot">1</div></div>
        <div class="sa-step-line"></div>
        <div class="sa-step" id="stepInd2"><div class="sa-step-dot">2</div></div>
        <div class="sa-step-line"></div>
        <div class="sa-step" id="stepInd3"><div class="sa-step-dot">3</div></div>
        <div class="sa-step-line"></div>
        <div class="sa-step" id="stepInd4"><div class="sa-step-dot">4</div></div>
    </div>

    <form action="{{ route('listings.store') }}" method="POST" enctype="multipart/form-data" id="listingForm">
        @csrf

        {{-- Step 1: Category --}}
        <div class="sa-card sa-card-body mb-3" id="step1">
            <h3 class="mb-3"><span class="text-red">1.</span> Category</h3>
            <div class="sa-form-group">
                <label class="sa-label">Category</label>
                <select name="category_id" class="sa-input" id="categorySelect" required>
                    <option value="">Choose a category</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}"
                                data-is-service="{{ $cat->is_service ? '1' : '0' }}"
                                {{ old('category_id') == $cat->id ? 'selected' : '' }}>
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>
                @error('category_id')<div class="sa-error">{{ $message }}</div>@enderror
            </div>
            <div class="sa-form-group">
                <label class="sa-label">Subcategory</label>
                <select name="subcategory_id" class="sa-input" id="subcategorySelect">
                    <option value="">Select subcategory</option>
                </select>
            </div>

            {{-- SERVICE INDICATOR --}}
            <div id="serviceIndicator" style="display:none;" class="mt-2">
                <div style="display:flex;align-items:center;gap:0.5rem;padding:0.625rem 0.875rem;background:var(--sa-red-light);border:1px solid var(--sa-red-border);border-radius:var(--sa-radius);font-size:0.8125rem;color:var(--sa-red);font-weight:600;">
                    <i class="bi bi-briefcase-fill"></i>
                    Service category selected — extra service fields will appear below
                </div>
            </div>
        </div>

        {{-- Step 2: Photos --}}
        <div class="sa-card sa-card-body mb-3" id="step2">
            <h3 class="mb-3"><span class="text-red">2.</span> Photos</h3>
            <div class="sa-upload-area" id="uploadArea" onclick="document.getElementById('imageInput').click()">
                <i class="bi bi-camera"></i>
                <p style="font-size:0.875rem;color:var(--sa-text-secondary);margin-bottom:0;">Tap to add photos (max 10)</p>
            </div>
            <input type="file" name="images[]" id="imageInput" multiple accept="image/*" class="d-none">
            <input type="hidden" name="cover_index" id="coverIndex" value="0">
            <div class="sa-upload-preview" id="previewGrid"></div>
            @error('images')<div class="sa-error">{{ $message }}</div>@enderror
            @error('images.*')<div class="sa-error">{{ $message }}</div>@enderror
        </div>

        {{-- Step 3: Details (standard) --}}
        <div class="sa-card sa-card-body mb-3" id="step3">
            <h3 class="mb-3"><span class="text-red">3.</span> Details</h3>
            <div class="sa-form-group">
                <label class="sa-label" id="titleLabel">Title</label>
                <input type="text" name="title" class="sa-input" value="{{ old('title') }}"
                       placeholder="e.g. iPhone 15 Pro 256GB" maxlength="150" required
                       id="titleInput">
                @error('title')<div class="sa-error">{{ $message }}</div>@enderror
            </div>
            <div class="sa-form-group">
                <label class="sa-label" id="descLabel">Description</label>
                <textarea name="description" class="sa-input" rows="5"
                          placeholder="Describe your item in detail..." required
                          id="descInput">{{ old('description') }}</textarea>
                @error('description')<div class="sa-error">{{ $message }}</div>@enderror
            </div>
            <div class="row g-2">
                <div class="col-6">
                    <div class="sa-form-group">
                        <label class="sa-label" id="priceLabel">Price (R)</label>
                        <input type="number" name="price" class="sa-input" value="{{ old('price') }}"
                               placeholder="0" min="0" step="1" required id="priceInput">
                        @error('price')<div class="sa-error">{{ $message }}</div>@enderror
                    </div>
                </div>
                <div class="col-6" id="conditionField">
                    <div class="sa-form-group">
                        <label class="sa-label">Condition</label>
                        <select name="condition" class="sa-input" id="conditionSelect">
                            <option value="new" {{ old('condition') == 'new' ? 'selected' : '' }}>New</option>
                            <option value="like_new" {{ old('condition') == 'like_new' ? 'selected' : '' }}>Like New</option>
                            <option value="good" {{ old('condition', 'good') == 'good' ? 'selected' : '' }}>Good</option>
                            <option value="fair" {{ old('condition') == 'fair' ? 'selected' : '' }}>Fair</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>

        {{-- ── SERVICE FIELDS (shown only for service categories) ──────────── --}}
        <div class="sa-card sa-card-body mb-3 svc-fields" id="serviceFields">
            <h3 class="mb-1"><span class="text-red"><i class="bi bi-briefcase"></i></span> Service Details</h3>
            <p class="text-secondary mb-3" style="font-size:0.8125rem;">Help clients understand your service offering</p>

            {{-- Pricing model --}}
            <div class="sa-form-group">
                <label class="sa-label">Pricing Model</label>
                <div class="svc-tag-grid" id="pricingModelGrid">
                    @php
                        $pricingModels = [
                            'hourly' => 'Per Hour',
                            'fixed' => 'Fixed Price',
                            'quote' => 'Quote-based',
                            'per_project' => 'Per Project',
                            'negotiable' => 'Negotiable',
                        ];
                        $oldPricing = old('service_meta.pricing_model', '');
                    @endphp
                    @foreach($pricingModels as $val => $label)
                        <label class="svc-tag {{ $oldPricing === $val ? 'selected' : '' }}">
                            <input type="radio" name="service_meta[pricing_model]" value="{{ $val }}"
                                   {{ $oldPricing === $val ? 'checked' : '' }}>
                            {{ $label }}
                        </label>
                    @endforeach
                </div>
            </div>

            <div class="sa-form-group">
                <label class="sa-label">Pricing Note <span class="text-secondary" style="font-size:0.75rem;">(optional)</span></label>
                <input type="text" name="service_meta[pricing_note]" class="sa-input"
                       value="{{ old('service_meta.pricing_note') }}"
                       placeholder="e.g. Minimum call-out fee R350, travel costs extra">
            </div>

            <div class="svc-divider">Delivery</div>

            {{-- Remote / In-person --}}
            <div class="sa-form-group">
                <label class="sa-label">Service Delivery</label>
                <div class="svc-tag-grid">
                    @php
                        $remoteOptions = ['remote' => 'Remote / Online', 'in_person' => 'In-Person Only', 'both' => 'Remote & In-Person'];
                        $oldRemote = old('service_meta.remote_options', '');
                    @endphp
                    @foreach($remoteOptions as $val => $label)
                        <label class="svc-tag {{ $oldRemote === $val ? 'selected' : '' }}">
                            <input type="radio" name="service_meta[remote_options]" value="{{ $val }}"
                                   {{ $oldRemote === $val ? 'checked' : '' }}>
                            {{ $label }}
                        </label>
                    @endforeach
                </div>
            </div>

            <div class="sa-form-group">
                <label class="sa-label">Service Areas</label>
                <input type="text" name="service_meta[service_areas]" class="sa-input"
                       value="{{ old('service_meta.service_areas') }}"
                       placeholder="e.g. Johannesburg, Sandton, Midrand">
                @error('service_meta.service_areas')<div class="sa-error">{{ $message }}</div>@enderror
            </div>

            <div class="svc-divider">Booking</div>

            {{-- Booking preference --}}
            <div class="sa-form-group">
                <label class="sa-label">Preferred Booking Method</label>
                <div class="svc-tag-grid">
                    @php
                        $bookingOptions = [
                            'whatsapp' => 'WhatsApp',
                            'call' => 'Phone Call',
                            'email' => 'Email',
                            'in_person' => 'Walk-in',
                            'online' => 'Online Form',
                        ];
                        $oldBooking = old('service_meta.booking_preference', '');
                    @endphp
                    @foreach($bookingOptions as $val => $label)
                        <label class="svc-tag {{ $oldBooking === $val ? 'selected' : '' }}">
                            <input type="radio" name="service_meta[booking_preference]" value="{{ $val }}"
                                   {{ $oldBooking === $val ? 'checked' : '' }}>
                            {{ $label }}
                        </label>
                    @endforeach
                </div>
            </div>

            <div class="sa-form-group">
                <label class="sa-label">Estimated Response Time</label>
                <select name="service_meta[response_time]" class="sa-input">
                    <option value="">Select response time</option>
                    @foreach(['Within 1 hour','Within a few hours','Same day','Within 24 hours','Within 48 hours','1–3 business days'] as $rt)
                        <option value="{{ $rt }}" {{ old('service_meta.response_time') === $rt ? 'selected' : '' }}>{{ $rt }}</option>
                    @endforeach
                </select>
            </div>

            <div class="sa-form-group">
                <label class="sa-label">Availability</label>
                <input type="text" name="service_meta[availability]" class="sa-input"
                       value="{{ old('service_meta.availability') }}"
                       placeholder="e.g. Mon–Fri 8am–5pm, Weekends by appointment">
            </div>

            <div class="svc-divider">Credentials</div>

            {{-- Experience & certifications --}}
            <div class="sa-form-group">
                <label class="sa-label">Experience Level</label>
                <div class="svc-tag-grid">
                    @php $oldExp = old('service_meta.experience_level', ''); @endphp
                    @foreach(['entry' => 'Entry Level', 'intermediate' => 'Intermediate', 'expert' => 'Expert / Senior'] as $val => $label)
                        <label class="svc-tag {{ $oldExp === $val ? 'selected' : '' }}">
                            <input type="radio" name="service_meta[experience_level]" value="{{ $val }}"
                                   {{ $oldExp === $val ? 'checked' : '' }}>
                            {{ $label }}
                        </label>
                    @endforeach
                </div>
            </div>

            <div class="sa-form-group mb-0">
                <label class="sa-label">Certifications / Licences <span class="text-secondary" style="font-size:0.75rem;">(optional)</span></label>
                <textarea name="service_meta[certifications]" class="sa-input" rows="2"
                          placeholder="e.g. CETA Accredited, Wireman's Licence, CIDB Registered">{{ old('service_meta.certifications') }}</textarea>
            </div>
        </div>

        {{-- Step 4: Location & Contact --}}
        <div class="sa-card sa-card-body mb-3" id="step4">
            <h3 class="mb-3"><span class="text-red">4.</span> Location & Contact</h3>
            <div class="sa-form-group">
                <label class="sa-label">City</label>
                <select name="city_id" class="sa-input" required>
                    <option value="">Select city</option>
                    @foreach($cities as $city)
                        <option value="{{ $city->id }}" {{ old('city_id') == $city->id ? 'selected' : '' }}>{{ $city->name }}</option>
                    @endforeach
                </select>
                @error('city_id')<div class="sa-error">{{ $message }}</div>@enderror
            </div>
            <div class="sa-form-group">
                <label class="sa-label" id="areaLabel">Area / Neighbourhood <span class="text-secondary" style="font-size:0.75rem;">(optional)</span></label>
                <input type="text" name="location_detail" class="sa-input" value="{{ old('location_detail') }}"
                       placeholder="e.g. Sandton City area" id="areaInput">
            </div>
            <div class="sa-form-group">
                <label class="sa-label">WhatsApp Number</label>
                <input type="tel" name="contact_whatsapp" class="sa-input"
                       value="{{ old('contact_whatsapp', auth()->user()->sellerProfile?->whatsapp ?? auth()->user()->phone) }}"
                       placeholder="081 234 5678">
            </div>
            <div class="sa-form-group">
                <label class="sa-label">Phone Number <span class="text-secondary" style="font-size:0.75rem;">(optional)</span></label>
                <input type="tel" name="contact_phone" class="sa-input"
                       value="{{ old('contact_phone', auth()->user()->sellerProfile?->phone) }}"
                       placeholder="081 234 5678">
            </div>
            <div class="sa-form-group mb-0" id="emailContactField" style="display:none;">
                <label class="sa-label">Email</label>
                <input type="email" name="contact_email" class="sa-input"
                       value="{{ old('contact_email', auth()->user()->email) }}"
                       placeholder="you@example.com">
            </div>
        </div>

        <button type="submit" class="sa-btn sa-btn-primary sa-btn-lg sa-btn-block mb-4">
            <i class="bi bi-check-circle"></i> Publish Listing
        </button>
    </form>
</div>

@push('scripts')
<script>
const SERVICE_CATEGORY_IDS = @json($serviceCategories);

// ── Subcategory loading ──────────────────────────────────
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

// ── Service mode toggle ──────────────────────────────────
function toggleServiceMode(catId) {
    const isService = SERVICE_CATEGORY_IDS.includes(parseInt(catId));
    const serviceFields = document.getElementById('serviceFields');
    const conditionField = document.getElementById('conditionField');
    const indicator = document.getElementById('serviceIndicator');
    const emailField = document.getElementById('emailContactField');

    serviceFields.classList.toggle('visible', isService);
    conditionField.style.display = isService ? 'none' : '';
    indicator.style.display = isService ? '' : 'none';
    emailField.style.display = isService ? '' : 'none';

    // Update placeholder text for service context
    if (isService) {
        document.getElementById('titleLabel').textContent = 'Service Name';
        document.getElementById('titleInput').placeholder = 'e.g. Professional Plumbing Services';
        document.getElementById('descLabel').textContent = 'Service Description';
        document.getElementById('descInput').placeholder = 'Describe your service, experience, and what clients can expect…';
        document.getElementById('priceLabel').textContent = 'Starting Price (R)';
        document.getElementById('priceInput').placeholder = '0';
        document.getElementById('areaLabel').firstChild.textContent = 'Primary Location / Base Area ';
        document.getElementById('areaInput').placeholder = 'e.g. Midrand, Gauteng';
    } else {
        document.getElementById('titleLabel').textContent = 'Title';
        document.getElementById('titleInput').placeholder = 'e.g. iPhone 15 Pro 256GB';
        document.getElementById('descLabel').textContent = 'Description';
        document.getElementById('descInput').placeholder = 'Describe your item in detail…';
        document.getElementById('priceLabel').textContent = 'Price (R)';
        document.getElementById('priceInput').placeholder = '0';
        document.getElementById('areaLabel').firstChild.textContent = 'Area / Neighbourhood ';
        document.getElementById('areaInput').placeholder = 'e.g. Sandton City area';
    }
}

// ── Pill/tag radio buttons ───────────────────────────────
document.querySelectorAll('.svc-tag').forEach(tag => {
    tag.addEventListener('click', function () {
        const input = this.querySelector('input');
        const isRadio = input.type === 'radio';
        if (isRadio) {
            const name = input.name;
            document.querySelectorAll(`.svc-tag input[name="${name}"]`).forEach(r => {
                r.closest('.svc-tag').classList.remove('selected');
            });
            this.classList.add('selected');
        } else {
            this.classList.toggle('selected');
        }
    });
});

// ── Image preview ────────────────────────────────────────
const imageInput = document.getElementById('imageInput');
const previewGrid = document.getElementById('previewGrid');
let selectedFiles = [];

imageInput.addEventListener('change', function () {
    selectedFiles = selectedFiles.concat(Array.from(this.files)).slice(0, 10);
    renderPreviews();
});

function renderPreviews() {
    previewGrid.innerHTML = '';
    selectedFiles.forEach((file, i) => {
        const reader = new FileReader();
        reader.onload = function (e) {
            const div = document.createElement('div');
            div.className = 'sa-upload-thumb' + (i === parseInt(document.getElementById('coverIndex').value) ? ' cover' : '');
            div.innerHTML = `
                <img src="${e.target.result}" alt="">
                <button type="button" class="remove-btn" onclick="removeImage(${i})">&times;</button>
            `;
            div.addEventListener('click', function (ev) {
                if (ev.target.classList.contains('remove-btn')) return;
                document.getElementById('coverIndex').value = i;
                renderPreviews();
            });
            previewGrid.appendChild(div);
        };
        reader.readAsDataURL(file);
    });
    const dt = new DataTransfer();
    selectedFiles.forEach(f => dt.items.add(f));
    imageInput.files = dt.files;
}

function removeImage(idx) {
    selectedFiles.splice(idx, 1);
    if (parseInt(document.getElementById('coverIndex').value) >= selectedFiles.length) {
        document.getElementById('coverIndex').value = 0;
    }
    renderPreviews();
}

// ── Step indicator scroll highlight ─────────────────────
const steps = ['step1','step2','step3','serviceFields','step4'].map(id => document.getElementById(id));
const indicators = [1,2,3,4].map(i => document.getElementById('stepInd' + i));

window.addEventListener('scroll', () => {
    let activeIdx = 0;
    // Map visible steps to indicator indices
    [document.getElementById('step1'), document.getElementById('step2'),
     document.getElementById('step3'), document.getElementById('step4')].forEach((el, i) => {
        if (el && el.getBoundingClientRect().top < window.innerHeight / 2) activeIdx = i;
    });
    indicators.forEach((ind, i) => {
        ind.classList.toggle('active', i === activeIdx);
        ind.classList.toggle('done', i < activeIdx);
    });
});

// ── Initialise on old() re-render ────────────────────────
(function () {
    const initCatId = catSelect.value;
    if (initCatId) toggleServiceMode(initCatId);
})();
</script>
@endpush
@endsection
