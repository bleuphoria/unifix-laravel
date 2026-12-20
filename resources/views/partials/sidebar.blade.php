@php($user = auth()->user())

<!-- Desktop Fixed Sidebar -->
<aside class="app-sidebar">
    <a href="{{ route('dashboard') }}" class="sidebar-brand">
        <i class="bi bi-tools text-primary me-2"></i>
        <span>UniFix</span>
        <span class="brand-badge">{{ $user?->role ?? 'guest' }}</span>
    </a>

    <nav class="sidebar-nav">
        <div class="nav-section-title">Overview</div>
        <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <i class="bi bi-grid-1x2"></i>
            <span>Dashboard</span>
        </a>

        <div class="nav-section-title">Reports</div>
        @if ($user && ($user->isReporter() || $user->isAdmin()))
            <a href="{{ route('reports.create') }}" class="nav-link {{ request()->routeIs('reports.create') ? 'active' : '' }}">
                <i class="bi bi-plus-circle"></i>
                <span>Submit Issue</span>
            </a>
        @endif

        <a href="{{ route('reports.index') }}" class="nav-link {{ request()->routeIs('reports.index', 'reports.show', 'reports.edit') ? 'active' : '' }}">
            <i class="bi bi-card-checklist"></i>
            <span>{{ $user?->isReporter() ? 'My Reports' : 'All Issues' }}</span>
        </a>

        @if ($user && $user->isMaintenance())
            <a href="{{ route('maintenance.index') }}" class="nav-link {{ request()->routeIs('maintenance.*') ? 'active' : '' }}">
                <i class="bi bi-wrench-adjustable"></i>
                <span>My Work Orders</span>
            </a>
        @endif

        @if ($user && $user->isAdmin())
            <div class="nav-section-title">Operations</div>
            <a href="{{ route('maintenance.index') }}" class="nav-link {{ request()->routeIs('maintenance.*') ? 'active' : '' }}">
                <i class="bi bi-wrench-adjustable"></i>
                <span>Work Orders</span>
            </a>

            <div class="nav-section-title">Administration</div>
            <a href="{{ route('admin.buildings.index') }}" class="nav-link {{ request()->routeIs('admin.buildings.*') ? 'active' : '' }}">
                <i class="bi bi-buildings"></i>
                <span>Buildings</span>
            </a>
            <a href="{{ route('admin.categories.index') }}" class="nav-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
                <i class="bi bi-tags"></i>
                <span>Categories</span>
            </a>
            <a href="{{ route('admin.users.index') }}" class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                <i class="bi bi-people"></i>
                <span>Users &amp; Staff</span>
            </a>
        @endif

        <div class="nav-section-title">Account</div>
        <a href="{{ route('profile.edit') }}" class="nav-link {{ request()->routeIs('profile.*') ? 'active' : '' }}">
            <i class="bi bi-person-gear"></i>
            <span>Profile &amp; Security</span>
        </a>
    </nav>

    <div class="sidebar-footer">
        <div class="d-flex align-items-center justify-content-between">
            <span class="small font-mono text-secondary">v2.0 Laravel</span>
            <form method="POST" action="{{ route('logout') }}" class="d-inline">
                @csrf
                <button type="submit" class="btn btn-link p-0 text-decoration-none text-secondary small">
                    <i class="bi bi-box-arrow-right me-1"></i>Sign Out
                </button>
            </form>
        </div>
    </div>
</aside>

<!-- Mobile Offcanvas Sidebar -->
<div class="offcanvas offcanvas-start offcanvas-sidebar text-white d-lg-none" tabindex="-1" id="mobileSidebar" aria-labelledby="mobileSidebarLabel">
    <div class="offcanvas-header border-bottom border-secondary border-opacity-25 py-3">
        <div class="d-flex align-items-center">
            <i class="bi bi-tools text-primary me-2 fs-5"></i>
            <span class="fw-bold fs-5 text-white" id="mobileSidebarLabel">UniFix</span>
        </div>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body p-0">
        <div class="sidebar-nav">
            <div class="nav-section-title">Overview</div>
            <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="bi bi-grid-1x2"></i><span>Dashboard</span>
            </a>
            <div class="nav-section-title">Reports</div>
            @if ($user && ($user->isReporter() || $user->isAdmin()))
                <a href="{{ route('reports.create') }}" class="nav-link {{ request()->routeIs('reports.create') ? 'active' : '' }}">
                    <i class="bi bi-plus-circle"></i><span>Submit Issue</span>
                </a>
            @endif
            <a href="{{ route('reports.index') }}" class="nav-link {{ request()->routeIs('reports.index') ? 'active' : '' }}">
                <i class="bi bi-card-checklist"></i><span>{{ $user?->isReporter() ? 'My Reports' : 'All Issues' }}</span>
            </a>
            @if ($user && ($user->isMaintenance() || $user->isAdmin()))
                <a href="{{ route('maintenance.index') }}" class="nav-link {{ request()->routeIs('maintenance.*') ? 'active' : '' }}">
                    <i class="bi bi-wrench-adjustable"></i><span>Work Orders</span>
                </a>
            @endif
            @if ($user && $user->isAdmin())
                <div class="nav-section-title">Administration</div>
                <a href="{{ route('admin.buildings.index') }}" class="nav-link"><i class="bi bi-buildings"></i><span>Buildings</span></a>
                <a href="{{ route('admin.categories.index') }}" class="nav-link"><i class="bi bi-tags"></i><span>Categories</span></a>
                <a href="{{ route('admin.users.index') }}" class="nav-link"><i class="bi bi-people"></i><span>Users &amp; Staff</span></a>
            @endif
            <div class="nav-section-title">Account</div>
            <a href="{{ route('profile.edit') }}" class="nav-link"><i class="bi bi-person-gear"></i><span>Profile &amp; Security</span></a>
        </div>
    </div>
</div>
