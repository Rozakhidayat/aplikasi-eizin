<?php

use Livewire\Component;
use App\Models\IzinKeluar;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

new class extends Component
{
    //

    public ?IzinKeluar $izin = null;
    
    public function cariIzin($token)
    {
        $this->resetErrorBag();

        $this->izin = IzinKeluar::with('user')
            ->where('qr_token', $token)
            ->first();

        if (!$this->izin) {
            $this->dispatch(
                'scan-error',
                message: 'QR Code tidak ditemukan!'
            );

            return;
        }

        // Hanya izin yang sudah tercatat keluar yang bisa diproses
        if ($this->izin->status !== 'outside') {
            $this->izin = null;

            $this->dispatch(
                'scan-error',
                message: 'Siswa belum tercatat keluar atau izin sudah selesai!'
            );

            return;
        }
    }

    // Mencatat siswa sudah kembali
    public function konfirmasiKembali()
    {
        if (!$this->izin) {
            return;
        }

        $berhasil = DB::transaction(function () {
            $izin = IzinKeluar::whereKey($this->izin->id)
                ->lockForUpdate()
                ->firstOrFail();

            // Pastikan izin belum diproses sebelumnya
            if ($izin->status !== 'outside') {
                $this->izin = null;

                $this->dispatch(
                    'scan-error',
                    message: 'Izin ini sudah selesai diproses!'
                );

                return false;
            }

            $waktuKembali = now();

            // Tentukan apakah siswa terlambat
            $status = $waktuKembali->greaterThan($izin->batas_kembali)
                ? 'late'
                : 'completed';

            $izin->update([
                'scanned_in_by' => Auth::id(),
                'waktu_kembali' => $waktuKembali,
                'status' => $status,
            ]);

            return true;
        });

        if ($berhasil) {
            $this->izin->refresh();

            if ($this->izin->status === 'late') {
                $this->dispatch('success', message: 'Siswa kembali terlambat ke sekolah');
            } else {
                $this->dispatch('success', message: 'Siswa Berhasil Dikonfirmasi ke sekolah!');
            }
            $this->izin = null;
            $this->dispatch('mulai-scanner');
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

    <div class="container-fluid py-3">

        {{-- Header --}}
        <div class="mb-4">
            <h4 class="fw-bold mb-1">
                <i class="bi bi-qr-code-scan text-success me-2"></i>
                Scan Izin Kembali
            </h4>
            <p class="text-muted mb-0">
                Lakukan pemindaian QR Code untuk mencatat waktu siswa kembali ke sekolah.
            </p>
        </div>

        {{-- Pesan berhasil
        @if (session()->has('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="bi bi-check-circle-fill me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        @endif

        @if (session()->has('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        @endif --}}

        <div class="row justify-content-center">
            <div class="col-lg-8 col-xl-7">

                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-body p-4">

                        @if (!$izin)

                        {{-- Tampilan Scanner --}}
                        <div class="text-center mb-4">
                            <div class="mb-3">
                                <i class="bi bi-qr-code-scan text-success" style="font-size: 55px;"></i>
                            </div>

                            <h5 class="fw-bold mb-2">
                                Pemeriksaan Izin Kembali
                            </h5>

                            <p class="text-muted mb-0">
                                Arahkan kamera ke QR Code yang ditunjukkan oleh siswa.
                            </p>
                        </div>

                        <div class="bg-light rounded-4 p-3">
                            <div id="reader" class="mx-auto" style="width: 100%; max-width: 450px;"></div>
                        </div>

                        <div class="alert alert-info mt-4 mb-0 rounded-3">
                            <i class="bi bi-info-circle-fill me-2"></i>
                            Arahkan QR Code ke kamera, dan pastikan pencahayaan cukup agar QR Code dapat terbaca dengan
                            baik.
                        </div>

                        @else

                        {{-- Data Siswa --}}
                        <div class="text-center mb-4 ">
                            <div class="mb-2 d-flex justify-content-center">
                                <img src="https://ui-avatars.com/api/?name={{ urlencode($izin->user->name) }}&background=0D8ABC&color=fff&size=50"
                                    alt="{{ $izin->user->name }}" class="rounded-circle">
                            </div>

                            <h5 class="fw-bold mb-1">
                                {{ $izin->user->name }}
                            </h5>

                            <span class="badge bg-success-subtle text-success px-3 py-2">
                                <i class="bi bi-check-circle me-1"></i>
                                Data Izin Ditemukan
                            </span>
                        </div>

                        <div class="border rounded-3 p-3 mb-3">
                            <h6 class="fw-bold mb-3">
                                <i class="bi bi-person-lines-fill text-success me-2"></i>
                                Informasi Siswa
                            </h6>

                            <table class="table table-borderless mb-0">
                                <tr>
                                    <th width="35%">Nama</th>
                                    <td>{{ $izin->user->name }}</td>
                                </tr>
                                <tr>
                                    <th>Kelas</th>
                                    <td>{{ $izin->user->kelas ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <th>Tanggal Izin</th>
                                    <td>
                                        {{ $izin->created_at->timezone('Asia/Jakarta')->locale('id')->isoFormat('D
                                        MMMM YYYY')}}
                                    </td>
                                </tr>
                                <tr>
                                    <th>Alasan Izin</th>
                                    <td>{{ $izin->alasan }}</td>
                                </tr>
                            </table>
                        </div>

                        {{-- Informasi Waktu --}}
                        <div class="border rounded-3 p-3 mb-3">
                            <h6 class="fw-bold mb-3">
                                <i class="bi bi-clock-history text-success me-2"></i>
                                Informasi Waktu Izin
                            </h6>

                            <table class="table table-borderless mb-0">
                                <tr>
                                    <th width="35%">Durasi Izin</th>
                                    <td>{{ $izin->durasi_izin }} menit</td>
                                </tr>
                                <tr>
                                    <th>Waktu Keluar</th>
                                    <td>
                                        Pukul {{ $izin->waktu_keluar?->timezone('Asia/Jakarta')->format('H:i') ?? '-' }}
                                        WIB
                                    </td>
                                </tr>
                                <tr>
                                    <th>Batas Kembali</th>
                                    <td class="fw-bold text-danger">
                                        Pukul {{ $izin->batas_kembali?->timezone('Asia/Jakarta')->format('H:i') ?? '-'
                                        }}
                                        WIB
                                    </td>
                                </tr>
                            </table>
                        </div>

                        <div class="alert alert-warning rounded-3">
                            <i class="bi bi-exclamation-triangle-fill me-2"></i>
                            Pastikan siswa yang bersangkutan sudah benar-benar kembali ke lingkungan sekolah sebelum
                            melakukan konfirmasi.
                        </div>

                        {{-- Tombol Aksi --}}
                        <div class="d-grid gap-2">
                            <button type="button" onclick="window.konfirmasiKembaliIzin()" class="btn btn-success py-2"
                                wire:loading.attr="disabled">
                                <span wire:loading.remove wire:target="konfirmasiKembali">
                                    <i class="bi bi-check-circle me-2"></i>
                                    Konfirmasi Siswa Kembali
                                </span>

                                <span wire:loading wire:target="konfirmasiKembali">
                                    <span class="spinner-border spinner-border-sm me-2"></span>
                                    Memproses...
                                </span>
                            </button>

                            <button type="button" wire:click="resetScan" class="btn btn-outline-secondary py-2"
                                wire:loading.attr="disabled">
                                <i class="bi bi-arrow-repeat me-2"></i>
                                Scan Siswa Berikutnya
                            </button>
                        </div>

                        @endif

                    </div>
                </div>

            </div>
        </div>
    </div>

    @script
    <script>
        let qrScanner = null;
        let sedangMemproses = false;

        async function mulaiScanner() {
            const readerElement = document.getElementById('reader');

            if (!readerElement || typeof Html5Qrcode === 'undefined') {
                return;
            }

            if (qrScanner || sedangMemproses) {
                return;
            }

            qrScanner = new Html5Qrcode('reader');

            try {
                await qrScanner.start(
                    { facingMode: 'environment' },
                    {
                        fps: 10,
                        qrbox: { width: 250, height: 250 }
                    },
                    async (decodedText) => {
                        if (sedangMemproses) return;

                        sedangMemproses = true;

                        try {
                            const token = decodedText.trim();

                            await qrScanner.stop();
                            qrScanner.clear();
                            qrScanner = null;

                            await $wire.cariIzin(token);

                        } catch (error) {
                            console.error('Gagal membaca QR:', error);

                            if (qrScanner) {
                                try {
                                    await qrScanner.stop();
                                    qrScanner.clear();
                                } catch (e) {}
                                qrScanner = null;
                            }

                            sedangMemproses = false;

                            Swal.fire({
                                icon: 'error',
                                title: 'Terjadi Kesalahan',
                                text: error.message
                            }).then(() => mulaiScanner());
                        }
                    },
                    () => {}
                );

            } catch (error) {
                console.error('Kamera tidak dapat diakses:', error);

                qrScanner = null;
                sedangMemproses = false;

                Swal.fire({
                    icon: 'error',
                    title: 'Kamera Tidak Dapat Diakses',
                    text: 'Pastikan browser memiliki izin untuk menggunakan kamera.'
                });
            }
        }

        // QR tidak ditemukan atau tidak dapat digunakan
        $wire.on('scan-error', (event) => {
            Swal.fire({
                icon: 'error',
                title: 'Scan Gagal',
                text: event.message,
                confirmButtonText: 'Mengerti',
                confirmButtonColor: '#dc3545'
            }).then(() => {
                sedangMemproses = false;
                setTimeout(() => mulaiScanner(), 500);
            });
        });

        // Mulai scanner kembali setelah tombol Scan Berikutnya ditekan
        $wire.on('mulai-scanner', () => {
            sedangMemproses = false;

            setTimeout(() => {
                mulaiScanner();
            }, 500);
        });

        // Konfirmasi siswa kembali
        window.konfirmasiKembaliIzin = async function () {
            const hasil = await Swal.fire({
                icon: 'question',
                title: 'Konfirmasi Siswa Kembali?',
                text: 'Apakah siswa ini sudah benar-benar kembali ke lingkungan sekolah?',
                showCancelButton: true,
                confirmButtonText: 'Ya, Konfirmasi',
                cancelButtonText: 'Batal',
                confirmButtonColor: '#087f3f',
                cancelButtonColor: '#dc3545',
                reverseButtons: true
            });

            if (hasil.isConfirmed) {
                await $wire.konfirmasiKembali();
            }
        };

        // Jalankan scanner pertama kali
        mulaiScanner();
    </script>
    @endscript
</div>