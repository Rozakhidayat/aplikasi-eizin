<?php

use Livewire\Component;
use Livewire\Attributes\Layout;
use Illuminate\Support\Facades\Auth;

new #[Layout('layouts.guest')] class extends Component
{
    public string $email = '';
    public string $password = '';
    public bool $remember = false;

    /**
     * login
     *
     * @return void
     */
    public function login()
    {
        $this->validate([
            'email'     => 'required|email',
            'password'  => 'required'
        ],
        [
            'email.required' => 'Email tidak boleh kosong',
            'password.required' => 'Password tidak boleh kosong',
            'email.email' => 'Format email tidak valid'
        ]
        );

        if (Auth::attempt(['email' => $this->email, 'password' => $this->password], $this->remember)) {
            request()->session()->regenerate();
            $user = Auth::user();

            if ($user->role->name === 'Admin') {
                return redirect()->route('admin/dashboard');
            }

            if ($user->role->name === 'Siswa') {
                return redirect()->route('siswa/dashboard');
            }

            if ($user->role->name === 'Workstation') {
                return redirect()->route('dashboard/workstation');
            }

            if ($user->role->name === 'Guru') {
                return redirect()->route('guru/dashboard');
            }
        } else {
            $this->addError('email', 'Email atau Password Anda salah!');
        }
    }
};
?>

<div>

    <div class="login-page">
        <div class="login-card">

            {{-- Panel kiri --}}
            <div class="login-left">
                <h1>WELCOME</h1>
                <h2>E-Izin</h2>
                <p>Silakan masuk menggunakan akun Anda untuk mengakses layanan E-Izin.</p>
                <span class="circle circle-a"></span>
                <span class="circle circle-b"></span>
            </div>

            {{-- Panel kanan --}}
            <div class="login-right" x-data="{ show: false }">
                <div class="brand-mini">
                    <img src="{{ asset('assets/img/logo-sma.png') }}" alt="">
                    <span class="fs-5">E-IZIN</span>
                </div>

                <div class="login-title">Sign in</div>
                <div class="login-sub">Masukkan email dan password Anda untuk login</div>

                <form wire:submit.prevent="login" novalidate>

                    {{-- Email --}}
                    <div class="field">
                        <div class="field-box @error('email') has-error @enderror">
                            <i class="bi bi-person-fill"></i>
                            <input type="email" id="email" wire:model.lazy="email" placeholder="Email"
                                autocomplete="email">
                        </div>
                        @error('email')
                        <div class="field-error">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Password --}}
                    <div class="field">
                        <div class="field-box @error('password') has-error @enderror">
                            <i class="bi bi-lock-fill"></i>
                            <input :type="show ? 'text' : 'password'" id="password" wire:model.lazy="password"
                                placeholder="Password" autocomplete="current-password">
                            <button type="button" class="toggle-pass" @click="show = !show"
                                x-text="show ? 'HIDE' : 'SHOW'">SHOW</button>
                        </div>
                        @error('password')
                        <div class="field-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="login-options">
                        <label>
                        </label>
                        <a href="{{ route('password.request') }}">Forgot Password?</a>
                    </div>

                    <button type="submit" class="btn-signin" wire:loading.attr="disabled">
                        <span wire:loading wire:target="login" class="spinner-border spinner-border-sm" role="status"
                            aria-hidden="true"></span>
                        Sign in
                    </button>

                    <div class="divider">or</div>

                    <a href="/" class="btn-outline-home">Back to home</a>
                </form>
            </div>
        </div>
    </div>
</div>