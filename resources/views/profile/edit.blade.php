@extends('layouts.app')
@section('title', 'Account Profile & Security')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Account Profile &amp; Security</h1>
        <p class="page-subtitle">Manage your personal details, profile photo, and password.</p>
    </div>
</div>

<div class="row g-4">
    <!-- Profile Details -->
    <div class="col-12 col-lg-7">
        <div class="card border-cf h-100">
            <div class="card-header bg-white">Profile Information</div>
            <div class="card-body p-4">
                <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="d-flex align-items-center gap-3 mb-4 pb-3 border-bottom">
                        @if ($user->avatar_url)
                            <img src="{{ $user->avatar_url }}" alt="{{ $user->name }}" class="rounded-circle border" style="width: 64px; height: 64px; object-fit: cover;">
                        @else
                            <span class="avatar-initials" style="width: 64px; height: 64px; font-size: 1.25rem;">{{ $user->initials }}</span>
                        @endif
                        <div>
                            <div class="fw-semibold text-navy">{{ $user->name }}</div>
                            <span class="user-role-badge role-{{ $user->role }}">{{ $user->role }}</span>
                            <div class="mt-2">
                                <input type="file" name="avatar" class="form-control form-control-sm" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">
                                <div class="form-text">Upload JPG, PNG, or WEBP (max 2MB). Replaces your current picture.</div>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="name" class="form-label">Full Name</label>
                        <input type="text" id="name" name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">Campus Email</label>
                        <input type="email" id="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required>
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-12 col-sm-6">
                            <label for="phone" class="form-label">Phone Number</label>
                            <input type="text" id="phone" name="phone" class="form-control" value="{{ old('phone', $user->phone) }}">
                        </div>
                        <div class="col-12 col-sm-6">
                            <label for="department_or_id" class="form-label">Student ID / Department</label>
                            <input type="text" id="department_or_id" name="department_or_id" class="form-control" value="{{ old('department_or_id', $user->department_or_id) }}">
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-lg"></i> Save Profile
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Change Password -->
    <div class="col-12 col-lg-5">
        <div class="card border-cf h-100">
            <div class="card-header bg-white">Change Password</div>
            <div class="card-body p-4">
                <form method="POST" action="{{ route('profile.password') }}">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="current_password" class="form-label">Current Password</label>
                        <input type="password" id="current_password" name="current_password" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">New Password</label>
                        <input type="password" id="password" name="password" class="form-control" placeholder="Minimum 8 characters" required>
                    </div>

                    <div class="mb-4">
                        <label for="password_confirmation" class="form-label">Confirm New Password</label>
                        <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" required>
                    </div>

                    <button type="submit" class="btn btn-dark w-100 justify-content-center">
                        <i class="bi bi-shield-lock"></i> Update Password
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
