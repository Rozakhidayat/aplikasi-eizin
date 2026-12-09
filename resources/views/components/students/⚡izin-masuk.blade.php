<?php

use Livewire\Component;
use App\Models\IzinMasuk;
use Illuminate\Support\Str;
use Livewire\Attributes\Computed;
use Illuminate\Support\Facades\Auth;

new class extends Component
{
    public $name = '';
    public $kelas = '';
    public $alasan = '';
    public $izinId = null;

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
            'alasan' => 'required|string|max:1000',
        ], [
            'alasan.required' => 'Alasan izin wajib diisi.',
            'alasan.max' => 'Alasan maksimal 1000 karakter.',
        ]);

        $izin = IzinMasuk::create([
            'user_id' => Auth::id(),
            'alasan' => $this->alasan,
            'tanggal_izin' => now()->toDateString(),
            'qr_token' => Str::random(64),
        ]);

        // Simpan ID pengajuan agar QR bisa ditampilkan
        $this->izinId = $izin->id;

        $this->reset('alasan');

        $this->dispatch(
            'success',
            message: 'Pengajuan izin berhasil dibuat!'
        );
    }

    #[Computed]
    public function izin()
    {
        if (!$this->izinId) {
            return null;
        }

        return IzinMasuk::where('id', $this->izinId)
            ->where('user_id', Auth::id())
            ->first();
    }
};
?>

<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-lg-12 col-md-12">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <div class="card-body p-4 p-md-5">

                    {{-- Cek apakah data izin sudah ada atau belum --}}
                    @if (!$this->izin)
                    {{-- TAMPILAN FORM --}}
                    <div class="d-flex align-items-center justify-content-between mb-4">
                        <div>
                            <p class="text-primary fw-semibold mb-1 text-uppercase">Form Izin Masuk (Terlambat)</p>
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
                            <label for="alasanIzin" class="form-label fw-medium">Alasan</label>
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
                    @else
                    {{-- TAMPILAN CARD QR CODE --}}
                    <div class="text-center py-3">
                        <div class="mb-3">
                            <span class="badge bg-success px-3 py-2 fs-6">
                                QR Code Izin Masuk
                            </span>
                        </div>

                        <p class="text-muted">
                            Tunjukkan scan QR kepada workstation untuk cetak surat izin
                        </p>

                        <div class="my-4">
                            <img src="{{ route('siswa.izin-masuk.qr', $this->izin->id) }}" alt="QR Code Izin Masuk"
                                width="200" height="200" class="img-fluid border p-2 rounded-3 bg-white shadow-sm mx-auto">
                        </div>

                        {{-- <div class="mt-3">
                            <h6 class="fw-bold mb-1">{{ $this->izin->user->name }}</h6>

                            <p class="text-muted mb-1">
                                {{ $this->izin->user->kelas }}
                            </p>

                            <p class="mb-0 text-secondary small">
                                {{ optional($this->izin->tanggal_izin)->translatedFormat('d F Y') }}
                            </p>
                        </div> --}}
                    </div>
                    @endif

                </div>
            </div>
        </div>
    </div>
</div>