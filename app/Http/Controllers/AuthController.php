<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function loginView(){
        return view('auth.login');
    }

    public function registerView(){
        return view('auth.register');
    }

    public function login(Request $request){
        // Validasi input
        $request->validate([
            'username' => 'required',
            'password' => 'required'
        ]);

        // Cek apakah username ada
        $user = User::where('username', $request->username)->first();

        if (!$user) {
            return back()->with('error', 'Username not found')->withInput();
        }

        // Cek apakah password cocok
        if (!Hash::check($request->password, $user->password)) {
            return back()->with('error', 'Incorrect password')->withInput();
        }

        // Kalau username & password benar akan login
        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('home');
    }

    public function register(Request $request){
        // VALIDASI
        $request->validate([
            'username' => 'required|min:3|max:20|unique:users,username',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|min:8|confirmed',
        ]);

        // SIMPAN USER
        User::create([
            'username' => $request->username,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
        ]);

        // REDIRECT KE LOGIN
        return redirect()->route('login')->with('registered', 'Registration successful! Please login.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
