<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // Tampilkan form login
    public function showLoginForm()
    {
        return view('admin.login');
    }

    // Proses login admin
   public function loginAdmin(Request $request)
{
    $credentials = $request->validate([
        'email' => ['required', 'email'],
        'password' => ['required'],
    ]);

    if (Auth::attempt($credentials)) {
        if (!Auth::user()?->is_admin) {
            Auth::logout();

            return back()
                ->withErrors(['login_error' => 'Akun ini tidak memiliki akses admin.'])
                ->withInput();
        }

        $request->session()->regenerate();
        return redirect()->route('admin.dashboard')->with('success', 'Berhasil login!');
    }

    // Jika gagal login
    return back()
        ->withErrors(['login_error' => 'Email atau password salah!'])
        ->withInput();
}


    // Logout admin
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login');
    }
}
