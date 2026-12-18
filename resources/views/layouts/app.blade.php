@php
    $user = Auth::user();
    $userFullname = $user?->fullname ?? 'User';
    $userLevel = $user?->roleLabel() ?? 'User';
    $userRawLevel = $user?->level ?? 'Pengguna';
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $hal ?? 'Dashboard' }} - Meeting Room Booking System | PT Medquest Jaya Global</title>
    <link rel="icon" href="{{ asset('assets/img/logo_medquest.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/bootstrap-datepicker.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/linearicons.min.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/style.css') }}?v=laravel_en_v1">
    <script src="{{ asset('assets/js/jquery-3.3.1.min.js') }}"></script>
    <script src="{{ asset('assets/js/popper.min.js') }}"></script>
    <script src="{{ asset('assets/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('assets/js/bootstrap-datepicker.min.js') }}"></script>
    @stack('styles')
</head>
<body>

<div class="app-layout">
    <div id="sidebarBackdrop" class="sidebar-backdrop no-print"></div>

    <aside class="app-sidebar no-print" id="appSidebar">
        <a href="{{ route('dashboard') }}" class="sidebar-brand">
            <img src="{{ asset('assets/img/logo_medquest.png') }}" alt="Medquest" class="sidebar-logo-centered">
        </a>

        <div class="sidebar-menu">
            @include('components.sidebar', ['hal' => $hal ?? ''])
        </div>

        <div class="sidebar-footer">
            <div style="margin-bottom:6px;">
                <div style="font-weight:600; color:#ffffff;">{{ $userFullname }}</div>
                <div style="color:#94a3b8; font-size:11px;">{{ $userLevel }}</div>
            </div>
            <a href="{{ route('logout') }}" style="color:#cbd5e1; font-size:12px; display:inline-block;"
               onclick="return confirm('Sign out of your account?')">
                <i class="fas fa-sign-out-alt" style="margin-right:5px;"></i> Sign Out
            </a>
        </div>
    </aside>

    <div class="app-main">
        <header id="main-header" class="app-topbar no-print">
            <div class="topbar-left">
                <button type="button" id="sidebarToggleBtn" class="sidebar-toggle-btn" title="Toggle Menu" aria-label="Toggle Menu">
                    <i class="fas fa-bars"></i>
                </button>
                <span class="topbar-system-title">Meeting Room Booking System</span>
            </div>

            <div class="topbar-actions">
                <span class="topbar-user-info">
                    <span class="topbar-login-prefix">Signed in as:</span> <strong style="color:#1e293b;">{{ $userFullname }}</strong>
                    <span class="mq-dept-badge" style="margin-left:4px;">{{ $userLevel }}</span>
                </span>
                <span class="topbar-divider" style="color:#cbd5e1;">|</span>
                <a href="{{ route('logout') }}" class="topbar-logout-link" onclick="return confirm('Sign out of the system?')">
                    <i class="fas fa-sign-out-alt topbar-logout-icon"></i> Sign Out
                </a>
            </div>
        </header>

        <main class="app-content">
            @if(($hal ?? '') !== 'Dashboard')
            <div class="cp-header-row no-print">
                <h1 class="cp-page-title">{{ $hal ?? '' }}</h1>

                <div class="cp-header-actions">
                    @yield('header-actions')
                </div>
            </div>
            @endif

            @if(($hal ?? '') === 'Dashboard')
                <div class="outer-main">@yield('content')</div>
            @else
                <div class="outer-main">
                    <div class="cp-table-card">
                        @yield('content')
                    </div>
                </div>
            @endif
        </main>

        <footer class="mq-footer no-print">
            <div class="mq-footer-main">
                <div class="mq-fluid-bar mq-footer-grid">
                    <div class="mq-footer-col">
                        <div class="mq-footer-logo-box">
                            <img src="{{ asset('assets/img/logo_medquest.png') }}" alt="PT Medquest Jaya Global">
                        </div>
                        <p class="mq-footer-desc">
                            PT. Medquest Jaya Global &mdash; Menara Salemba 6th Fl. Zone 1, Jl. Salemba Raya No. 5 - 5A, Central Jakarta 10440.
                        </p>
                        <ul class="mq-footer-contacts">
                            <li><i class="fas fa-phone"></i> <span>+62-21 39842961</span></li>
                            <li><i class="fas fa-envelope"></i> <a href="mailto:info@medquest.co.id">info@medquest.co.id</a></li>
                        </ul>
                    </div>

                    <div class="mq-footer-col mq-footer-links">
                        <h4 class="mq-footer-title">System Menu</h4>
                        <ul>
                            <li><a href="{{ route('dashboard') }}">Dashboard</a></li>
                            <li><a href="{{ route('rooms.availability') }}">Room Availability</a></li>
                            <li><a href="{{ route('bookings.index') }}">Room Bookings</a></li>
                            <li><a href="{{ route('guide') }}">User Guide</a></li>
                        </ul>
                    </div>

                    <div class="mq-footer-col">
                        <h4 class="mq-footer-title">Operational Support</h4>
                        <div class="mq-hotline-card">
                            <div class="mq-hotline-label">Internal Services / General Affairs</div>
                            <div class="mq-hotline-number">+62-21-29260000</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="mq-footer-bottom">
                <div class="mq-fluid-bar">
                    &copy; {{ date('Y') }} PT Medquest Jaya Global &middot; Meeting Room Booking System
                </div>
            </div>
        </footer>
    </div>
</div>

<script>
(function() {
    var layoutEl = document.querySelector('.app-layout');
    var toggleBtn = document.getElementById('sidebarToggleBtn');
    var backdropEl = document.getElementById('sidebarBackdrop');

    function isMobileViewport() {
        return window.innerWidth <= 991.98;
    }

    if (layoutEl && toggleBtn) {
        if (!isMobileViewport() && localStorage.getItem('mq_sidebar_collapsed') === '1') {
            layoutEl.classList.add('sidebar-collapsed');
        }

        toggleBtn.addEventListener('click', function() {
            if (isMobileViewport()) {
                layoutEl.classList.toggle('mobile-sidebar-open');
            } else {
                layoutEl.classList.toggle('sidebar-collapsed');
                var isCollapsed = layoutEl.classList.contains('sidebar-collapsed');
                localStorage.setItem('mq_sidebar_collapsed', isCollapsed ? '1' : '0');
            }
        });
    }

    if (backdropEl && layoutEl) {
        backdropEl.addEventListener('click', function() {
            layoutEl.classList.remove('mobile-sidebar-open');
        });
    }

    window.addEventListener('resize', function() {
        if (!isMobileViewport() && layoutEl) {
            layoutEl.classList.remove('mobile-sidebar-open');
        }
    });
})();

$(document).ready(function () {
    $('.modal').appendTo('body');
    $(document).on('show.bs.modal', '.modal', function () {
        if (this.parentNode !== document.body) {
            document.body.appendChild(this);
        }
    });
});
</script>
@stack('scripts')
</body>
</html>
