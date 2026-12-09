<?php

use App\Models\Role;
use Livewire\Component;
use Livewire\Attributes\On;
use App\Livewire\Forms\UserForm;
use Livewire\Attributes\Computed;

new class extends Component
{
    public bool $showModal = false;

    public UserForm $form;

    #[On('openModalCreate')]
    public function openModal()
    {
        $this->form->reset();
        $this->resetValidation();

        $this->showModal = true;
    }

    public function closeModal()
    {
        $this->showModal = false;
    }

    public function ubahRole($roleId)
    {
        $this->form->role_id = $roleId;

        $namaRole = $this->roles[$roleId] ?? null;

        if ($namaRole === 'Siswa') {
            $this->form->kelas = '';
        } else {
            $this->form->kelas = '-';
        }
    }

    #[Computed()]
    public function roles()
    {
        return Role::pluck('name', 'id');
    }

    public function save()
    {
        $namaRole = $this->roles[$this->form->role_id] ?? null;

        if ($namaRole !== 'Siswa') {
            $this->form->kelas = '-';
        }

        $this->form->store();

        $this->dispatch('success', message: 'Data berhasil ditambahkan!');
        $this->dispatch('createdUser');

        $this->closeModal();
    }
};
?>

<div>
    @if ($showModal)
    <div wire:key="modal-tambah-user" class="modal d-block" tabindex="-1" wire:keydown.escape.window="closeModal">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content shadow border-0">

                {{-- Header --}}
                <div class="modal-header">
                    <div>
                        <h5 class="modal-title fw-semibold">Tambah User</h5>
                        <small class="text-muted">Lengkapi informasi pengguna berikut.</small>
                    </div>

                    <button type="button" class="btn-close" wire:click="closeModal">
                    </button>
                </div>

                {{-- Body --}}
                <div class="modal-body">

                    {{-- Nama --}}
                    <div class="mb-3">
                        <label class="form-label fw-medium">Nama</label>

                        <input type="text" class="form-control @error('form.name') is-invalid @enderror"
                            placeholder="Masukkan nama" wire:model="form.name">

                        @error('form.name')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                        @enderror
                    </div>

                    {{-- Role --}}
                    <div class="mb-3">
                        <label class="form-label fw-medium">Role</label>

                        <select wire:change="ubahRole($event.target.value)"
                            class="form-select @error('form.role_id') is-invalid @enderror">
                            <option value="">Pilih Role</option>

                            @foreach ($this->roles as $id => $name)
                            <option value="{{ $id }}">
                                {{ $name }}
                            </option>
                            @endforeach
                        </select>

                        @error('form.role_id')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                        @enderror
                    </div>

                    {{-- Kelas --}}
                    @if (($this->roles[$form->role_id] ?? null) === 'Siswa')
                    <div class="mb-3">
                        <label class="form-label fw-medium">Kelas</label>

                        <input type="text" class="form-control @error('form.kelas') is-invalid @enderror"
                            placeholder="Masukkan kelas" wire:model="form.kelas">

                        @error('form.kelas')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                        @enderror
                    </div>
                    @endif

                    {{-- Email --}}
                    <div class="mb-3">
                        <label class="form-label fw-medium">Email</label>

                        <input type="email" class="form-control @error('form.email') is-invalid @enderror"
                            placeholder="Masukkan email" wire:model="form.email">

                        @error('form.email')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                        @enderror
                    </div>

                    {{-- Password --}}
                    <div class="mb-3">
                        <label class="form-label fw-medium">Password</label>

                        <input type="password" class="form-control @error('form.password') is-invalid @enderror"
                            placeholder="Masukkan password" wire:model="form.password">

                        @error('form.password')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                        @enderror
                    </div>

                    {{-- Konfirmasi Password --}}
                    <div class="mb-2">
                        <label class="form-label fw-medium">Konfirmasi Password</label>

                        <input type="password"
                            class="form-control @error('form.password_confirmation') is-invalid @enderror"
                            placeholder="Konfirmasi password" wire:model="form.password_confirmation">

                        @error('form.password_confirmation')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                        @enderror
                    </div>

                </div>

                {{-- Footer --}}
                <div class="modal-footer">
                    <button type="button" class="btn btn-light border" wire:click="closeModal">
                        Batal
                    </button>

                    <button type="button" class="btn btn-primary" wire:click="save" wire:loading.attr="disabled"
                        wire:target="save">

                        <span wire:loading.remove wire:target="save">
                            <i class="bi bi-check-lg me-1"></i>
                            Simpan
                        </span>

                        <span wire:loading wire:target="save">
                            <span class="spinner-border spinner-border-sm me-1"></span>
                            Menyimpan...
                        </span>
                    </button>
                </div>

            </div>
        </div>
    </div>

    {{-- Backdrop --}}
    <div class="modal-backdrop fade show"></div>
    @endif
</div>