<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $request->validate([
            'login' => 'required|alpha_num|min:5|unique:users,login',
            'fio' => 'required',
            'email' => 'required|email',
            'password' => 'required|min:6|confirmed',
        ]);

        $user = User::create([...$request->except('password_confirmation'), 'password' => Hash::make($request->password)]);
        Auth::login($user);
        return redirect('/home');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate(['login' => 'required', 'password' => 'required']);
        if (Auth::attempt($credentials)) return redirect('/home');
        return back()->withErrors(['login' => 'Неверный логин и пароль']);
    }

    public function logout()
    {
        Auth::logout();
        return redirect('/login');
    }
}
