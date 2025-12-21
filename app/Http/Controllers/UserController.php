<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class UserController extends Controller
{
   public function register(Request $request)
{
    $credentials = $request->validate([
        'email' => 'required|email|unique:users,email',
        'password' => [
            'required',
            'confirmed',
            Password::min(8)->letters()->mixedCase()->numbers()->symbols()->uncompromised(),
        ]
    ]);

        $credentials['password'] = Hash::make($credentials['password']);
        User::create($credentials);

        return redirect()->route('login');
    }

  


public function login(Request $request)
{
    $credentials = $request->validate([
        'email' => 'required|email',
        'password' => 'required',
    ]);

    if (Auth::attempt($credentials)) {
        $request->session()->regenerate();
        return redirect()->route('dashboard');
    }

    return redirect()->route('login')->withErrors([
        'email' => 'Invalid email or password.',
    ]);
}

public function logout(Request $request)
{
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect()->route('login');


}
}