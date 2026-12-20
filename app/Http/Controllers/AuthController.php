<?php

namespace App\Http\Controllers;

use App\Models\LoginAttempt;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AuthController extends Controller
{
    private const MAX_ATTEMPTS = 5;
    private const LOCKOUT_MINUTES = 5;
    private const WINDOW_MINUTES = 15;

    public function showLogin(): View
    {
        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email', 'max:150'],
            'password' => ['required', 'string'],
        ]);

        $email = strtolower(trim($credentials['email']));
        $ip = (string) $request->ip();

        // Check database-backed brute-force rate limit
        $recentFailures = LoginAttempt::query()
            ->where('ip_address', $ip)
            ->where('email', $email)
            ->where('attempted_at', '>=', now()->subMinutes(self::WINDOW_MINUTES))
            ->orderByDesc('attempted_at')
            ->get();

        if ($recentFailures->count() >= self::MAX_ATTEMPTS) {
            $lastAttempt = $recentFailures->first()->attempted_at;
            if ($lastAttempt->gt(now()->subMinutes(self::LOCKOUT_MINUTES))) {
                $minutesLeft = max(1, (int) ceil(now()->diffInSeconds($lastAttempt->copy()->addMinutes(self::LOCKOUT_MINUTES)) / 60));

                return back()
                    ->withInput(['email' => $credentials['email']])
                    ->withErrors(['email' => "Too many failed login attempts. Please wait {$minutesLeft} minute(s) before trying again."]);
            }
        }

        if (Auth::attempt(['email' => $email, 'password' => $credentials['password']], $request->boolean('remember'))) {
            // Clear previous failed attempts for this IP + email
            LoginAttempt::where('ip_address', $ip)->where('email', $email)->delete();
            $request->session()->regenerate();

            return redirect()->intended(route('dashboard'));
        }

        // Record failed attempt
        LoginAttempt::create([
            'ip_address' => $ip,
            'email' => $email,
            'attempted_at' => now(),
        ]);

        return back()
            ->withInput(['email' => $credentials['email']])
            ->withErrors(['email' => 'Incorrect email or password.']);
    }

    public function showRegister(): View
    {
        return view('auth.register');
    }

    public function register(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:100'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'department_or_id' => ['nullable', 'string', 'max:100'],
            'phone' => ['nullable', 'string', 'max:30'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user = User::create([
            'name' => trim($validated['name']),
            'email' => strtolower(trim($validated['email'])),
            'password' => Hash::make($validated['password']),
            'role' => User::ROLE_REPORTER,
            'department_or_id' => $validated['department_or_id'] ?: null,
            'phone' => $validated['phone'] ?: null,
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('dashboard')
            ->with('success', 'Your reporter account has been created. Welcome to UniFix!');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('info', 'You have been signed out successfully.');
    }
}
