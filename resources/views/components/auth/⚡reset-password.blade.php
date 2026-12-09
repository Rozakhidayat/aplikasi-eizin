<?php

use Livewire\Component;
use Livewire\Attributes\Layout;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;



new #[Layout('layouts.guest')] class extends Component
{
    public string $token = '';
    public string $email = '';
    public string $password = '';
    public string $password_confirmation = '';
    public bool $success = false;

    public function mount(string $token)
    {
        $this->token = $token;
        $this->email = (string) request()->query('email', '');
    }

        public function resetPassword()
    {
        $this->validate([
            'email'    => 'required|email',
            'password' => 'required|min:8|confirmed',
        ], [
            'email.required'     => 'Email tidak boleh kosong',
            'email.email'        => 'Format email tidak valid',
            'password.required'  => 'Password baru tidak boleh kosong',
            'password.min'       => 'Password minimal 8 karakter',
            'password.confirmed' => 'Konfirmasi password tidak sama',
        ]);
 
        $status = Password::reset(
            [
                'email'                 => $this->email,
                'password'              => $this->password,
                'password_confirmation' => $this->password_confirmation,
                'token'                 => $this->token,
            ],
            function ($user) {
                $user->forceFill([
                    'password'       => Hash::make($this->password),
                    'remember_token' => Str::random(60),
                ])->save();
 
                event(new PasswordReset($user));
            }
        );
 
        if ($status === Password::PASSWORD_RESET) {
            $this->success = true;
            $this->reset('password', 'password_confirmation');
            return;
        }
 
        $this->addError('email', 'Link reset password tidak valid atau sudah kedaluwarsa. Silakan minta link baru.');
    }



};
?>

<div>
   <div>

 
    <div class="login-page">
        <div class="login-card">
 
            {{-- Panel kiri --}}
            <div class="login-left">
                <h1>PASSWORD BARU</h1>
                <h2>E-Izin</h2>
                <p>Buat password baru untuk akun Anda. Gunakan kombinasi yang kuat dan mudah Anda ingat.</p>
                <span class="circle circle-a"></span>
                <span class="circle circle-b"></span>
            </div>
 
            {{-- Panel kanan --}}
            <div class="login-right" x-data="{ show1: false, show2: false }">
                <div class="brand-mini">
                    <img src="{{ asset('assets/img/logo-sma.png') }}" alt="">
                    <span class="fs-5">E-IZIN</span>
                </div>
 
                <div class="login-title">Reset Password</div>
 
                @if ($success)
 
                <div class="login-sub">Password Anda berhasil diperbarui.</div>
 
                <div class="alert-success-box">
                    Password berhasil diubah. Silakan login menggunakan password baru Anda.
                </div>
 
                <a href="/login" class="btn-signin">Login Sekarang</a>
 
                @else
 
                <div class="login-sub">Masukkan password baru untuk akun Anda.</div>
 
                <form wire:submit.prevent="resetPassword" novalidate>
 
                    {{-- Email --}}
                    <div class="field">
                        <div class="field-box @error('email') has-error @enderror">
                            <i class="bi bi-envelope-fill"></i>
                            <input type="email" id="email" wire:model="email" placeholder="Email" readonly>
                        </div>
                        @error('email')
                        <div class="field-error">{{ $message }}</div>
                        @enderror
                    </div>
 
                    {{-- Password baru --}}
                    <div class="field">
                        <div class="field-box @error('password') has-error @enderror">
                            <i class="bi bi-lock-fill"></i>
                            <input :type="show1 ? 'text' : 'password'" id="password" wire:model.lazy="password"
                                placeholder="Password baru" autocomplete="new-password">
                            <button type="button" class="toggle-pass" @click="show1 = !show1"
                                x-text="show1 ? 'HIDE' : 'SHOW'">SHOW</button>
                        </div>
                        @error('password')
                        <div class="field-error">{{ $message }}</div>
                        @enderror
                    </div>
 
                    {{-- Konfirmasi password --}}
                    <div class="field">
                        <div class="field-box">
                            <i class="bi bi-shield-lock-fill"></i>
                            <input :type="show2 ? 'text' : 'password'" id="password_confirmation"
                                wire:model.lazy="password_confirmation" placeholder="Konfirmasi password baru"
                                autocomplete="new-password">
                            <button type="button" class="toggle-pass" @click="show2 = !show2"
                                x-text="show2 ? 'HIDE' : 'SHOW'">SHOW</button>
                        </div>
                    </div>
 
                    <button type="submit" class="btn-signin" wire:loading.attr="disabled">
                        <span wire:loading wire:target="resetPassword" class="spinner-border spinner-border-sm"
                            role="status" aria-hidden="true"></span>
                        Simpan Password Baru
                    </button>
 
                    <div class="divider">or</div>
 
                    <a href="/login" class="btn-outline-home">Back to login</a>
                </form>
 
                @endif
            </div>
        </div>
    </div>
</div>
</div>