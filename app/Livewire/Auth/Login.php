<?php

namespace App\Livewire\Auth;

use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Rule;
use Livewire\Component;

class Login extends Component
{
    #[Rule('required|email')]
    public string $email = '';

    #[Rule('required|min:8')]
    public string $senha = '';

    public bool $lembrar = false;

    public string $erro = '';

    public function autenticar(): void
    {
        $this->validate();

        if (!Auth::attempt(['email' => $this->email, 'password' => $this->senha], $this->lembrar)) {
            $this->erro = 'E-mail ou senha incorretos.';
            return;
        }

        session()->regenerate();

        $this->redirect(route('calendario'), navigate: true);
    }

    public function render()
    {
        return view('livewire.auth.login')
            ->layout('components.layouts.auth');
    }
}
