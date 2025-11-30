<?php

namespace App\Http\Controllers\Web\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    /**
     * Tampilkan form login.
     */
    public function showLoginForm()
    {
        // User, Admin, Master semuanya login via form ini
        return view('auth.login');
    }

    /**
     * Proses login.
     */
    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required'
        ]);

        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials)) {

            $user = Auth::user();

            // Logic redirect berdasarkan role
            return $this->redirectByRole($user)->with('success', 'Login berhasil, selamat datang ' . Auth::user()->name . '!');;
        }

        return back()->withErrors([
            'email' => 'Email atau password salah'
        ]);
    }

    /**
     * Redirect berdasarkan role
     */
    private function redirectByRole($user)
    {
        if ($user->hasRole('admin')) {
            return redirect()->route('admin.dashboard')->with('success', 'Login berhasil, selamat datang ' . Auth::user()->name . '!');
        }

        if ($user->hasRole('master')) {
            return redirect()->route('master.dashboard')->with('success', 'Login berhasil, selamat datang ' . Auth::user()->name . '!');
        }

        // default: user biasa
        return redirect()->route('home')->with('success', 'Login berhasil, selamat datang ' . Auth::user()->name . '!');
    }

    /**
     * Logout.
     */
    public function logout()
    {
        Auth::logout();
        return redirect()->route('login')->with('success', 'Anda telah logout.');
    }
}
