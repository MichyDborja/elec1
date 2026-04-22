<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vehicle Rental Management System</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        :root {
            --vr-bg: #f4f8f1;
            --vr-surface: #ffffff;
            --vr-surface-soft: #f8fcf4;
            --vr-sidebar-top: #0f1c12;
            --vr-sidebar-bottom: #16261a;
            --vr-text: #182218;
            --vr-muted: #6b7280;
            --vr-line: #e4edde;
            --vr-accent: #84cc16;
            --vr-accent-dark: #65a30d;
            --vr-accent-soft: #ecfccb;
            --vr-danger: #ef4444;
            --vr-shadow: 0 14px 35px rgba(15, 23, 42, 0.08);
            --sidebar-width: 270px;
            --sidebar-collapsed-width: 92px;
        }

        * {
            box-sizing: border-box;
        }

        html, body {
            margin: 0;
            padding: 0;
            overflow-x: hidden;
        }

        body {
            background: linear-gradient(180deg, #f6faf2 0%, #eef5e8 100%);
            font-family: Arial, sans-serif;
            color: var(--vr-text);
        }

        .app-shell {
            min-height: 100vh;
        }

        .sidebar-overlay {
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.35);
            backdrop-filter: blur(2px);
            z-index: 998;
            opacity: 0;
            visibility: hidden;
            transition: 0.25s ease;
        }

        .sidebar-overlay.show {
            opacity: 1;
            visibility: visible;
        }

        .sidebar {
            width: var(--sidebar-width);
            height: 100dvh;
            background:
                radial-gradient(circle at top left, rgba(132, 204, 22, 0.16), transparent 22%),
                linear-gradient(180deg, var(--vr-sidebar-top), var(--vr-sidebar-bottom));
            color: white;
            position: fixed;
            left: 0;
            top: 0;
            padding: 22px 18px;
            display: flex;
            flex-direction: column;
            border-right: 1px solid rgba(255,255,255,0.06);
            box-shadow: 8px 0 24px rgba(0,0,0,0.08);
            transition: width 0.25s ease, transform 0.25s ease, padding 0.25s ease;
            z-index: 999;
            overflow: hidden;
        }

        .sidebar.collapsed {
            width: var(--sidebar-collapsed-width);
            padding-left: 12px;
            padding-right: 12px;
        }

        .sidebar-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 28px;
            padding: 8px 6px 4px;
            min-height: 58px;
            flex-shrink: 0;
        }

        .brand-logo {
            width: 46px;
            height: 46px;
            border-radius: 14px;
            background: linear-gradient(135deg, var(--vr-accent), #a3e635);
            color: #16261a;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.35rem;
            box-shadow: 0 10px 20px rgba(132, 204, 22, 0.22);
            flex-shrink: 0;
        }

        .brand-text {
            min-width: 0;
            transition: opacity 0.2s ease, width 0.2s ease, margin 0.2s ease;
        }

        .sidebar.collapsed .brand-text {
            opacity: 0;
            width: 0;
            overflow: hidden;
            margin: 0;
        }

        .sidebar-title {
            font-size: 1.55rem;
            font-weight: 780;
            line-height: 1.1;
            margin: 0;
            color: #ffffff;
            white-space: nowrap;
        }

        .sidebar-subtitle {
            font-size: 0.84rem;
            color: rgba(255,255,255,0.64);
            margin-top: 4px;
            white-space: nowrap;
        }

        .sidebar-menu {
            margin-top: 10px;
            flex: 1 1 auto;
            min-height: 0;
            overflow-y: auto;
            overflow-x: hidden;
            padding-right: 4px;
        }

        .sidebar-menu::-webkit-scrollbar {
            width: 6px;
        }

        .sidebar-menu::-webkit-scrollbar-thumb {
            background: rgba(255,255,255,0.18);
            border-radius: 10px;
        }

        .menu-label {
            font-size: 0.74rem;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            color: rgba(255,255,255,0.42);
            padding: 8px 12px 10px;
            font-weight: 700;
            transition: opacity 0.2s ease, height 0.2s ease, margin 0.2s ease, padding 0.2s ease;
        }

        .sidebar.collapsed .menu-label {
            opacity: 0;
            height: 0;
            margin: 0;
            padding-top: 0;
            padding-bottom: 0;
            overflow: hidden;
        }

        .sidebar .nav-link {
            color: rgba(255,255,255,0.84);
            border-radius: 16px;
            padding: 13px 14px;
            margin-bottom: 8px;
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
            transition: all 0.2s ease;
            font-weight: 600;
            position: relative;
            overflow: hidden;
            min-height: 50px;
        }

        .sidebar .nav-link::before {
            content: "";
            position: absolute;
            inset: 0;
            background: linear-gradient(90deg, rgba(132, 204, 22, 0.18), transparent);
            opacity: 0;
            transition: 0.2s ease;
        }

        .sidebar .nav-link i {
            font-size: 1.05rem;
            width: 20px;
            text-align: center;
            position: relative;
            z-index: 1;
            flex-shrink: 0;
        }

        .sidebar .nav-link span {
            position: relative;
            z-index: 1;
            white-space: nowrap;
            transition: opacity 0.2s ease, width 0.2s ease, margin 0.2s ease;
        }

        .sidebar.collapsed .nav-link {
            justify-content: center;
            padding-left: 12px;
            padding-right: 12px;
            gap: 0;
        }

        .sidebar.collapsed .nav-link span {
            opacity: 0;
            width: 0;
            overflow: hidden;
            margin: 0;
        }

        .sidebar .nav-link:hover {
            color: #fff;
            background: rgba(255,255,255,0.07);
            transform: translateX(2px);
        }

        .sidebar .nav-link:hover::before {
            opacity: 1;
        }

        .sidebar .nav-link.active {
            background: linear-gradient(135deg, #76bb16, #3f8f0f);
            color: #fff;
            font-weight: 700;
            box-shadow: 0 14px 24px rgba(101, 163, 13, 0.28);
        }

        .sidebar .nav-link.active::before {
            opacity: 0;
        }

        .sidebar-bottom {
            padding-top: 14px;
            border-top: 1px solid rgba(255,255,255,0.08);
            flex-shrink: 0;
            background: transparent;
        }

        .logout-btn {
            border-radius: 16px;
            min-height: 48px;
            border: 0;
            background: linear-gradient(135deg, #ef4444, #dc2626);
            font-weight: 700;
            box-shadow: 0 12px 22px rgba(239, 68, 68, 0.22);
            white-space: nowrap;
            color: #fff;
        }

        .logout-btn:hover {
            background: linear-gradient(135deg, #dc2626, #b91c1c);
            color: #fff;
        }

        .sidebar.collapsed .logout-btn {
            padding-left: 0.75rem;
            padding-right: 0.75rem;
        }

        .sidebar.collapsed .logout-btn .logout-text {
            display: none;
        }

        .main-content {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
            padding: 28px;
            transition: margin-left 0.25s ease, padding 0.25s ease;
            width: calc(100% - var(--sidebar-width));
        }

        body.sidebar-collapsed .main-content {
            margin-left: var(--sidebar-collapsed-width);
            width: calc(100% - var(--sidebar-collapsed-width));
        }

        .topbar {
            background: rgba(255,255,255,0.9);
            backdrop-filter: blur(12px);
            border: 1px solid #e8f0e1;
            border-radius: 24px;
            padding: 18px 22px;
            box-shadow: var(--vr-shadow);
            margin-bottom: 24px;
        }

        .topbar h5 {
            color: #182218;
        }

        .topbar small {
            color: var(--vr-muted) !important;
        }

        .topbar-left {
            display: flex;
            align-items: center;
            gap: 14px;
            flex-wrap: wrap;
        }

        .sidebar-toggle-btn {
            width: 46px;
            height: 46px;
            border: 1px solid #dfe9d7;
            background: #ffffff;
            color: #182218;
            border-radius: 14px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            box-shadow: 0 8px 18px rgba(0,0,0,0.04);
            transition: 0.2s ease;
            flex-shrink: 0;
        }

        .sidebar-toggle-btn:hover {
            background: #f8fcf4;
            border-color: #cfe4bf;
            color: var(--vr-accent-dark);
        }

        .alert {
            border: 0;
            box-shadow: 0 10px 22px rgba(0,0,0,0.04);
        }

        .alert-success {
            background: #f0fdf4;
            color: #166534;
        }

        .alert-info {
            background: #f0fdf4;
            color: #365314;
        }

        .alert-danger {
            background: #fef2f2;
            color: #991b1b;
        }

        .logout-modal .modal-content {
            border: 0;
            border-radius: 22px;
            overflow: hidden;
            box-shadow: 0 20px 60px rgba(15, 23, 42, 0.18);
        }

        .logout-modal .modal-header {
            border-bottom: 1px solid #eef2e8;
            padding: 20px 22px 14px;
        }

        .logout-modal .modal-title {
            font-weight: 800;
            color: #182218;
        }

        .logout-modal .modal-body {
            padding: 18px 22px 10px;
            color: #4b5563;
        }

        .logout-modal .modal-footer {
            border-top: 1px solid #eef2e8;
            padding: 14px 22px 22px;
        }

        .logout-icon-wrap {
            width: 58px;
            height: 58px;
            border-radius: 18px;
            background: #fef2f2;
            color: #dc2626;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            margin-bottom: 14px;
        }

        .btn-cancel-logout {
            border-radius: 14px;
            padding: 10px 18px;
            font-weight: 700;
        }

        .btn-confirm-logout {
            border-radius: 14px;
            padding: 10px 18px;
            font-weight: 700;
            background: linear-gradient(135deg, #ef4444, #dc2626);
            border: none;
            color: #fff;
        }

        .btn-confirm-logout:hover {
            background: linear-gradient(135deg, #dc2626, #b91c1c);
            color: #fff;
        }

        @media (max-width: 991px) {
            .sidebar {
                transform: translateX(-100%);
                width: 270px;
                height: 100dvh;
                max-height: 100dvh;
                padding-left: 18px;
                padding-right: 18px;
                overflow-y: auto;
                -webkit-overflow-scrolling: touch;
            }

            .sidebar.collapsed {
                width: 270px;
                padding-left: 18px;
                padding-right: 18px;
            }

            .sidebar.mobile-open {
                transform: translateX(0);
            }

            .sidebar.collapsed .brand-text,
            .sidebar.collapsed .nav-link span,
            .sidebar.collapsed .menu-label {
                opacity: 1;
                width: auto;
                overflow: visible;
                margin: initial;
                height: auto;
                padding-top: 8px;
                padding-bottom: 10px;
            }

            .sidebar.collapsed .nav-link {
                justify-content: flex-start;
                gap: 12px;
                padding-left: 14px;
                padding-right: 14px;
            }

            .sidebar.collapsed .logout-btn .logout-text {
                display: inline;
            }

            .sidebar-menu {
                overflow-y: visible;
                min-height: auto;
                flex: 1 1 auto;
            }

            .main-content,
            body.sidebar-collapsed .main-content {
                margin-left: 0;
                width: 100%;
                padding: 16px;
            }

            .topbar {
                padding: 14px 16px;
                border-radius: 20px;
            }

            .topbar-left {
                gap: 10px;
                align-items: flex-start;
            }

            .topbar h5 {
                font-size: 1rem;
                margin-bottom: 2px;
            }

            .topbar small {
                font-size: 0.8rem;
            }
        }
    </style>
</head>
<body>
    <div class="app-shell">
        <div class="sidebar-overlay" id="sidebarOverlay"></div>

        <aside class="sidebar" id="sidebar">
            <div class="sidebar-brand">
                <div class="brand-logo">
                    <i class="bi bi-car-front-fill"></i>
                </div>
                <div class="brand-text">
                    <h1 class="sidebar-title">Vehicle Rental</h1>
                    <div class="sidebar-subtitle">Management System</div>
                </div>
            </div>

            <div class="sidebar-menu">
                <div class="menu-label">Main Menu</div>

                <a href="{{ route('dashboard') }}"
                   class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <i class="bi bi-grid-1x2-fill"></i>
                    <span>Dashboard</span>
                </a>

                <a href="{{ route('vehicles.index') }}"
                   class="nav-link {{ request()->routeIs('vehicles.*') ? 'active' : '' }}">
                    <i class="bi bi-car-front"></i>
                    <span>Vehicles</span>
                </a>

                <a href="{{ route('customers.index') }}"
                   class="nav-link {{ request()->routeIs('customers.*') ? 'active' : '' }}">
                    <i class="bi bi-people-fill"></i>
                    <span>Customers</span>
                </a>

                <a href="{{ route('rentals.index') }}"
                   class="nav-link {{ request()->routeIs('rentals.*') ? 'active' : '' }}">
                    <i class="bi bi-receipt-cutoff"></i>
                    <span>{{ auth()->check() && auth()->user()->role === 'employee' ? 'Transactions' : 'Rentals' }}</span>
                </a>

                @if(auth()->check() && auth()->user()->role === 'admin')
                    <div class="menu-label mt-3">Administration</div>

                    <a href="{{ route('employees.index') }}"
                       class="nav-link {{ request()->routeIs('employees.*') ? 'active' : '' }}">
                        <i class="bi bi-person-badge-fill"></i>
                        <span>Employees</span>
                    </a>

                    <a href="{{ route('reports.index') }}"
                     class="nav-link {{ request()->routeIs('reports.index') ? 'active' : '' }}">
                        <i class="bi bi-clock-history"></i>
                        <span>Reports</span>
                    </a>
                    
                    <a href="{{ route('activity.logs') }}"
                       class="nav-link {{ request()->routeIs('activity.logs') ? 'active' : '' }}">
                        <i class="bi bi-clock-history"></i>
                        <span>Activity Logs</span>
                    </a>
                @endif
            </div>

            <div class="sidebar-bottom">
                <form action="{{ route('logout') }}" method="POST" id="logoutForm">
                    @csrf
                    <button type="button" class="btn logout-btn w-100" id="logoutTrigger">
                        <i class="bi bi-box-arrow-right me-2"></i>
                        <span class="logout-text">Logout</span>
                    </button>
                </form>
            </div>
        </aside>

        <main class="main-content" id="mainContent">
            <div class="topbar d-flex flex-wrap justify-content-between align-items-center gap-3">
                <div class="topbar-left">
                    <button type="button" class="sidebar-toggle-btn" id="sidebarToggleBtn">
                        <i class="bi bi-list"></i>
                    </button>

                    <div>
                        <h5 class="mb-1 fw-bold">Vehicle Rental Management System</h5>
                        <small class="text-muted">
                            Welcome, {{ auth()->user()->name ?? 'User' }}
                            @if(auth()->check())
                                • {{ ucfirst(auth()->user()->role) }}
                            @endif
                        </small>
                    </div>
                </div>
            </div>

            @if(session('success'))
                <div class="alert alert-success rounded-4">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('availability_result'))
                <div class="alert alert-info rounded-4">
                    {{ session('availability_result') }}
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger rounded-4">
                    <ul class="mb-0 ps-3">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    <div class="modal fade logout-modal" id="logoutModal" tabindex="-1" aria-labelledby="logoutModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header border-0 pb-0">
                    <div>
                        <div class="logout-icon-wrap">
                            <i class="bi bi-box-arrow-right"></i>
                        </div>
                        <h5 class="modal-title" id="logoutModalLabel">Confirm Logout</h5>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body pt-2">
                    Are you sure you want to log out of your account?
                </div>

                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-outline-secondary btn-cancel-logout" data-bs-dismiss="modal">
                        Cancel
                    </button>
                    <button type="button" class="btn btn-confirm-logout" id="confirmLogoutBtn">
                        Yes, Logout
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        const sidebar = document.getElementById('sidebar');
        const sidebarToggleBtn = document.getElementById('sidebarToggleBtn');
        const sidebarOverlay = document.getElementById('sidebarOverlay');
        const mobileBreakpoint = 991;

        function isMobileView() {
            return window.innerWidth <= mobileBreakpoint;
        }

        function applyDesktopState() {
            const savedState = localStorage.getItem('sidebarCollapsed');

            if (!isMobileView()) {
                sidebar.classList.remove('mobile-open');
                sidebarOverlay.classList.remove('show');

                if (savedState === 'true') {
                    document.body.classList.add('sidebar-collapsed');
                    sidebar.classList.add('collapsed');
                } else {
                    document.body.classList.remove('sidebar-collapsed');
                    sidebar.classList.remove('collapsed');
                }
            } else {
                document.body.classList.remove('sidebar-collapsed');
                sidebar.classList.remove('collapsed');
                sidebar.classList.remove('mobile-open');
                sidebarOverlay.classList.remove('show');
            }
        }

        function toggleSidebar() {
            if (isMobileView()) {
                sidebar.classList.toggle('mobile-open');
                sidebarOverlay.classList.toggle('show');
                document.body.style.overflow = sidebar.classList.contains('mobile-open') ? 'hidden' : '';
            } else {
                const isCollapsed = sidebar.classList.toggle('collapsed');
                document.body.classList.toggle('sidebar-collapsed', isCollapsed);
                localStorage.setItem('sidebarCollapsed', isCollapsed ? 'true' : 'false');
            }
        }

        function closeMobileSidebar() {
            if (isMobileView()) {
                sidebar.classList.remove('mobile-open');
                sidebarOverlay.classList.remove('show');
                document.body.style.overflow = '';
            }
        }

        sidebarToggleBtn.addEventListener('click', toggleSidebar);
        sidebarOverlay.addEventListener('click', closeMobileSidebar);

        window.addEventListener('resize', function () {
            applyDesktopState();
            if (!isMobileView()) {
                document.body.style.overflow = '';
            }
        });

        document.querySelectorAll('.sidebar .nav-link').forEach(function(link) {
            link.addEventListener('click', function() {
                closeMobileSidebar();
            });
        });

        applyDesktopState();

        const logoutTrigger = document.getElementById('logoutTrigger');
        const confirmLogoutBtn = document.getElementById('confirmLogoutBtn');
        const logoutForm = document.getElementById('logoutForm');
        const logoutModalElement = document.getElementById('logoutModal');
        const logoutModal = new bootstrap.Modal(logoutModalElement);

        logoutTrigger.addEventListener('click', function () {
            logoutModal.show();
        });

        confirmLogoutBtn.addEventListener('click', function () {
            logoutForm.submit();
        });
    </script>
</body>
</html>