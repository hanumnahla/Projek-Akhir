<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // Login Admin dan Panitia
    public function showLogin()
    {
        if (Auth::check()) {
            return $this->redirectByRole(Auth::user()->role);
        }

        return view('admin.auth.login');
    }

    // Login Peserta
    public function showLoginPeserta()
    {
        if (Auth::check()) {
            return $this->redirectByRole(Auth::user()->role);
        }

        return view('landing.auth.login');
    }

    // Proses login semua role
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (!Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()
                ->withErrors([
                    'login' => 'Email atau password tidak sesuai.',
                ])
                ->onlyInput('email');
        }

        $request->session()->regenerate();

        $user = Auth::user();

        if ($user->account_status !== 'Aktif') {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')
                ->withErrors([
                    'login' => 'Akun Anda sedang nonaktif. Silakan hubungi Admin.',
                ]);
        }

        if (!in_array($user->role, ['Admin', 'Panitia', 'Peserta'])) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')
                ->withErrors([
                    'login' => 'Role akun tidak memiliki akses.',
                ]);
        }

        return $this->redirectByRole($user->role);
    }

    private function redirectByRole(string $role)
    {
        return match ($role) {
            'Admin' => redirect()->route('admin.dashboard'),
            'Panitia' => redirect()->route('panitia.dashboard'),
            'Peserta' => redirect()->route('peserta.landing'),
            default => abort(403),
        };
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('landing');
    }
}
