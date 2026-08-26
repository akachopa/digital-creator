<?php

namespace App\Livewire\Auth;

use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.guest')]
#[Title('Masuk')]
class Login extends Component
{
    public string $email = 'robbi@aicompany.test';

    public string $password = 'password';

    public bool $remember = true;

    public function login(): void
    {
        $this->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (! Auth::attempt($this->only('email', 'password'), $this->remember)) {
            $this->addError('email', 'Email atau password tidak sesuai.');

            return;
        }

        session()->regenerate();
        Auth::user()->forceFill(['last_login_at' => now()])->save();

        $this->redirectRoute('dashboard', navigate: true);
    }

    public function render()
    {
        return view('livewire.auth.login');
    }
}
