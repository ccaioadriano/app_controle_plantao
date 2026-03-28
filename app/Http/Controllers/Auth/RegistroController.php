<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\RegistroRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class RegistroController extends Controller
{
    public function showRegistrationForm(): View
    {
        return view('auth.registro');
    }

    public function registrar(RegistroRequest $request): RedirectResponse
    {
        $usuario = User::create([
            'name' => $request->nome,
            'email' => $request->email,
            'password' => Hash::make($request->senha),
        ]);

        Auth::login($usuario);
        $request->session()->regenerate();

        return redirect()->route('calendario');
    }
}
