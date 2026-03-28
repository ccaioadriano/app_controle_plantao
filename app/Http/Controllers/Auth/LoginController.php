<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class LoginController extends Controller
{
    public function showLoginForm(): View
    {
        return view('auth.login');
    }

    public function login(LoginRequest $request): RedirectResponse
    {
        $credentials = [
            'email' => $request->email,
            'password' => $request->senha,
        ];

        if (! Auth::attempt($credentials, $request->boolean('lembrar'))) {
            return back()
                ->withInput($request->only('email', 'lembrar'))
                ->with('erro', 'E-mail ou senha incorretos.');
        }

        $request->session()->regenerate();

        return redirect()->route('calendario');
    }

    public function logout(): RedirectResponse
    {
        Auth::logout();
        session()->invalidate();
        session()->regenerateToken();

        return redirect()->route('login');
    }
}
