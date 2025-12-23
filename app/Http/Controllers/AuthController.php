<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // Menampilkan Form Register
    public function showRegister()
    {
        return view('auth.register');
    }

    // Proses Register
    public function registerProcess(Request $request)
    {
        // 1. Validasi Input sesuai 'name' di HTML kamu
        $request->validate([
            'nama'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'nohp'     => 'required|numeric',
            'password' => 'required|min:6|confirmed' // 'confirmed' akan otomatis cek input password_confirmation
        ]);

        // 2. Simpan ke Database
        User::create([
            'name'     => $request->nama,    // Input 'nama' masuk ke kolom 'name'
            'email'    => $request->email,
            'nohp'     => $request->nohp,
            'password' => Hash::make($request->password),
        ]);

        // 3. Redirect ke halaman login dengan pesan sukses
        return redirect('/login')->with('success', 'Registration successful! Please login.');
    }

    // Menampilkan Form Login (Persiapan)
    public function showLogin()
    {
        return view('auth.login');
    }

    public function loginProcess(Request $request)
    {
        // 1. Validasi
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        // 2. Cek kecocokan data (Email & Password)
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            
            // Redirect ke halaman utama dengan pesan sukses
            return redirect()->intended('/')->with('success', 'Welcome back!');
        }

        // 3. Kalau gagal
        return back()->with('error', 'Login failed! Please check your credentials.');
    }

    // TAMBAHKAN INI UNTUK LOGOUT
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }
}