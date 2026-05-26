@php $b = $business ?? null; @endphp

{{-- Basic Info --}}
<div class="sa-card sa-card-body mb-3">
    <h3 class="sa-form-section-title"><i class="bi bi-shop"></i> Basic Information</h3>

    <div class="sa-form-group mb-3">
        <label class="sa-label">Business Name <span class="text-danger">*</span></label>
        <input type="text" name="name" class="sa-input @error('name') is-invalid @enderror" value="{{ old('name', $b?->name) }}" required maxlength="120" placeholder="e.g. Mama's Kitchen">
        @error('name') <div class="sa-form-error">{{ $message }}</div> @enderror
    </div>

    <div class="row g-3">
        <div class="col-sm-6">
            <div class="sa-form-group">
                <label class="sa-label">Category <span class="text-danger">*</span></label>
                <select name="business_category_id" class="sa-input @error('business_category_id') is-invalid @enderror" required>
                    <option value="">Select category</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}"
                                data-service="{{ $cat->is_service ? '1' : '0' }}"
                                {{ old('business_category_id', $b?->business_category_id) == $cat->id ? 'selected' : '' }}>
                            {{ $cat->name }}{{ $cat->is_service ? ' (Services)' : '' }}
                        </option>
                    @endforeach
                </select>
                @error('business_category_id') <div class="sa-form-error">{{ $message }}</div> @enderror
            </div>
        </div>
        <div class="col-sm-6">
            <div class="sa-form-group">
                <label class="sa-label">City</label>
                <select name="city_id" class="sa-input">
                    <option value="">Select city</option>
                    @foreach($cities as $city)
                        <option value="{{ $city->id }}" {{ old('city_id', $b?->city_id) == $city->id ? 'selected' : '' }}>
                            {{ $city->name }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>
    </div>
</div>

{{-- Description --}}
<div class="sa-card sa-card-body mb-3">
    <h3 class="sa-form-section-title"><i class="bi bi-text-paragraph"></i> Description</h3>

    <div class="sa-form-group mb-3">
        <label class="sa-label">Short Tagline <small class="text-secondary">(max 200 chars)</small></label>
        <input type="text" name="short_description" class="sa-input" value="{{ old('short_description', $b?->short_description) }}" maxlength="200" placeholder="One sentence about your business">
    </div>

    <div class="sa-form-group">
        <label class="sa-label">Full Description <span class="text-danger">*</span></label>
        <textarea name="description" class="sa-input @error('description') is-invalid @enderror" rows="5" required maxlength="3000" placeholder="Tell people about your products, services, and what makes your business special...">{{ old('description', $b?->description) }}</textarea>
        @error('description') <div class="sa-form-error">{{ $message }}</div> @enderror
    </div>
</div>

{{-- Images --}}
<div class="sa-card sa-card-body mb-3">
    <h3 class="sa-form-section-title"><i class="bi bi-image"></i> Images</h3>

    <div class="row g-3">
        <div class="col-sm-6">
            <div class="sa-form-group">
                <label class="sa-label">Logo</label>
                @if($b?->logo_url)
                    <div class="mb-2"><img src="{{ $b->logo_url }}" alt="" style="height:48px;border-radius:8px;"></div>
                @endif
                <input type="file" name="logo" class="sa-input" accept="image/*">
                <small class="text-secondary">Square image, max 2MB</small>
            </div>
        </div>
        <div class="col-sm-6">
            <div class="sa-form-group">
                <label class="sa-label">Cover Image</label>
                @if($b?->cover_url)
                    <div class="mb-2"><img src="{{ $b->cover_url }}" alt="" style="height:48px;border-radius:8px;"></div>
                @endif
                <input type="file" name="cover_image" class="sa-input" accept="image/*">
                <small class="text-secondary">Landscape, recommended 1200×400, max 4MB</small>
            </div>
        </div>
    </div>
</div>

{{-- Contact --}}
<div class="sa-card sa-card-body mb-3">
    <h3 class="sa-form-section-title"><i class="bi bi-telephone"></i> Contact & Location</h3>

    <div class="row g-3 mb-3">
        <div class="col-sm-6">
            <div class="sa-form-group">
                <label class="sa-label">Phone Number</label>
                <input type="text" name="phone" class="sa-input" value="{{ old('phone', $b?->phone) }}" placeholder="e.g. 081 234 5678">
            </div>
        </div>
        <div class="col-sm-6">
            <div class="sa-form-group">
                <label class="sa-label">WhatsApp</label>
                <input type="text" name="whatsapp" class="sa-input" value="{{ old('whatsapp', $b?->whatsapp) }}" placeholder="e.g. 081 234 5678">
            </div>
        </div>
    </div>

    <div class="row g-3 mb-3">
        <div class="col-sm-6">
            <div class="sa-form-group">
                <label class="sa-label">Email</label>
                <input type="email" name="email" class="sa-input" value="{{ old('email', $b?->email) }}" placeholder="business@example.com">
            </div>
        </div>
        <div class="col-sm-6">
            <div class="sa-form-group">
                <label class="sa-label">Website</label>
                <input type="url" name="website" class="sa-input" value="{{ old('website', $b?->website) }}" placeholder="https://...">
            </div>
        </div>
    </div>

    <div class="sa-form-group mb-3">
        <label class="sa-label">Address</label>
        <input type="text" name="address" class="sa-input" value="{{ old('address', $b?->address) }}" placeholder="Street, Area, City" maxlength="255">
    </div>

    <div class="sa-form-group">
        <label class="sa-label">Operating Hours</label>
        <input type="text" name="operating_hours" class="sa-input" value="{{ old('operating_hours', $b?->operating_hours) }}" placeholder="e.g. Mon–Fri: 8am–5pm, Sat: 9am–2pm" maxlength="200">
    </div>
</div>

{{-- Social --}}
<div class="sa-card sa-card-body mb-3">
    <h3 class="sa-form-section-title"><i class="bi bi-share"></i> Social Media <small class="text-secondary">(optional)</small></h3>

    <div class="sa-form-group mb-3">
        <label class="sa-label"><i class="bi bi-facebook"></i> Facebook</label>
        <input type="url" name="facebook" class="sa-input" value="{{ old('facebook', $b?->facebook) }}" placeholder="https://facebook.com/...">
    </div>
    <div class="sa-form-group mb-3">
        <label class="sa-label"><i class="bi bi-instagram"></i> Instagram</label>
        <input type="url" name="instagram" class="sa-input" value="{{ old('instagram', $b?->instagram) }}" placeholder="https://instagram.com/...">
    </div>
    <div class="sa-form-group">
        <label class="sa-label"><i class="bi bi-tiktok"></i> TikTok</label>
        <input type="url" name="tiktok" class="sa-input" value="{{ old('tiktok', $b?->tiktok) }}" placeholder="https://tiktok.com/@...">
    </div>
</div>

{{-- Service-Specific Fields (shown dynamically for service categories) --}}
@php $sm = $b?->service_meta ?? []; @endphp
<div class="sa-card sa-card-body mb-3" id="serviceMetaCard" style="display:none;">
    <h3 class="sa-form-section-title" style="color:var(--sa-red);">
        <i class="bi bi-tools"></i> Service Details
        <span class="sa-badge sa-badge-red ms-2" style="font-size:0.6rem;vertical-align:middle;">Services</span>
    </h3>

    <div class="row g-3 mb-3">
        <div class="col-sm-6">
            <div class="sa-form-group">
                <label class="sa-label">Service Type / Specialisation</label>
                <input type="text" name="service_meta[service_type]" class="sa-input"
                       value="{{ old('service_meta.service_type', $sm['service_type'] ?? '') }}"
                       placeholder="e.g. Hair braiding, IT support, Legal advice">
            </div>
        </div>
        <div class="col-sm-6">
            <div class="sa-form-group">
                <label class="sa-label">Delivery Mode</label>
                <select name="service_meta[delivery_mode]" class="sa-input">
                    @php $dm = old('service_meta.delivery_mode', $sm['delivery_mode'] ?? ''); @endphp
                    <option value="">Select…</option>
                    <option value="in_person" {{ $dm === 'in_person' ? 'selected' : '' }}>In-person only</option>
                    <option value="online"    {{ $dm === 'online'    ? 'selected' : '' }}>Online / Remote</option>
                    <option value="both"      {{ $dm === 'both'      ? 'selected' : '' }}>Both in-person & online</option>
                </select>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-3">
        <div class="col-sm-6">
            <div class="sa-form-group">
                <label class="sa-label">Starting Price <small class="text-secondary">(ZAR, optional)</small></label>
                <input type="number" name="service_meta[price_from]" class="sa-input" min="0" step="0.01"
                       value="{{ old('service_meta.price_from', $sm['price_from'] ?? '') }}"
                       placeholder="e.g. 150">
            </div>
        </div>
        <div class="col-sm-6">
            <div class="sa-form-group">
                <label class="sa-label">Up To Price <small class="text-secondary">(ZAR, optional)</small></label>
                <input type="number" name="service_meta[price_to]" class="sa-input" min="0" step="0.01"
                       value="{{ old('service_meta.price_to', $sm['price_to'] ?? '') }}"
                       placeholder="e.g. 800">
            </div>
        </div>
    </div>

    <div class="sa-form-group mb-3">
        <label class="sa-label">Availability / Schedule</label>
        <input type="text" name="service_meta[availability]" class="sa-input"
               value="{{ old('service_meta.availability', $sm['availability'] ?? '') }}"
               placeholder="e.g. Weekdays 8am–6pm, weekends by appointment"
               maxlength="255">
    </div>

    <div class="sa-form-group mb-3">
        <label class="sa-label">Qualifications / Certifications</label>
        <input type="text" name="service_meta[qualifications]" class="sa-input"
               value="{{ old('service_meta.qualifications', $sm['qualifications'] ?? '') }}"
               placeholder="e.g. NQF Level 4, 10 years experience"
               maxlength="255">
    </div>

    <div class="sa-form-group">
        <label class="sa-label">Portfolio / Sample Work URL</label>
        <input type="url" name="service_meta[portfolio_url]" class="sa-input"
               value="{{ old('service_meta.portfolio_url', $sm['portfolio_url'] ?? '') }}"
               placeholder="https://...">
    </div>
</div>

<script>
(function () {
    var catSelect = document.querySelector('[name="business_category_id"]');
    var card      = document.getElementById('serviceMetaCard');
    if (!catSelect || !card) return;

    function toggle() {
        var opt = catSelect.options[catSelect.selectedIndex];
        card.style.display = (opt && opt.dataset.service === '1') ? '' : 'none';
    }

    catSelect.addEventListener('change', toggle);
    toggle(); // run on load for edit form
})();
</script>
