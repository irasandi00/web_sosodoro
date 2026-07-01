<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin() {
        return view('auth.login');
    }

    public function showRegister() {
        return view('auth.register');
    }

    public function register(Request $request) {
        $request->validate([
            'username' => 'required|string|unique:users,username|max:255',
            'nip'      => 'required|string|unique:users,nip|max:255',
        ]);

        User::create([
            'username'  => $request->username,
            'nip'       => $request->nip,
            'password'  => Hash::make($request->nip), // Enkripsi NIP sebagai password
            'role'      => 'user',
            'is_active' => false,
        ]);

        return redirect()->route('login')->with('success', 'Registrasi berhasil! Silakan tunggu Admin melakukan ACC akun Anda.');
    }

    public function login(Request $request) {
        $credentials = $request->validate([
            'username' => 'required|string',
            'password' => 'required|string', // User mengetikkan NIP di form ini
        ]);

        if (Auth::attempt(['username' => $credentials['username'], 'password' => $credentials['password']])) {
            $user = Auth::user();

            // Cek apakah user sudah di-ACC (Kecuali Admin)
            if ($user->role === 'user' && !$user->is_active) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();
                return back()->with('error', 'Akun Anda belum disetujui oleh Admin.');
            }

            $request->session()->regenerate();

            // Arahkan berdasarkan role
            if ($user->role === 'admin') {
                Auth::logout();
                return back()->with('error', 'Gunakan halaman login khusus Admin.');
            }
            return redirect()->route('user.dashboard'); // Halaman beranda setelah login
        }

        return back()->with('error', 'Username atau NIP salah.');
    }

    public function logout(Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }

// --- FUNGSI TAMBAHAN UNTUK ADMIN ---

    public function showAdminLogin() {
        return view('auth.admin-login'); // Kita akan buat file view-nya setelah ini
    }

    public function adminLogin(Request $request) {
        $credentials = $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        if (Auth::attempt(['username' => $credentials['username'], 'password' => $credentials['password']])) {
            $user = Auth::user();

            // Pengecekan ketat: Pastikan yang login BENAR-BENAR Admin
            if ($user->role !== 'admin') {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();
                return back()->with('error', 'Akses ditolak. Anda bukan Admin.');
            }

            $request->session()->regenerate();
            return redirect()->route('admin.dashboard');
        }

        return back()->with('error', 'Username atau Password Admin salah.');
    }
}
