<?php

use Livewire\Component;
use Livewire\Attributes\Layout;
use Illuminate\Support\Facades\Password;

new #[Layout('layouts.guest')]  class extends Component
{
    public string $email = '';
    public string $status = '';

    public function sendResetLink()
    {
        $this->validate([
            'email' => 'required|email',
        ], [
            'email.required' => 'Email tidak boleh kosong',
            'email.email'    => 'Format email tidak valid',
        ]);

        $this->status = '';

        $result = Password::sendResetLink(['email' => $this->email]);

        if ($result === Password::RESET_LINK_SENT) {
            $this->status = 'Link reset password sudah dikirim ke email Anda. Silakan cek inbox atau folder spam.';
            $this->reset('email');
            return;
        }

        if ($result === Password::RESET_THROTTLED) {
            $this->addError('email', 'Terlalu banyak percobaan. Silakan coba lagi beberapa saat lagi.');
            return;
        }

        $this->addError('email', 'Email tidak terdaftar di sistem kami.');
    }

};
?>

<div>
    <div>

        <div class="login-page">
            <div class="login-card">

                {{-- Panel kiri --}}
                <div class="login-left">
                    <h1>LUPA PASSWORD?</h1>
                    <h2>E-Izin</h2>
                    <p>Tenang, masukkan email akun Anda dan kami akan mengirimkan link untuk mengatur ulang password.
                    </p>
                    <span class="circle circle-a"></span>
                    <span class="circle circle-b"></span>
                </div>

                {{-- Panel kanan --}}
                <div class="login-right">
                    <div class="brand-mini">
                        <img src="{{ asset('assets/img/logo-sma.png') }}" alt="">
                        <span class="fs-5">E-IZIN</span>
                    </div>

                    <div class="login-title">Forgot Password</div>
                    <div class="login-sub">Masukkan email yang terdaftar. Link reset password akan dikirim ke email
                        tersebut.
                    </div>

                    @if ($status)
                    <div class="alert-success-box">{{ $status }}</div>
                    @endif

                    <form wire:submit.prevent="sendResetLink" novalidate>

                        {{-- Email --}}
                        <div class="field">
                            <div class="field-box @error('email') has-error @enderror">
                                <i class="bi bi-envelope-fill"></i>
                                <input type="email" id="email" wire:model.lazy="email" placeholder="Email"
                                    autocomplete="email">
                            </div>
                            @error('email')
                            <div class="field-error">{{ $message }}</div>
                            @enderror
                        </div>

                        <button type="submit" class="btn-signin" wire:loading.attr="disabled">
                            <span wire:loading wire:target="sendResetLink" class="spinner-border spinner-border-sm"
                                role="status" aria-hidden="true"></span>
                            Kirim Link Reset
                        </button>

                        <div class="divider">or</div>

                        <a href="/login" class="btn-outline-home">Back to login</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>