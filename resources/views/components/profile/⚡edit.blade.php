<?php

use Livewire\Component;
use App\Livewire\Forms\UserForm;
use Illuminate\Support\Facades\Auth;

new class extends Component
{
    public UserForm $form;

    public function mount()
    {
        $user = Auth::user();
        $this->form->setData($user);
    }

    public function save()
    {
        $this->form->update();

        $this->dispatch('success', message: 'Data berhasil diubah!');
        $this->dispatch('updatedProfileUser');
        return $this->redirect('/profile', navigate: true);

    }
};
?>

<div>
    <!-- Profile Edit Form -->
    <form>

        <div class="row mb-3">
            <label for="fullName" class="col-md-4 col-lg-3 col-form-label">Nama</label>
            <div class="col-md-8 col-lg-9">
                <input type="text" class="form-control bg-light @error('form.name') is-invalid @enderror"
                    wire:model="form.name" readonly >
                @error('form.name')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
                @enderror
            </div>
        </div>
        @if (Auth::user()->role->name == 'Siswa')
        <div class="row mb-3">
            <label for="Kelas" class="col-md-4 col-lg-3 col-form-label">Kelas</label>
            <div class="col-md-8 col-lg-9">
                <input type="text" class="form-control bg-light @error('form.kelas') is-invalid @enderror"
                    wire:model="form.kelas" readonly>

                @error('form.kelas')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
                @enderror
            </div>
        </div>
        @endif


        <div class="row mb-3">
            <label for="about" class="col-md-4 col-lg-3 col-form-label">Email</label>
            <div class="col-md-8 col-lg-9">
                <input type="email" class="form-control @error('form.email') is-invalid @enderror"
                    wire:model="form.email">
                @error('form.email')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
                @enderror
            </div>
        </div>


        <div class="text-center">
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
    </form><!-- End Profile Edit Form -->
</div>