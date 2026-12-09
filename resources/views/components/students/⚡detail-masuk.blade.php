<?php

use Livewire\Component;
use App\Models\IzinMasuk;
use Illuminate\Support\Facades\Auth;

new class extends Component
{
    //
    public IzinMasuk $izin;

    public function mount(IzinMasuk $izin)
    {
        abort_unless($izin->user_id === Auth::id(), 403);

        $this->izin = $izin;
    }
};
?>

<div>
    <div class="container py-4">
        <div class="row justify-content-center">
            <div class="col-lg-12 col-md-12">
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                    <div class="card-body p-4 p-md-5">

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
                                    width="200" height="200"
                                    class="img-fluid border p-2 rounded-3 bg-white shadow-sm mx-auto">
                            </div>
                            <a wire:navigate href="{{ route('siswa/history-masuk') }}" class="btn btn-danger rounded-3 px-4 py-2 shadow-sm">
                                Kembali
                            </a>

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
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>