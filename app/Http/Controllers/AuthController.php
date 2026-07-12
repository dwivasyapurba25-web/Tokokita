<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // 1. Menampilkan halaman form login
    public function showLoginForm() {
        return view('auth.login');
    }

    // 2. Memproses data dari form login (POST)
    public function authenticate(Request $request) {
        // Validasi input
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        // Auth::attempt() akan mengecek kecocokan email & password ke database
        if (Auth::attempt($credentials)) {
            // Jika berhasil, perbarui ID Session untuk keamanan
            $request->session()->regenerate();

            //Redirect  ke halaman yang ingin dituju (atau fallback ke /produk)
            return redirect('/produk')->with('success', 'Selamat Datang, Anda berhasil login!');
        }

        // Jika gagal login, kembali ke form dan beri pesan error
        return back()->withErrors([
            'email' => 'Email atau Password yang Anda masukkan salah.',
        ])->onlyInput('email'); // onlyInput menjaga agar email yang diketik tidak hilang
    }

    // 3. Memproses proses logout
    public function logout(Request $request) {
        Auth::logout(); // Hapus sesi Auth

        $request->session()->invalidate(); // Hancurkan semua data session
        $request->session()->regenerateToken(); // Buat ulang CSRF token

        return redirect('/login')->with('success', 'Anda telah berhasil logout.');
    }
}
