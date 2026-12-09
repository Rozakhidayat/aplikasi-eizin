<?php

use Livewire\Component;
use App\Models\IzinMasuk;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

new class extends Component
{
    public ?IzinMasuk $izin = null;

    public function cariIzin($token)
    {
        $this->resetErrorBag();

        $this->izin = IzinMasuk::with('user')
            ->where('qr_token', $token)
            ->first();

        if (!$this->izin) {
            $this->dispatch(
                'scan-error',
                message: 'QR Code tidak ditemukan!'
            );

            return;
        }

        if (!$this->izin->tanggal_izin->isToday()) {
            $this->izin = null;

            $this->dispatch(
                'scan-error',
                message: 'QR Code sudah kedaluwarsa!'
            );

            return;
        }

        if ($this->izin->scanned_at) {
            $this->izin = null;

            $this->dispatch(
                'scan-error',
                message: 'QR Code sudah pernah dipindai!'
            );

            return;
        }
    }

    public function konfirmasi()
    {
        if (!$this->izin) {
            return;
        }

        $berhasil = DB::transaction(function () {
            $izin = IzinMasuk::whereKey($this->izin->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($izin->scanned_at) {
                $this->izin = null;
                $this->dispatch(
                    'scan-error',
                    message: 'Izin sudah pernah diperiksa!'
                );
                return false;
            }

            if (!$izin->tanggal_izin->isToday()) {
                $this->dispatch(
                    'scan-error',
                    message: 'QR Code sudah kedaluwarsa!'
                );

                $this->izin = null;
                return false;
            }

            $izin->update([
                'scanned_by' => Auth::id(),
                'scanned_at' => now(),
            ]);

            return true;
        });

        if ($berhasil) {
            $this->izin->refresh();

            session()->flash(
                'success',
                'Pemeriksaan izin berhasil dikonfirmasi!'
            );
        }
    }

    public function resetScan()
    {
        $this->izin = null;
        $this->resetErrorBag();
        $this->dispatch('mulai-scanner');
    }
};
?>

<div>
    @assets
    <script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    @endassets

    <div class="container py-4">
        <div class="row justify-content-center">
            <div class="col-lg-7">

                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-body p-4">

                        <div class="text-center mb-4">
                            <i class="bi bi-qr-code-scan text-success" style="font-size: 45px;"></i>

                            <h4 class="fw-bold mt-2">
                                Pemeriksaan Izin Masuk
                            </h4>

                            <p class="text-muted">
                                Scan QR Code siswa untuk memeriksa izin masuk.
                            </p>
                        </div>

                        {{-- Pesan berhasil --}}
                        @if (session()->has('success'))
                        <div class="alert alert-success">
                            <i class="bi bi-check-circle me-2"></i>
                            {{ session('success') }}
                        </div>
                        @endif



                        {{-- Jika data izin belum ditemukan --}}
                        @if (!$izin)

                        <div id="reader" class="mx-auto" style="max-width: 450px;">
                        </div>

                        <div class="alert alert-info mt-3 mb-0">
                            <i class="bi bi-info-circle me-2"></i>
                            Arahkan kamera ke QR Code yang ditunjukkan siswa.
                        </div>

                        {{-- Jika data izin berhasil ditemukan --}}
                        @else

                        @if (!$izin->scanned_at)
                        <div class="alert alert-success">
                            <i class="bi bi-check-circle me-2"></i>
                            Data izin berhasil ditemukan.
                        </div>
                        @endif

                        <div class="border rounded-3 p-3 mb-3">

                            <h5 class="fw-bold text-center mb-3">
                                Informasi Siswa
                            </h5>

                            <div class="d-flex justify-content-center mb-3">
                                <img src="https://ui-avatars.com/api/?name={{ urlencode($izin->user->name) }}&background=0D8ABC&color=fff&size=50"
                                    alt="{{ $izin->user->name }}" class="rounded-circle">
                            </div>

                            <table class="table table-borderless mb-0">
                                <tr>
                                    <th width="35%">Nama</th>
                                    <td>{{ $izin->user->name }}</td>
                                </tr>
                                <tr>
                                    <th>Kelas</th>
                                    <td>{{ $izin->user->kelas }}</td>
                                </tr>
                                <tr>
                                    <th>Tanggal Izin</th>
                                    <td>{{ $izin->tanggal_izin->translatedFormat('j F Y') }}</td>
                                </tr>
                                <tr>
                                    <th>Alasan</th>
                                    <td>{{ $izin->alasan }}</td>
                                </tr>
                            </table>

                        </div>

                        @if (!$izin->scanned_at)

                        <button type="button" onclick="window.konfirmasiIzin()" wire:loading.attr="disabled"
                            class="btn btn-success w-100">

                            <span wire:loading.remove wire:target="konfirmasi">
                                <i class="bi bi-check-circle me-2"></i>
                                Konfirmasi Pemeriksaan
                            </span>

                            <span wire:loading wire:target="konfirmasi">
                                Memproses...
                            </span>
                        </button>

                        @else

                        <div class="alert alert-success">
                            Izin sudah diperiksa pada
                            {{ $izin->scanned_at->format('d-m-Y H:i') }}.
                        </div>

                        <a href="{{ route('workstation.izin-masuk.pdf', $izin->id) }}" class="btn btn-primary w-100">

                            <i class="bi bi-printer me-1"></i>
                            Cetak Surat Izin
                        </a>

                        @endif

                        <button wire:click="resetScan" class="btn btn-outline-secondary w-100 mt-2">
                            Scan Siswa Berikutnya
                        </button>

                        @endif

                    </div>
                </div>

            </div>
        </div>
    </div>

    {{-- JavaScript Scanner --}}
    @script
    <script>
        let qrScanner = null;
    let sedangMemproses = false;

    // Menjalankan scanner
    async function mulaiScanner() {

        const readerElement = document.getElementById('reader');

        if (!readerElement || typeof Html5Qrcode === 'undefined') {
            return;
        }

        if (qrScanner || sedangMemproses) {
            return;
        }

        qrScanner = new Html5Qrcode("reader");

        try {

            await qrScanner.start(
                { facingMode: "environment" },
                {
                    fps: 10,
                    qrbox: {
                        width: 250,
                        height: 250
                    }
                },

                async (decodedText) => {
                
                if (sedangMemproses) {
                return;
                }
                
                sedangMemproses = true;
                
                try {
                
                console.log('QR berhasil dibaca:', decodedText);
                
                let token = '';
                
                try {
                const url = new URL(decodedText);
                token = url.searchParams.get('token');
                } catch (e) {
                throw new Error('QR Code tidak ditemukan!');
                }
                
                if (!token) {
                throw new Error('QR Code tidak ditemukan!');
                }
                
                // Hentikan kamera
                await qrScanner.stop();
                qrScanner.clear();
                qrScanner = null;
                
                // Kirim token ke Livewire
                await $wire.cariIzin(token);
                
                } catch (error) {
                
                console.error('Gagal membaca QR:', error);
                
                sedangMemproses = false;
                
                Swal.fire({
                icon: 'error',
                title: 'Gagal!',
                text: 'QR Code tidak ditemukan!',
                confirmButtonText: 'Mengerti',
                confirmButtonColor: '#dc3545'
                }).then(() => {
                mulaiScanner();
                });
                }
                },

                () => {}
            );

        } catch (error) {

            console.error('Kamera tidak dapat diakses:', error);

            qrScanner = null;
            sedangMemproses = false;

        }
    }


    // SweetAlert jika QR tidak valid
    window.addEventListener('scan-error', (event) => {
    
    console.log('Event scan-error diterima:', event.detail);
    
    Swal.fire({
    icon: 'error',
    title: 'Gagal!',
    text: event.detail.message,
    confirmButtonText: 'Mengerti',
    confirmButtonColor: '#dc3545'
    }).then(() => {
    
    sedangMemproses = false;
    
    setTimeout(() => {
    mulaiScanner();
    }, 500);
    
    });
    
    });


    // Menjalankan scanner kembali
    $wire.on('mulai-scanner', () => {

        sedangMemproses = false;

        setTimeout(() => {
            mulaiScanner();
        }, 300);

    });

    // SweetAlert konfirmasi pemeriksaan
    window.konfirmasiIzin = async function () {
    
    const hasil = await Swal.fire({
    icon: 'question',
    title: 'Konfirmasi Pemeriksaan?',
    text: 'Apakah kamu yakin ingin mengonfirmasi pemeriksaan izin siswa ini?',
    showCancelButton: true,
    confirmButtonText: 'Ya, Konfirmasi',
    cancelButtonText: 'Batal',
    confirmButtonColor: '#087f3f',
    cancelButtonColor: '#dc3545',
    reverseButtons: true
    });
    
    if (hasil.isConfirmed) {
    await $wire.konfirmasi();
    }
    };


    // Jalankan scanner pertama kali
    mulaiScanner();

    </script>
    @endscript
</div>