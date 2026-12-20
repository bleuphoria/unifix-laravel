@extends('layouts.guest')
@section('title', 'Create Account')

@section('content')
<div class="auth-card" style="max-width: 480px;">
    <div class="d-flex align-items-center justify-content-between mb-3">
        <div class="auth-brand">
            <i class="bi bi-tools text-primary"></i>
            <span>UniFix</span>
        </div>
        <span class="badge text-bg-light border font-mono">Reporter</span>
    </div>

    <h1 class="h5 fw-bold text-navy mb-1">Create Reporter Account</h1>
    <p class="text-secondary small mb-4">Register as a student or staff member to submit and track facility issues.</p>

    @include('partials.flash')

    <form method="POST" action="{{ route('register.store') }}">
        @csrf

        <div class="mb-3">
            <label for="name" class="form-label">Full Name</label>
            <input type="text" id="name" name="name" class="form-control" value="{{ old('name') }}" placeholder="Jane Doe" required autofocus>
        </div>

        <div class="mb-3">
            <label for="email" class="form-label">Campus Email</label>
            <input type="email" id="email" name="email" class="form-control" value="{{ old('email') }}" placeholder="jane.doe@campus.edu" required>
        </div>

        <div class="row g-2 mb-3">
            <div class="col-12 col-sm-6">
                <label for="department_or_id" class="form-label">Student ID / Department</label>
                <input type="text" id="department_or_id" name="department_or_id" class="form-control" value="{{ old('department_or_id') }}" placeholder="STU-2024-8841">
            </div>
            <div class="col-12 col-sm-6">
                <label for="phone" class="form-label">Phone Number (Optional)</label>
                <input type="text" id="phone" name="phone" class="form-control" value="{{ old('phone') }}" placeholder="09XX-XXX-XXXX">
            </div>
        </div>

        <div class="row g-2 mb-4">
            <div class="col-12 col-sm-6">
                <label for="password" class="form-label">Password</label>
                <input type="password" id="password" name="password" class="form-control" placeholder="Min. 8 characters" required>
            </div>
            <div class="col-12 col-sm-6">
                <label for="password_confirmation" class="form-label">Confirm Password</label>
                <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" placeholder="Repeat password" required>
            </div>
        </div>

        <button type="submit" class="btn btn-primary w-100 justify-content-center mb-3">
            <i class="bi bi-person-plus"></i> Create Account
        </button>
    </form>

    <div class="text-center small text-secondary">
        Already have an account? <a href="{{ route('login') }}" class="text-decoration-none fw-medium">Sign in</a>
    </div>
</div>
@endsection
