<?php

namespace App\Livewire\Auth;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Livewire\Attributes\Rule;
use Livewire\Component;

class Registro extends Component
{
    #[Rule('required|string|max:255')]
    public string $nome = '';

    #[Rule('required|email|unique:users,email')]
    public string $email = '';

    #[Rule('required|min:8|confirmed')]
    public string $senha = '';

    public string $senha_confirmation = '';

    public function registrar(): void
    {
        $this->validate();

        $usuario = User::create([
            'name' => $this->nome,
            'email' => $this->email,
            'password' => Hash::make($this->senha),
        ]);

        Auth::login($usuario);

        session()->regenerate();

        $this->redirect(route('calendario'), navigate: true);
    }

    public function render()
    {
        return view('livewire.auth.registro')
            ->layout('components.layouts.auth');
    }
}
