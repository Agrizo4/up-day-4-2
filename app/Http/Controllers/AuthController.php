<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController
{
    public function register(Request $request)
    {
        $data = $request->validate([
            'login' => ['required', 'string', 'min:6', 'max:255', 'regex:/^[A-Za-z0-9]+$/', 'unique:users,login'],
            'password' => ['required', 'string', 'min:8', 'max:72'],
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:30', 'regex:/^\+?[0-9()\s-]{7,30}$/', 'regex:/^(?:\D*\d){7,15}\D*$/'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
        ]);

        if (strcasecmp($data['login'], 'Admin26') === 0) {
            return back()->withErrors(['login' => 'Этот логин занят.'])->withInput($request->except('password'));
        }

        User::create($data);

        return redirect()->route('login')->with('success', 'Регистрация выполнена. Войдите в систему.');
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'login' => ['required', 'string', 'max:255'],
            'password' => ['required', 'string', 'max:72'],
        ]);

        if (strlen($data['password']) > 72 || str_contains($data['password'], "\0") || !Auth::attempt($data)) {
            return back()->withErrors(['login' => 'Неверный логин или пароль.'])->onlyInput('login');
        }

        $request->session()->regenerate();

        return redirect()->route('home');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
