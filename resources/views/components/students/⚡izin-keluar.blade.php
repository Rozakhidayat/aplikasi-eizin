<?php

use Livewire\Component;
use App\Models\IzinKeluar;
use Illuminate\Support\Facades\Auth;

new class extends Component
{
    public $name = '';
    public $kelas = '';
    public $alasan = '';

    public function mount()
    {
        $user = Auth::user();

        if ($user) {
            $this->name = $user->name;
            $this->kelas = $user->kelas;
        }
    }

    public function resetAlasan()
    {
        $this->reset('alasan');
    }

    public function save()
    {
        $this->validate([
            'alasan' => 'required|string|max:1000|min:5',
        ], [
            'alasan.required' => 'Alasan izin wajib diisi.',
            'alasan.min' => 'Alasan izin minimal 5 karakter.',
            'alasan.max' => 'Alasan maksimal 1000 karakter.',
        ]);
        IzinKeluar::create([
            'user_id' => Auth::id(),
            'alasan' => $this->alasan,
            'status' => 'pending',
        ]);

        $this->reset('alasan');

        $this->dispatch(
            'success',
            message: 'Pengajuan izin keluar berhasil dibuat!'
        );
        return $this->redirect(route('siswa/history-keluar'), navigate:true);
    }
};
?>

<div>
    <div class="row justify-content-center">
        <div class="col-lg-12 col-md-12">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <div class="card-body p-4 p-md-5">

                    
                    {{-- TAMPILAN FORM --}}
                    <div class="d-flex align-items-center justify-content-between mb-4">
                        <div>
                            <p class="text-primary fw-semibold mb-1 text-uppercase">Form Izin Keluar</p>
                        </div>
                    </div>

                    <form wire:submit="save" class="row g-3">
                        <div class="col-12">
                            <label for="namaSiswa" class="form-label fw-medium">Nama Siswa</label>
                            <input wire:model="name" type="text" class="form-control rounded-3 bg-light" id="namaSiswa"
                                readonly>
                        </div>

                        <div class="col-12">
                            <label for="kelasSiswa" class="form-label fw-medium">Kelas</label>
                            <input wire:model="kelas" type="text" class="form-control rounded-3 bg-light"
                                id="kelasSiswa" readonly>
                        </div>

                        <div class="col-12">
                            <label for="alasanIzin" class="form-label fw-medium">Alasan Izin Keluar</label>
                            <textarea wire:model="alasan" id="alasanIzin" class="form-control rounded-3" rows="5"
                                placeholder="Tuliskan alasan izin Anda..."></textarea>
                            @error('alasan')
                            <div class="invalid-feedback d-block">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>

                        <div class="col-12 d-flex justify-content-end gap-2 mt-4">
                            <button type="button" wire:click="resetAlasan"
                                class="btn btn-outline-secondary px-4 rounded-3">Reset</button>
                            <button type="submit" class="btn btn-primary px-4 rounded-3">
                                <span wire:loading.remove wire:target="save">Kirim</span>
                                <span wire:loading wire:target="save">Mengirim...</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>