<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Korisnik;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function loginForm() {
        return view('auth.login');
    }

    public function login(Request $request) {
        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->intended('/');
        }

        return back()->withErrors([
            'email' => 'Pogrešni podaci za prijavu.',
        ]);
    }

    public function registerForm() {
        return view('auth.register');
    }

    public function register(Request $request) {
        // Opcionalna validacija
        $request->validate([
            'ime' => 'required|string|max:255',
            'email' => 'required|email|unique:korisnik,email',
            'lozinka' => 'required|string|confirmed|min:6',
        ]);

        Korisnik::create([
            'ime' => $request->ime,
            'prezime' => $request->prezime ?? '',
            'email' => $request->email,
            'lozinka' => Hash::make($request->lozinka),
        ]);

        return redirect()->route('login')->with('success', 'Registracija uspješna!');
    }

    public function logout(Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}
