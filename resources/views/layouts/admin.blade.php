<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin') — SouthApp</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link href="/css/app.css?v={{ filemtime(public_path('css/app.css')) }}" rel="stylesheet">
    @if(\App\Models\ThemeSetting::isCustomized())
    <style>{!! \App\Models\ThemeSetting::cssVarsInline() !!}</style>
    @endif
    @stack('styles')
</head>
<body class="no-bottom-pad">

    {{-- Mobile Header --}}
    <div class="sa-admin-mobile-header sa-mobile-only">
        <button type="button" class="sa-admin-hamburger" onclick="document.getElementById('adminSidebar').classList.add('open'); document.getElementById('adminOverlay').classList.add('show');" aria-label="Open menu">
            <i class="bi bi-list"></i>
        </button>
        <a href="{{ route('admin.dashboard') }}" class="sa-logo">South<span>App</span></a>
        <span class="sa-badge sa-badge-red">Admin</span>
    </div>

    {{-- Mobile overlay --}}
    <div id="adminOverlay" class="sa-admin-overlay" onclick="document.getElementById('adminSidebar').classList.remove('open'); this.classList.remove('show');"></div>

    {{-- Sidebar --}}
    <aside id="adminSidebar" class="sa-admin-sidebar">
        <div class="px-4 mb-4 d-flex align-items-start justify-content-between">
            <div>
                <a href="{{ route('admin.dashboard') }}" class="sa-logo" style="font-size:1.5rem;">South<span>App</span></a>
                <div class="sa-badge sa-badge-red mt-1">Admin Panel</div>
            </div>
            <button type="button" class="sa-admin-sidebar-close sa-mobile-only" onclick="document.getElementById('adminSidebar').classList.remove('open'); document.getElementById('adminOverlay').classList.remove('show');" aria-label="Close menu">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>
        <nav>
            <a href="{{ route('admin.dashboard') }}" class="sa-admin-nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="bi bi-grid-1x2"></i> Dashboard
            </a>
            <a href="{{ route('admin.page-editor.index') }}" class="sa-admin-nav-item {{ request()->routeIs('admin.page-editor.*') ? 'active' : '' }}">
                <i class="bi bi-easel"></i> Page Editor
            </a>
            <a href="{{ route('admin.hero-slides.index') }}" class="sa-admin-nav-item {{ request()->routeIs('admin.hero-slides.*') ? 'active' : '' }}">
                <i class="bi bi-collection-play"></i> Hero Slides
            </a>
            <a href="{{ route('admin.pages.index') }}" class="sa-admin-nav-item {{ request()->routeIs('admin.pages.*') ? 'active' : '' }}">
                <i class="bi bi-file-earmark-text"></i> Static Pages
            </a>
            <a href="{{ route('admin.listings.index') }}" class="sa-admin-nav-item {{ request()->routeIs('admin.listings.*') ? 'active' : '' }}">
                <i class="bi bi-box-seam"></i> Listings
            </a>
            <a href="{{ route('admin.users.index') }}" class="sa-admin-nav-item {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                <i class="bi bi-people"></i> Users
            </a>
            <a href="{{ route('admin.categories.index') }}" class="sa-admin-nav-item {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
                <i class="bi bi-tag"></i> Categories
            </a>
            <a href="{{ route('admin.cities.index') }}" class="sa-admin-nav-item {{ request()->routeIs('admin.cities.*') ? 'active' : '' }}">
                <i class="bi bi-geo-alt"></i> Cities
            </a>
            <a href="{{ route('admin.announcements.index') }}" class="sa-admin-nav-item {{ request()->routeIs('admin.announcements.*') ? 'active' : '' }}">
                <i class="bi bi-megaphone"></i> Announcements
            </a>
            <a href="{{ route('admin.businesses.index') }}" class="sa-admin-nav-item {{ request()->routeIs('admin.businesses.*') ? 'active' : '' }}">
                <i class="bi bi-shop"></i> Businesses
            </a>
            <a href="{{ route('admin.groups.index') }}" class="sa-admin-nav-item {{ request()->routeIs('admin.groups.*') ? 'active' : '' }}">
                <i class="bi bi-people"></i> Groups
            </a>
            <a href="{{ route('admin.badges.index') }}" class="sa-admin-nav-item {{ request()->routeIs('admin.badges.index') || request()->routeIs('admin.badges.create') || request()->routeIs('admin.badges.edit') || request()->routeIs('admin.badges.users') ? 'active' : '' }}">
                <i class="bi bi-award"></i> Badges
            </a>
            <a href="{{ route('admin.badges.requests') }}" class="sa-admin-nav-item {{ request()->routeIs('admin.badges.requests') || request()->routeIs('admin.badges.approve-request') || request()->routeIs('admin.badges.reject-request') ? 'active' : '' }}">
                <i class="bi bi-hourglass-split"></i> Badge Requests
                @php $pendingBadgeCount = \DB::table('user_badges')->where('status', 'pending')->count(); @endphp
                @if($pendingBadgeCount > 0)
                    <span class="sa-badge sa-badge-red" style="font-size:0.5625rem;margin-left:auto;">{{ $pendingBadgeCount }}</span>
                @endif
            </a>
            <a href="{{ route('admin.reports.index') }}" class="sa-admin-nav-item {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}">
                <i class="bi bi-flag"></i> Reports
            </a>
            <a href="{{ route('admin.banners.index') }}" class="sa-admin-nav-item {{ request()->routeIs('admin.banners.*') ? 'active' : '' }}">
                <i class="bi bi-image"></i> Banners
            </a>
            <a href="{{ route('admin.ads.index') }}" class="sa-admin-nav-item {{ request()->routeIs('admin.ads.*') && !request()->routeIs('admin.advertisers.*') && !request()->routeIs('admin.community-ads.*') && !request()->routeIs('admin.ad-slots.*') ? 'active' : '' }}">
                <i class="bi bi-megaphone"></i> Ads / AdSense
            </a>
            <a href="{{ route('admin.community-ads.index') }}" class="sa-admin-nav-item {{ request()->routeIs('admin.community-ads.*') || request()->routeIs('admin.advertisers.*') || request()->routeIs('admin.ad-slots.*') ? 'active' : '' }}">
                <i class="bi bi-badge-ad"></i> Community Ads
            </a>
            <a href="{{ route('admin.smtp.index') }}" class="sa-admin-nav-item {{ request()->routeIs('admin.smtp.*') ? 'active' : '' }}">
                <i class="bi bi-envelope-paper"></i> SMTP / Mail
            </a>
            <a href="{{ route('admin.otp.index') }}" class="sa-admin-nav-item {{ request()->routeIs('admin.otp.*') ? 'active' : '' }}">
                <i class="bi bi-shield-lock"></i> OTP / Verification
            </a>
            <a href="{{ route('admin.theme.index') }}" class="sa-admin-nav-item {{ request()->routeIs('admin.theme.*') ? 'active' : '' }}">
                <i class="bi bi-palette"></i> Theme & Colours
            </a>
            <a href="{{ route('admin.signup-settings.index') }}" class="sa-admin-nav-item {{ request()->routeIs('admin.signup-settings.*') || request()->routeIs('admin.onboarding-questions.*') ? 'active' : '' }}">
                <i class="bi bi-person-check"></i> Signup & Onboarding
            </a>
            <a href="{{ route('admin.logo.index') }}" class="sa-admin-nav-item {{ request()->routeIs('admin.logo.*') ? 'active' : '' }}">
                <i class="bi bi-image-fill"></i> Logo Management
            </a>
            <a href="{{ route('admin.pwa.index') }}" class="sa-admin-nav-item {{ request()->routeIs('admin.pwa.*') || request()->routeIs('admin.splash.*') ? 'active' : '' }}">
                <i class="bi bi-phone"></i> PWA Manager
                @php $activeSplash = \App\Models\SplashConfig::active(); @endphp
                @if($activeSplash)
                <span style="display:inline-block;width:6px;height:6px;background:var(--sa-success);border-radius:50%;margin-left:4px;flex-shrink:0;"></span>
                @endif
            </a>
            <a href="{{ route('admin.donations.index') }}" class="sa-admin-nav-item {{ request()->routeIs('admin.donations.*') ? 'active' : '' }}">
                <i class="bi bi-heart"></i> Donations
            </a>
            <a href="{{ route('admin.push.index') }}" class="sa-admin-nav-item {{ request()->routeIs('admin.push.*') ? 'active' : '' }}">
                <i class="bi bi-bell"></i> Push Notifications
            </a>
            <a href="{{ route('admin.maintenance.index') }}" class="sa-admin-nav-item {{ request()->routeIs('admin.maintenance.*') ? 'active' : '' }}"
               style="{{ \App\Models\MaintenanceSetting::current()->is_enabled ? 'color:var(--sa-danger);font-weight:700;' : '' }}">
                <i class="bi bi-tools"></i> Maintenance Mode
                @if(\App\Models\MaintenanceSetting::current()->is_enabled)
                    <span style="display:inline-flex;align-items:center;gap:3px;background:var(--sa-danger);color:#fff;border-radius:100px;padding:0.1rem 0.5rem;font-size:0.5625rem;font-weight:700;margin-left:auto;letter-spacing:0.06em;">
                        <span style="width:5px;height:5px;border-radius:50%;background:#fff;animation:pulse 1.2s ease infinite;"></span> ON
                    </span>
                @endif
            </a>
            <a href="{{ route('admin.data.index') }}" class="sa-admin-nav-item {{ request()->routeIs('admin.data.*') ? 'active' : '' }}">
                <i class="bi bi-arrow-left-right"></i> Data Import/Export
            </a>
            <div class="sa-divider mx-4"></div>
            <button type="button" class="sa-admin-nav-item w-100 border-0 bg-transparent text-start" id="adminExportDbBtn" title="Export database to southapp_export.sql">
                <i class="bi bi-download"></i> Export DB
                <span id="adminExportDbSpinner" style="display:none;margin-left:auto;"><i class="bi bi-hourglass-split"></i></span>
            </button>
            <button type="button" class="sa-admin-nav-item w-100 border-0 bg-transparent text-start" id="adminImportDbBtn" title="Import a SQL file into the database">
                <i class="bi bi-upload"></i> Import DB
            </button>
            <a href="{{ route('home') }}" class="sa-admin-nav-item">
                <i class="bi bi-arrow-left"></i> Back to App
            </a>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="sa-admin-nav-item w-100 border-0 bg-transparent text-start">
                    <i class="bi bi-box-arrow-left"></i> Logout
                </button>
            </form>
        </nav>
    </aside>

    <div class="sa-admin-content">
        @if(session('success'))
            <div class="sa-alert sa-alert-success mb-3">
                <i class="bi bi-check-circle-fill"></i> {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="sa-alert sa-alert-danger mb-3">
                <i class="bi bi-exclamation-circle-fill"></i> {{ session('error') }}
            </div>
        @endif

        @yield('content')
    </div>

{{-- Import DB Modal --}}
<div id="importDbModal" style="display:none;position:fixed;inset:0;z-index:9998;background:rgba(0,0,0,0.55);backdrop-filter:blur(3px);align-items:center;justify-content:center;padding:1rem;">
    <div style="background:var(--sa-card);border-radius:16px;width:100%;max-width:520px;box-shadow:0 24px 80px rgba(0,0,0,0.28);overflow:hidden;">
        <div style="padding:1.25rem 1.5rem;border-bottom:1px solid var(--sa-border-light);display:flex;align-items:center;gap:0.75rem;">
            <div style="width:38px;height:38px;border-radius:10px;background:linear-gradient(135deg,#dc2626,#b91c1c);display:flex;align-items:center;justify-content:center;color:#fff;font-size:1.1rem;flex-shrink:0;">
                <i class="bi bi-upload"></i>
            </div>
            <div style="flex:1;">
                <div style="font-size:1rem;font-weight:700;color:var(--sa-text);">Import Database</div>
                <div style="font-size:0.75rem;color:var(--sa-text-muted);">Replace the current database with a SQL dump file</div>
            </div>
            <button type="button" id="importDbModalClose" style="background:none;border:none;font-size:1.25rem;color:var(--sa-text-muted);cursor:pointer;padding:0.25rem;line-height:1;">&#x2715;</button>
        </div>
        <div style="padding:1.5rem;">
            <div style="background:rgba(220,38,38,0.07);border:1px solid rgba(220,38,38,0.25);border-radius:10px;padding:0.875rem 1rem;margin-bottom:1.25rem;display:flex;gap:0.625rem;">
                <i class="bi bi-exclamation-triangle-fill" style="color:#dc2626;flex-shrink:0;margin-top:0.1rem;"></i>
                <div style="font-size:0.8125rem;color:var(--sa-text);">
                    <strong>Destructive action.</strong> Importing will execute the SQL file directly against the <strong>{{ config('database.connections.mysql.database') }}</strong> database. All existing data will be replaced. This cannot be undone.
                </div>
            </div>

            <div id="importDbDropZone" style="border:2px dashed var(--sa-border);border-radius:12px;background:var(--sa-bg);padding:2rem 1rem;text-align:center;cursor:pointer;transition:border-color 0.2s,background 0.2s;position:relative;margin-bottom:1rem;">
                <input type="file" id="importDbFile" accept=".sql,.gz" style="position:absolute;inset:0;opacity:0;cursor:pointer;width:100%;height:100%;">
                <i class="bi bi-file-earmark-code" style="font-size:2rem;color:var(--sa-text-muted);display:block;margin-bottom:0.5rem;"></i>
                <div style="font-size:0.875rem;font-weight:600;color:var(--sa-text);">Drop SQL file here or <span style="color:var(--sa-red);">browse</span></div>
                <div style="font-size:0.75rem;color:var(--sa-text-muted);margin-top:0.25rem;">Accepts .sql files up to 256 MB</div>
                <div id="importDbFileName" style="display:none;margin-top:0.75rem;font-size:0.8125rem;font-weight:600;color:var(--sa-text);background:var(--sa-card);border:1px solid var(--sa-border-light);border-radius:8px;padding:0.4rem 0.75rem;display:inline-flex;align-items:center;gap:0.375rem;"><i class="bi bi-file-earmark-check"></i> <span id="importDbFileNameText"></span></div>
            </div>

            <div id="importDbProgress" style="display:none;margin-bottom:1rem;">
                <div style="font-size:0.8125rem;color:var(--sa-text-muted);margin-bottom:0.5rem;" id="importDbProgressLabel"><i class="bi bi-hourglass-split"></i> Uploading and executing SQL…</div>
                <div style="height:4px;background:var(--sa-border-light);border-radius:4px;overflow:hidden;">
                    <div id="importDbProgressBar" style="height:100%;background:linear-gradient(90deg,var(--sa-red),#dc2626);border-radius:4px;width:0%;transition:width 0.3s;"></div>
                </div>
            </div>

            <div id="importDbResult" style="display:none;font-size:0.8125rem;border-radius:8px;padding:0.625rem 0.875rem;margin-bottom:1rem;"></div>

            <div style="display:flex;gap:0.625rem;justify-content:flex-end;">
                <button type="button" id="importDbCancelBtn" class="sa-btn sa-btn-ghost">Cancel</button>
                <button type="button" id="importDbConfirmBtn" class="sa-btn sa-btn-red" disabled>
                    <i class="bi bi-upload"></i> Import Now
                </button>
            </div>
        </div>
    </div>
</div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    (function(){

    /* ── Export DB ──────────────────────────────────────────────────── */
        const btn = document.getElementById('adminExportDbBtn');
        if (!btn) return;
        const spinner = document.getElementById('adminExportDbSpinner');
        btn.addEventListener('click', function(){
            if (btn.disabled) return;
            btn.disabled = true;
            if (spinner) spinner.style.display = '';
            fetch('{{ route("admin.export-db") }}', {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' },
            })
            .then(function(r){ return r.json(); })
            .then(function(d){
                btn.disabled = false;
                if (spinner) spinner.style.display = 'none';
                if (d.success) {
                    alert('✅ Export complete\n' + d.tables + ' tables · ' + d.lines.toLocaleString() + ' lines\nSaved to: ' + d.file);
                } else {
                    alert('❌ Export failed:\n' + (d.error || 'Unknown error'));
                }
            })
            .catch(function(){
                btn.disabled = false;
                if (spinner) spinner.style.display = 'none';
                alert('❌ Network error — export failed.');
            });
        });
    })();

    /* ── Import DB ──────────────────────────────────────────────────── */
    (function(){
        const modal      = document.getElementById('importDbModal');
        const openBtn    = document.getElementById('adminImportDbBtn');
        const closeBtn   = document.getElementById('importDbModalClose');
        const cancelBtn  = document.getElementById('importDbCancelBtn');
        const confirmBtn = document.getElementById('importDbConfirmBtn');
        const fileInput  = document.getElementById('importDbFile');
        const dropZone   = document.getElementById('importDbDropZone');
        const fileNameEl = document.getElementById('importDbFileName');
        const fileNameTx = document.getElementById('importDbFileNameText');
        const progress   = document.getElementById('importDbProgress');
        const progressBr = document.getElementById('importDbProgressBar');
        const progressLb = document.getElementById('importDbProgressLabel');
        const resultEl   = document.getElementById('importDbResult');
        if (!modal || !openBtn) return;

        function openModal()  { modal.style.display = 'flex'; resetModal(); }
        function closeModal() { modal.style.display = 'none'; }
        function resetModal() {
            fileInput.value = '';
            fileNameEl.style.display = 'none';
            confirmBtn.disabled = true;
            progress.style.display = 'none';
            progressBr.style.width = '0%';
            resultEl.style.display = 'none';
            confirmBtn.disabled = true;
        }
        function showResult(msg, ok) {
            resultEl.style.display = '';
            resultEl.style.background = ok ? 'rgba(22,163,74,0.08)' : 'rgba(220,38,38,0.08)';
            resultEl.style.border = '1px solid ' + (ok ? 'rgba(22,163,74,0.25)' : 'rgba(220,38,38,0.25)');
            resultEl.style.color = 'var(--sa-text)';
            resultEl.innerHTML = '<i class="bi bi-' + (ok ? 'check-circle-fill" style="color:#16a34a' : 'x-circle-fill" style="color:#dc2626') + ';"></i> ' + msg;
        }

        openBtn.addEventListener('click', openModal);
        closeBtn.addEventListener('click', closeModal);
        cancelBtn.addEventListener('click', closeModal);
        modal.addEventListener('click', function(e){ if (e.target === modal) closeModal(); });

        function handleFile(file) {
            if (!file) return;
            if (!file.name.match(/\.(sql|gz)$/i)) {
                showResult('Invalid file type. Please select a .sql file.', false);
                return;
            }
            if (file.size > 256 * 1024 * 1024) {
                showResult('File too large (max 256 MB).', false);
                return;
            }
            fileNameEl.style.display = 'inline-flex';
            fileNameTx.textContent = file.name + ' (' + (file.size / 1024 / 1024).toFixed(2) + ' MB)';
            confirmBtn.disabled = false;
            resultEl.style.display = 'none';
        }

        fileInput.addEventListener('change', function(){ handleFile(this.files[0]); });
        dropZone.addEventListener('dragover',  function(e){ e.preventDefault(); dropZone.style.borderColor='var(--sa-red)'; dropZone.style.background='rgba(166,44,44,0.04)'; });
        dropZone.addEventListener('dragleave', function(){ dropZone.style.borderColor=''; dropZone.style.background=''; });
        dropZone.addEventListener('drop', function(e){
            e.preventDefault(); dropZone.style.borderColor=''; dropZone.style.background='';
            const file = e.dataTransfer.files[0];
            handleFile(file);
            if (file) { const dt = new DataTransfer(); dt.items.add(file); fileInput.files = dt.files; }
        });

        confirmBtn.addEventListener('click', function(){
            const file = fileInput.files[0];
            if (!file) return;
            if (!confirm('⚠️ This will REPLACE all data in the database with the contents of:\n\n' + file.name + '\n\nThis action cannot be undone. Are you absolutely sure?')) return;

            confirmBtn.disabled = true;
            cancelBtn.disabled  = true;
            progress.style.display = '';
            progressBr.style.width = '30%';
            resultEl.style.display = 'none';

            const fd = new FormData();
            fd.append('sql_file', file);
            fd.append('_token', '{{ csrf_token() }}');

            const xhr = new XMLHttpRequest();
            xhr.open('POST', '{{ route("admin.import-db") }}');
            xhr.setRequestHeader('X-CSRF-TOKEN', '{{ csrf_token() }}');
            xhr.setRequestHeader('Accept', 'application/json');

            xhr.upload.addEventListener('progress', function(e){
                if (e.lengthComputable) {
                    const pct = Math.round((e.loaded / e.total) * 60);
                    progressBr.style.width = pct + '%';
                    progressLb.innerHTML = '<i class="bi bi-cloud-upload"></i> Uploading… ' + pct + '%';
                }
            });

            xhr.addEventListener('load', function(){
                progressBr.style.width = '100%';
                cancelBtn.disabled = false;
                progress.style.display = 'none';
                let d;
                try { d = JSON.parse(xhr.responseText); } catch(e) { d = { success: false, error: 'Invalid server response.' }; }
                if (d.success) {
                    showResult('Import complete — ' + (d.tables || '?') + ' tables restored from <strong>' + file.name + '</strong>.', true);
                    confirmBtn.disabled = true;
                } else {
                    showResult('Import failed: ' + (d.error || 'Unknown error'), false);
                    confirmBtn.disabled = false;
                }
            });

            xhr.addEventListener('error', function(){
                cancelBtn.disabled = false;
                progress.style.display = 'none';
                showResult('Network error — import failed.', false);
                confirmBtn.disabled = false;
            });

            progressLb.innerHTML = '<i class="bi bi-cloud-upload"></i> Uploading…';
            xhr.send(fd);
        });
    })();
    </script>
    @stack('scripts')
</body>
</html>
