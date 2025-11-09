<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Panel') - Children's Cafe</title>
    <script>
        // Apply stored admin dark mode before styles render to avoid white flash.
        (function(){
            try {
                var KEY = 'adminDarkMode';
                var val = localStorage.getItem(KEY);
                // prevent CSS transitions during initial theme application
                document.documentElement.classList.add('theme-init');
                if (val === '1') {
                    document.documentElement.classList.add('dark');
                }
                // remove theme-init after DOM ready to re-enable transitions
                document.addEventListener('DOMContentLoaded', function(){
                    requestAnimationFrame(function(){ document.documentElement.classList.remove('theme-init'); });
                });
            } catch (e) { /* ignore */ }
        })();
    </script>

    <!-- Temporary debug helper: find elements with near-white computed backgrounds and force dark panel -->
    <style>
        /* visible outline to spot fixed elements; remove after QA */
        .__debug-white-fix { outline: 2px dashed rgba(255,120,80,0.9); }
    </style>
    <script>
        (function(){
            try {
                // only run when in dark mode
                if (!document.documentElement.classList.contains('dark')) return;

                var panel = getComputedStyle(document.documentElement).getPropertyValue('--panel') || '#0f1112';
                var text = getComputedStyle(document.documentElement).getPropertyValue('--text') || '#f2efe9';

                function rgbToLuminance(r,g,b) {
                    return (0.2126*r + 0.7152*g + 0.0722*b)/255;
                }

                function parseRGB(str) {
                    var m = str.match(/rgba?\((\d+),\s*(\d+),\s*(\d+)/i);
                    if (!m) return null;
                    return [parseInt(m[1]), parseInt(m[2]), parseInt(m[3])];
                }

                var all = Array.from(document.querySelectorAll('.card *'));
                var fixed = 0;
                all.forEach(function(el){
                    if (el.tagName === 'IMG' || el.tagName === 'SVG' || el.tagName === 'CANVAS') return;
                    var cs = window.getComputedStyle(el);
                    var bg = cs.backgroundColor || cs.getPropertyValue('background-color');
                    if (!bg) return;
                    if (bg.indexOf('rgba') === 0 && bg.indexOf('0)') !== -1) return;
                    var rgb = parseRGB(bg);
                    if (!rgb) return;
                    var lum = rgbToLuminance(rgb[0], rgb[1], rgb[2]);
                    if (lum > 0.85) {
                        el.style.setProperty('background', panel, 'important');
                        el.style.setProperty('background-color', panel, 'important');
                        el.style.setProperty('color', text, 'important');
                        el.classList.add('__debug-white-fix');
                        fixed++;
                    }
                });
                if (fixed) console.info('[debug-white-fix] forced dark background on', fixed, 'elements inside .card');
            } catch (e) { console.error('debug-white-fix error', e); }
        })();
    </script>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- FullCalendar CSS -->
    <link href='https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.css' rel='stylesheet'>
    
    <!-- DatePicker CSS -->
    <link href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <!-- Google Font: Itim (match frontend) -->
    <link href="https://fonts.googleapis.com/css2?family=Itim&display=swap" rel="stylesheet">
    <!-- Custom CSS -->
    <link href="{{ asset('assets/admin/css/style.css') }}" rel="stylesheet">
    @stack('styles')
    <style>
        /* Use Itim across admin UI to match frontend theme */
        body, #page-content-wrapper, .navbar, .list-group-item, .sidebar-heading, .breadcrumb, .btn {
            font-family: 'Itim', cursive;
        }

        #wrapper {
            display: flex;
            min-height: 100vh;
        }

        #page-content-wrapper {
            flex: 1;
            overflow-x: hidden;
            padding-left: 250px;
        }

        .toggled #page-content-wrapper {
            padding-left: 0;
        }

        @media (max-width: 768px) {
            #page-content-wrapper {
                padding-left: 0;
            }
        }
        /* ===== Admin warm theme overrides to match frontend ===== */
        :root {
            --primary-brown: #6B4423;
            --primary-caramel: #A0673A;
            --primary-peach: #D4955A;
            --primary-cream: #F5E6D3;
            --radius-md: 12px;
            --shadow-sm: 0 4px 12px rgba(107,68,35,0.08);
            --shadow-md: 0 8px 24px rgba(107,68,35,0.12);
        }

        /* Dark theme variables and component overrides (refined) */
        :root.dark {
            /* base colors */
            --bg: #0b0c0d;                    /* overall page background */
            --panel: #0f1112;                 /* card / panel background */
            --muted: #98a0a6;                 /* secondary text */
            --text: #f2efe9;                  /* main text */

            /* warm accents (kept but toned for dark) */
            --primary-brown: #e6cdbd;
            --primary-caramel: #c78b56;
            --primary-peach: #b07a45;
            --accent-solid: rgba(199,139,86,0.95);

            /* surfaces & effects */
            --sidebar-bg: linear-gradient(180deg,#0d0f10,#0b0b0b);
            --sidebar-heading-bg: transparent;
            --sidebar-border: rgba(255,255,255,0.04);
            --card-border: rgba(255,255,255,0.03);
            --shadow-sm: 0 10px 30px rgba(0,0,0,0.65);
            --shadow-md: 0 16px 48px rgba(0,0,0,0.75);
        }

        /* Smooth transitions for mode switch */
        :root, :root * {
            transition: background-color .18s ease, color .18s ease, border-color .18s ease, box-shadow .18s ease;
        }

        /* While theme-init is present, disable transitions to avoid flashes */
        :root.theme-init, :root.theme-init * {
            transition: none !important;
        }

        /* Component-specific dark overrides to ensure readable contrast */
        :root.dark body { background: var(--bg); color: var(--text); }
        :root.dark #sidebar-wrapper { background: var(--sidebar-bg); border-right-color: var(--sidebar-border); }
        :root.dark .sidebar-heading { background: var(--sidebar-heading-bg); color: var(--text); border-bottom-color: var(--sidebar-border); }
    /* Sidebar text/icons in dark mode: white text, warm-accent icons */
    :root.dark .list-group-item { color: var(--text); }
    :root.dark .list-group-item i { color: var(--primary-caramel); transition: color .12s ease, opacity .12s ease; }
    :root.dark .list-group-item:hover:not(.active) { background: rgba(199,139,86,0.04); color: var(--text) !important; }
    :root.dark .list-group-item:hover:not(.active) i { color: var(--primary-peach); opacity: 1; }
    :root.dark .list-group-item.active { background: linear-gradient(90deg, rgba(199,139,86,0.12), rgba(230,205,189,0.06)); color: #fff !important; box-shadow: var(--shadow-sm); border-left: 4px solid var(--primary-caramel); }
    :root.dark .list-group-item.active i { color: #fff; }
        :root.dark .navbar { background: linear-gradient(90deg, rgba(14,14,15,0.9), rgba(18,18,19,0.9)); box-shadow: var(--shadow-sm); }
        :root.dark .card { background: var(--panel); border-color: var(--card-border); box-shadow: var(--shadow-sm); color: var(--text); }
        :root.dark .card-header, :root.dark .table thead th { color: var(--text); }
        :root.dark .table thead th { background: rgba(255,255,255,0.02); }
        :root.dark .table tbody td { border-bottom: 1px solid rgba(255,255,255,0.03); }
    /* Leave badges' colors as-is so status colors match normal mode */
        :root.dark .alert-success { background: linear-gradient(90deg,#153d33,#163c35); color: var(--text); border-color: rgba(42,157,143,0.06); }
        :root.dark .alert-danger { background: linear-gradient(90deg,#3a1212,#3a1212); color: var(--text); }
        :root.dark .btn-close { filter: none; }

        /* Slightly brighten actionable buttons in dark mode */
        :root.dark .btn-primary { box-shadow: var(--shadow-sm); }

        /* Switch / toggle styles in dark mode for better contrast */
        :root.dark .form-check-input {
            background: rgba(255,255,255,0.02);
            border: 1px solid rgba(255,255,255,0.06);
            width: 2.25rem;
            height: 1.25rem;
            transition: background .12s ease, border-color .12s ease, box-shadow .12s ease;
        }

        :root.dark .form-check-input:focus {
            box-shadow: 0 0 0 0.18rem rgba(199,139,86,0.12);
        }

        /* Default checked style (generic) */
        :root.dark .form-check-input:checked {
            background: linear-gradient(90deg, var(--primary-caramel), var(--primary-brown)) !important;
            border-color: var(--primary-caramel) !important;
        }

        /* Specific toggles: status = caramel, featured = peach */
        :root.dark .toggle-status.form-check-input:checked {
            background: linear-gradient(90deg, var(--primary-caramel), var(--primary-brown)) !important;
            border-color: var(--primary-caramel) !important;
        }

        :root.dark .toggle-featured.form-check-input:checked {
            background: linear-gradient(90deg, var(--primary-peach), var(--primary-caramel)) !important;
            border-color: var(--primary-peach) !important;
        }

        /* Ensure the thumb/indicator is visible against dark backgrounds */
        :root.dark .form-check-input::after {
            box-shadow: 0 1px 2px rgba(0,0,0,0.6);
        }

        /* Convert remaining white surfaces to dark in dark mode (expanded) */
        /* Force cards, card bodies and container surfaces to dark panel */
        :root.dark .card,
        :root.dark .card .card-body,
        :root.dark .card-header,
        :root.dark .card-footer,
        :root.dark .container-fluid,
        :root.dark .row,
        :root.dark .col,
        :root.dark .col-md-6,
        :root.dark .col-md-12 {
            background: var(--panel) !important;
            color: var(--text) !important;
            border-color: var(--card-border) !important;
        }

        /* Tables: rows, cells, thead/tfoot should use transparent/dark surfaces */
        :root.dark .table,
        :root.dark .table thead th,
        :root.dark .table tbody td,
        :root.dark .table tfoot th,
        :root.dark .table > tbody > tr,
        :root.dark .table > tbody > tr > td {
            background: transparent !important;
            color: var(--text) !important;
            border-color: rgba(255,255,255,0.03) !important;
        }

        /* Image thumbnails and placeholder images */
        :root.dark .img-thumbnail,
        :root.dark img {
            background: transparent !important;
            border-color: rgba(255,255,255,0.06) !important;
            color: var(--text) !important;
        }

        /* Make images and thumbnails visually darker so white-filled images don't show as bright blocks */
        :root.dark .img-thumbnail,
        :root.dark img.img-thumbnail,
        :root.dark .booking-image,
        :root.dark img {
            background: linear-gradient(180deg, rgba(15,17,18,0.6), rgba(15,17,18,0.6)) !important;
            padding: 4px !important;
            border-radius: 6px !important;
            box-shadow: 0 6px 18px rgba(0,0,0,0.6) !important;
            filter: brightness(0.6) contrast(0.95) !important;
            mix-blend-mode: normal !important;
        }

        /* If a placeholder/no-image file is used, invert slightly so it isn't a white block */
        :root.dark img[src*="no-image"],
        :root.dark img[src*="placeholder"],
        :root.dark img[src*="no-image.png"] {
            filter: brightness(0.6) contrast(0.9) !important;
            background: var(--panel) !important;
        }

        /* Forms, inputs and selects */
        :root.dark .form-control,
        :root.dark input,
        :root.dark textarea,
        :root.dark select,
        :root.dark .form-select {
            background: #121214 !important;
            color: var(--text) !important;
            border-color: rgba(255,255,255,0.06) !important;
        }

        /* Buttons should keep contrast but not be white */
        :root.dark .btn,
        :root.dark .btn-secondary,
        :root.dark .btn-primary,
        :root.dark .btn-info {
            color: var(--text) !important;
        }

        /* Explicitly neutralize background utility classes that force white */
        :root.dark .bg-white,
        :root.dark .bg-light,
        :root.dark [class*="bg-white"],
        :root.dark [class*="bg-light"] {
            background: transparent !important;
            color: var(--text) !important;
            border-color: var(--card-border) !important;
        }

        /* Catch inline styles using common white representations (#fff / #ffffff / rgb(255,255,255)) */
        :root.dark [style*="#fff"],
        :root.dark [style*="#ffffff"],
        :root.dark [style*="rgb(255, 255, 255)"],
        :root.dark [style*="rgb(255,255,255)"] {
            background: transparent !important;
            color: var(--text) !important;
        }

        /* Sidebar wrapper and heading overrides */
        :root.dark .sidebar-heading {
            background: transparent !important;
            color: var(--text) !important;
            border-bottom-color: var(--sidebar-border) !important;
        }

        :root.dark .border-end#sidebar-wrapper,
        :root.dark #sidebar-wrapper {
            background: var(--sidebar-bg) !important;
            border-right-color: var(--sidebar-border) !important;
            color: var(--muted) !important;
        }

        /* Dropdowns, modals, and other floating surfaces */
        :root.dark .dropdown-menu, :root.dark .modal-content, :root.dark .popover {
            background: var(--panel) !important;
            color: var(--text) !important;
            border-color: var(--card-border) !important;
            box-shadow: var(--shadow-sm) !important;
        }

        /* Inputs and form controls */
        :root.dark .form-control, :root.dark input, :root.dark textarea, :root.dark select {
            background: #121214 !important;
            color: var(--text) !important;
            border-color: rgba(255,255,255,0.06) !important;
        }


        /* Sidebar */
        #sidebar-wrapper { background: linear-gradient(180deg, var(--primary-cream), #fff); border-right: 1px solid rgba(160,103,58,0.12); }
        .sidebar-heading { color: var(--primary-brown); font-family: 'Itim', cursive; }
        .list-group-item { color: var(--primary-brown); }
        .list-group-item:hover:not(.active) { background: rgba(160,103,58,0.06); color: var(--primary-brown) !important; }
        .list-group-item.active { background: linear-gradient(90deg,var(--primary-caramel),var(--primary-brown)); color: #fff !important; box-shadow: var(--shadow-sm); }

        /* Navbar */
        .navbar { background: linear-gradient(90deg, rgba(245,230,211,0.9), rgba(255,248,240,0.9)); box-shadow: var(--shadow-sm); }
        .navbar .btn-primary { background: var(--primary-caramel); border-color: rgba(160,103,58,0.9); }

        /* Cards, tables, badges */
        .card { border-radius: var(--radius-md); box-shadow: var(--shadow-sm); border: 1px solid rgba(160,103,58,0.06); }
        .card-header { background: transparent; color: var(--primary-brown); font-family: 'Itim', cursive; }
        .table thead th { background: transparent; color: var(--primary-brown); }
        .badge { font-family: 'Itim', cursive; }
        .progress-bar { background: linear-gradient(90deg, var(--primary-caramel), var(--primary-brown)); }

        /* Buttons */
        .btn-primary { background: linear-gradient(90deg,var(--primary-caramel),var(--primary-brown)); border: none; box-shadow: var(--shadow-sm); }
        .btn-info { background: linear-gradient(90deg,#4db6ac,#2a9d8f); border: none; box-shadow: var(--shadow-sm); color: #fff; }

        /* Alerts */
        .alert-success { background: linear-gradient(90deg,#dff3ec,#e6fbf6); border-color: rgba(42,157,143,0.08); color: var(--primary-brown); }
        .alert-danger { background: linear-gradient(90deg,#fdecea,#fbe6e6); color: var(--primary-brown); }

        /* Small tweaks */
        .btn-close { filter: grayscale(1) brightness(0.6); }
        /* Themed hamburger (sidebar toggle) */
        #sidebarToggle {
            width: 44px;
            height: 44px;
            padding: 0.5rem;
            border-radius: 10px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            background: linear-gradient(90deg,var(--primary-caramel),var(--primary-brown));
            border: none;
            box-shadow: var(--shadow-sm);
            transition: transform .12s ease, box-shadow .12s ease, background .12s ease;
        }
        #sidebarToggle i { font-size: 1rem; }
        #sidebarToggle:hover { transform: translateY(-2px); box-shadow: var(--shadow-md); }
        /* Collapsed / hidden sidebar state: lighter, outlined style that fits the theme */
        #sidebarToggle.is-collapsed {
            background: transparent;
            color: var(--primary-brown);
            border: 1px solid rgba(160,103,58,0.12);
            box-shadow: none;
        }
    </style>
</head>
<body>
    <div class="d-flex" id="wrapper">
        <!-- Sidebar -->
        @include('admin.layouts.sidebar')

        <!-- Page Content -->
        <div id="page-content-wrapper">
            <!-- Top Navigation -->
            <nav class="navbar navbar-expand-lg navbar-light bg-light border-bottom">
                <div class="container-fluid">
                    <button class="btn btn-primary" id="sidebarToggle" aria-pressed="false">
                        <i class="fas fa-bars"></i>
                    </button>
                    <!-- Dark mode toggle (stable) -->
                    <button class="btn btn-outline-secondary ms-2" id="darkModeToggle" title="Toggle dark mode" aria-pressed="false">
                        <i class="fas fa-moon" id="darkModeIcon"></i>
                    </button>
                    

                    <ul class="navbar-nav ms-auto">
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" 
                               data-bs-toggle="dropdown" aria-expanded="false">
                                @if(Auth::guard('admin')->check())
                                    {{ Auth::guard('admin')->user()->name }}
                                @elseif(Auth::check() && Auth::user()->role === 'admin')
                                    {{ Auth::user()->name }}
                                @else
                                    Admin
                                @endif
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                                <li>
                                    @if(Auth::guard('admin')->check())
                                        <form action="{{ route('admin.logout') }}" method="POST">
                                            @csrf
                                            <button type="submit" class="dropdown-item">
                                                <i class="fas fa-sign-out-alt me-2"></i> Logout
                                            </button>
                                        </form>
                                    @else
                                        <form action="{{ route('logout') }}" method="POST">
                                            @csrf
                                            <button type="submit" class="dropdown-item">
                                                <i class="fas fa-sign-out-alt me-2"></i> Logout
                                            </button>
                                        </form>
                                    @endif
                                </li>
                            </ul>
                        </li>
                    </ul>
                </div>
            </nav>

            <!-- Main Content -->
            <div class="container-fluid p-4">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @yield('content')
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/moment@2.29.4/moment.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/moment@2.29.4/locale/th.js"></script>
    <!-- FullCalendar Bundle -->
    <script src='https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.js'></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        // Setup CSRF Token for all AJAX requests
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            }
        });

        // Initialize Bootstrap components
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });

        // Sidebar Toggle — keep visual state on the hamburger so it matches the theme
        (function() {
            const wrapper = document.getElementById('wrapper');
            const btn = document.getElementById('sidebarToggle');
            function setCollapsedState(collapsed) {
                if (collapsed) {
                    wrapper.classList.add('toggled');
                    btn.classList.add('is-collapsed');
                    btn.setAttribute('aria-pressed', 'true');
                } else {
                    wrapper.classList.remove('toggled');
                    btn.classList.remove('is-collapsed');
                    btn.setAttribute('aria-pressed', 'false');
                }
            }

            // Initialize from current DOM state
            setCollapsedState(wrapper.classList.contains('toggled'));

            btn?.addEventListener('click', function(e) {
                e.preventDefault();
                const next = !wrapper.classList.contains('toggled');
                setCollapsedState(next);
            });
        })();

        // Dark mode: initialize and persist user preference. Safe toggling and icon swap.
        (function() {
            const root = document.documentElement;
            const toggle = document.getElementById('darkModeToggle');
            const icon = document.getElementById('darkModeIcon');

            if (!toggle || !icon) return;

            const KEY = 'adminDarkMode';
            const isEnabled = () => localStorage.getItem(KEY) === '1';

            function apply(enabled) {
                if (enabled) {
                    root.classList.add('dark');
                    toggle.classList.remove('btn-outline-secondary');
                    toggle.classList.add('btn-secondary');
                    toggle.setAttribute('aria-pressed', 'true');
                    // icon -> sun to indicate currently in dark mode
                    icon.classList.remove('fa-moon');
                    icon.classList.add('fa-sun');
                } else {
                    root.classList.remove('dark');
                    toggle.classList.remove('btn-secondary');
                    toggle.classList.add('btn-outline-secondary');
                    toggle.setAttribute('aria-pressed', 'false');
                    // icon -> moon to indicate toggling to dark
                    icon.classList.remove('fa-sun');
                    icon.classList.add('fa-moon');
                }
            }

            // Initialize
            apply(isEnabled());

            toggle.addEventListener('click', function(e) {
                e.preventDefault();
                const next = !root.classList.contains('dark');
                localStorage.setItem(KEY, next ? '1' : '0');
                apply(next);
            });
        })();

        // Handle navigation
        document.querySelectorAll('#sidebar-wrapper .list-group-item').forEach(function(link) {
            link.addEventListener('click', function(e) {
                if (this.getAttribute('href')) {
                    window.location.href = this.getAttribute('href');
                }
            });
        });

        // Handle logout
        document.querySelector('form[action="{{ route("admin.logout") }}"]')?.addEventListener('submit', function(e) {
            e.preventDefault();
            this.submit();
        });

        // Auto-hide alerts
        window.setTimeout(function() {
            document.querySelectorAll(".alert").forEach(function(alert) {
                alert.style.transition = 'opacity 0.5s';
                alert.style.opacity = '0';
                setTimeout(function() {
                    alert.remove();
                }, 500);
            });
        }, 3000);
    </script>

    

    @stack('scripts')
</body>
</html>