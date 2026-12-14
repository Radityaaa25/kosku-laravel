<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View|RedirectResponse
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }

        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $remember = $request->boolean('remember');
        $credentials['email'] = Str::lower(trim($credentials['email']));
        $throttleKey = $credentials['email'].'|'.$request->ip();

        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);

            throw ValidationException::withMessages([
                'email' => 'Terlalu banyak percobaan masuk. Coba lagi dalam '.$seconds.' detik.',
            ]);
        }

        if (! Auth::attempt($credentials, $remember)) {
            RateLimiter::hit($throttleKey, 60);

            return back()
                ->withInput($request->only('email'))
                ->withErrors(['email' => 'Email atau password salah. Periksa kembali lalu coba lagi.']);
        }

        RateLimiter::clear($throttleKey);

        $user = $request->user();

        if (! $user->aktif) {
            $this->logoutSession($request);

            return back()
                ->withInput($request->only('email'))
                ->withErrors(['email' => 'Akun Anda sedang dinonaktifkan. Hubungi pemilik kos untuk mengaktifkan kembali.']);
        }

        $tenant = $user->isPenghuni() ? $user->tenant : null;

        if ($user->isPenghuni() && ! $tenant) {
            $this->logoutSession($request);

            return back()
                ->withInput($request->only('email'))
                ->withErrors(['email' => 'Email ini belum terdaftar sebagai penghuni. Hubungi pemilik kos.']);
        }

        if ($user->isPenghuni() && ($tenant->status !== 'Aktif' || strcasecmp($tenant->email, $user->email) !== 0)) {
            $this->logoutSession($request);

            return back()
                ->withInput($request->only('email'))
                ->withErrors(['email' => 'Akun penghuni ini belum aktif atau emailnya tidak cocok dengan data penghuni. Hubungi pemilik kos.']);
        }

        $request->session()->regenerate();

        return redirect()->intended(route('dashboard'))
            ->with('success', 'Berhasil masuk sebagai '.($user->isPenghuni() ? 'Penghuni' : 'Pemilik').'.');
    }

    private function logoutSession(Request $request): void
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Anda telah keluar.');
    }
}
