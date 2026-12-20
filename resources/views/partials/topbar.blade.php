@php($user = auth()->user())
<header class="app-topbar">
    <div class="d-flex align-items-center">
        <button class="btn btn-outline-secondary btn-sm d-lg-none me-2" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileSidebar" aria-controls="mobileSidebar" aria-label="Toggle navigation">
            <i class="bi bi-list fs-5"></i>
        </button>

        <span class="d-none d-md-inline-block text-secondary small">
            University Facility Issue Reporting System
        </span>
    </div>

    <div class="d-flex align-items-center gap-3">
        @if ($user)
            <a href="{{ route('profile.edit') }}" class="d-flex align-items-center gap-2 text-decoration-none text-navy p-1 rounded hover-surface" title="Manage Account Profile">
                @if ($user->avatar_url)
                    <img src="{{ $user->avatar_url }}" alt="{{ $user->name }}" class="rounded-circle border" style="width: 28px; height: 28px; object-fit: cover; flex-shrink: 0;">
                @else
                    <span class="avatar-initials">{{ $user->initials }}</span>
                @endif

                <div class="d-none d-sm-flex flex-column text-start">
                    <span class="fw-semibold text-navy small" style="font-size: 0.8125rem; line-height: 1.2;">{{ $user->name }}</span>
                    <span class="user-role-badge role-{{ $user->role }} mt-1 align-self-start" style="font-size: 0.62rem; padding: 1px 5px;">
                        {{ $user->role }}
                    </span>
                </div>
            </a>

            <div class="vr mx-1 d-none d-sm-block text-muted" style="height: 18px;"></div>

            <form method="POST" action="{{ route('logout') }}" class="d-inline">
                @csrf
                <button type="submit" class="btn btn-outline-secondary btn-sm" title="Sign out">
                    <i class="bi bi-box-arrow-right"></i>
                    <span class="d-none d-md-inline">Sign Out</span>
                </button>
            </form>
        @endif
    </div>
</header>
