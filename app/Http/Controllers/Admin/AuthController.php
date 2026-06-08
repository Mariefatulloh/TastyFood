<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    /**
     * Menampilkan halaman login
     */
    public function showLoginForm()
    {
        // Jika sudah login, redirect ke dashboard
        if (Auth::check()) {
            return redirect()->route('admin.dashboard');
        }

        return view('admin.auth.login');
    }

    /**
     * Proses login
     */
    public function login(Request $request)
    {
        // Validasi input
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|min:6',
        ]);

        // Coba login
        if (Auth::attempt([
            'email' => $request->email,
            'password' => $request->password,
            'is_active' => true // Hanya user aktif yang bisa login
        ], $request->remember)) {

            // Regenerate session untuk keamanan
            $request->session()->regenerate();

            return redirect()->route('admin.dashboard')
                ->with('success', 'Login berhasil!');
        }

        return back()
            ->withInput()
            ->withErrors([
                'email' => 'Email atau password salah.',
            ]);
    }

    /**
     * Proses logout
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        // ✅ PERBAIKAN: Redirect ke halaman login admin yang benar
        return redirect()->route('admin.login') // PASTIKAN nama route ini benar
            ->with('success', 'Anda telah berhasil logout.');
    }
}
