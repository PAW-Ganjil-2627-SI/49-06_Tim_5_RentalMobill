<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        // Akun 1: Admin (Bisa semua: Lihat, Tambah, Ubah, Hapus)
        if ($request->username === 'rayhan' && $request->password === '102022500331') {
            session([
                'is_logged_in' => true,
                'user' => $request->username,
                'role' => 'admin'
            ]);
            return redirect()->route('drivers.index')->with('success', 'Berhasil login sebagai Admin!');
        }

        // Akun 2: Petugas/Staff (Hanya Lihat, Tambah, Ubah. Tidak bisa Hapus)
        if ($request->username === 'petugas' && $request->password === '12345') {
            session([
                'is_logged_in' => true,
                'user' => $request->username,
                'role' => 'petugas'
            ]);
            return redirect()->route('drivers.index')->with('success', 'Berhasil login sebagai Petugas!');
        }

        return back()->with('error', 'Username atau password salah!');
    }

    public function logout()
    {
        session()->forget(['is_logged_in', 'user', 'role']);
        return redirect()->route('login')->with('success', 'Anda telah berhasil keluar.');
    }
}