<?php

namespace App\Http\Controllers;

use App\Models\Pengguna;
use App\Models\Preferensi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // HALAMAN REGISTER PENGGUNA
    public function showRegister()
    {
        return view('auth.register');
    }

    // PROSES REGISTER PENGGUNA
    public function register(Request $request)
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:pengguna,email'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ], [
            'nama.required' => 'Nama wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah terdaftar.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak sesuai.',
        ]);

        Pengguna::create([
            'nama' => $validated['nama'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => 'pengguna',
        ]);

        return redirect()->route('login')
            ->with('success', 'Pendaftaran berhasil! Silakan login.');
    }

    // HALAMAN LOGIN PENGGUNA
    public function showLogin()
    {
        return view('auth.login');
    }

    // PROSES LOGIN PENGGUNA
    // PROSES LOGIN PENGGUNA
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'password.required' => 'Password wajib diisi.',
        ]);

        if (Auth::attempt([
            'email' => $credentials['email'],
            'password' => $credentials['password'],
            'role' => 'pengguna',
        ])) {
            $request->session()->regenerate();

            $pengguna = Auth::user();

            // Periksa apakah pengguna sudah pernah memilih preferensi
            $pernahMemilihPreferensi = Preferensi::where(
                'id_pengguna',
                $pengguna->id_pengguna
            )->exists();

            if ($pernahMemilihPreferensi) {
                // Jika sudah pernah memilih, langsung ke dashboard
                return redirect()->route('dashboard.rekomendasi');
            }

            // Jika belum pernah memilih, arahkan ke halaman preferensi
            return redirect()->route('preferensi.index');
        }

        return back()
            ->withErrors([
                'email' => 'Email atau password pengguna salah.',
            ])
            ->onlyInput('email');
    }

    // HALAMAN LOGIN ADMIN
    public function showAdminLogin()
    {
        return view('auth.admin-login');
    }

    // PROSES LOGIN ADMIN
    public function loginAdmin(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'password.required' => 'Password wajib diisi.',
        ]);

        if (Auth::attempt([
            'email' => $credentials['email'],
            'password' => $credentials['password'],
            'role' => 'admin',
        ])) {
            $request->session()->regenerate();

            return redirect()->route('admin.dashboard');
        }

        return back()
            ->withErrors([
                'email' => 'Email atau password admin salah.',
            ])
            ->onlyInput('email');
    }

    // LOGOUT
    public function logout(Request $request)
    {
        $user = Auth::user();

        $routeLogin = ($user && $user->isAdmin())
            ? 'admin.login'
            : 'login';

        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route($routeLogin)
            ->with('success', 'Anda telah logout.');
    }
}
