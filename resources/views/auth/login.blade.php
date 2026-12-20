@extends('layouts.guest')
@section('title', 'Sign In')

@section('content')
<div class="auth-card">
    <div class="d-flex align-items-center justify-content-between mb-3">
        <div class="auth-brand">
            <i class="bi bi-tools text-primary"></i>
            <span>UniFix</span>
        </div>
        <span class="badge text-bg-light border font-mono">Laravel</span>
    </div>

    <h1 class="h5 fw-bold text-navy mb-1">Campus Operations Desk</h1>
    <p class="text-secondary small mb-4">Sign in to report campus maintenance issues or manage work orders.</p>

    @include('partials.flash')

    <form method="POST" action="{{ route('login.store') }}">
        @csrf

        <div class="mb-3">
            <label for="email" class="form-label">Campus Email</label>
            <input type="email" id="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" placeholder="name@campus.edu" required autofocus>
        </div>

        <div class="mb-3">
            <label for="password" class="form-label">Password</label>
            <input type="password" id="password" name="password" class="form-control" placeholder="Enter your password" required>
        </div>

        <div class="d-flex justify-content-between align-items-center mb-4">
            <div class="form-check">
                <input class="form-check-input" type="checkbox" id="remember" name="remember">
                <label class="form-check-label small text-secondary" for="remember">Keep me signed in</label>
            </div>
        </div>

        <button type="submit" class="btn btn-primary w-100 justify-content-center mb-3">
            <i class="bi bi-box-arrow-in-right"></i> Sign In
        </button>
    </form>

    <div class="text-center small text-secondary mb-3">
        Student or staff member? <a href="{{ route('register') }}" class="text-decoration-none fw-medium">Create an account</a>
    </div>

    <div class="border rounded p-2 bg-light small">
        <div class="fw-semibold text-navy mb-1" style="font-size: 0.72rem; text-transform: uppercase; letter-spacing: 0.04em;">Demo Accounts</div>
        <div class="font-mono text-secondary" style="font-size: 0.75rem; line-height: 1.55;">
            Admin: admin@campus.edu / Admin@123456<br>
            Maint: maint.alex@campus.edu / Maint@123456<br>
            Student: student.jane@campus.edu / Student@123456
        </div>
    </div>
</div>
@endsection
