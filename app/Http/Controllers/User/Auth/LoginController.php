<?php

namespace App\Http\Controllers\User\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        return view('user.auth.login');
    }
    public function login(LoginRequest $loginRequest)
    {
        $credentails = $loginRequest->only('email', 'password');
        if (Auth::attempt($credentails)) {
            $loginRequest->session()->regenerate();
            return redirect()->intended('dashboard');
        }
        return back()->withErrors(['email', 'ایمیل یا رمزعبور اشتباه است'])->withInput($loginRequest->only('email'));
    }
    public function logout()
    {
        Auth::logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();
        return redirect()->route('home');
    }
}
