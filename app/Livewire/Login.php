<?php

namespace App\Livewire;

use Illuminate\Support\Facades\Session;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Validate;
use Livewire\Component;

#[layout('components.layouts.auth.auth')]
class Login extends Component
{
    #[Validate('required|string|email')]
    public $email;
    #[Validate('required|string|min:8')]
    public $password;
    public bool $remember = false;


    public function login()
    {
        if (!auth()->attempt(['email' => $this->email, 'password' => $this->password, 'is_admin' => true], $this->remember)) {
            throw ValidationException::withMessages([
                'email' => __('auth.failed'),
            ]);
        }
        Session::regenerate();
        $this->redirect(route('admin.dashboard', absolute: false), navigate: true);
    }

    public function render()
    {
        return view('livewire.login');
    }
}
