<?php

use App\Models\User;
use Livewire\Component;
use App\Models\IzinKeluar;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

new class extends Component
{
    public ?IzinKeluar $izin = null;
    public bool $batasIzinTercapai = false;
    public int $totalIzinBulanIni = 0;

    private function hitungIzinBulanIni($userId): int
    {
        return IzinKeluar::where('user_id', $userId)
            ->whereNotNull('waktu_keluar')
            ->whereBetween('waktu_keluar', [
                now()->startOfMonth(),
                now()->endOfMonth(),
            ])
            ->count();
    }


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

        
        $this->totalIzinBulanIni = $this->hitungIzinBulanIni(
            $this->izin->user_id
        );

        $this->batasIzinTercapai = $this->totalIzinBulanIni >= 5;

        // QR hanya bisa digunakan jika sudah disetujui Guru
        if ($this->izin->status !== 'approved') {
            $this->izin = null;

            $this->dispatch(
                'scan-error',
                message: 'QR Code tidak valid atau sudah pernah digunakan untuk mencatat waktu keluar!'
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

            // Kunci data siswa
            User::whereKey($this->izin->user_id)
                ->lockForUpdate()
                ->firstOrFail();

            // Kunci data izin
            $izin = IzinKeluar::whereKey($this->izin->id)
                ->lockForUpdate()
                ->firstOrFail();

            // Pastikan status masih approved
            if ($izin->status !== 'approved') {
                $this->izin = null;

                $this->dispatch(
                    'scan-error',
                    message: 'Izin sudah pernah diproses atau tidak dapat digunakan!'
                );

                return false;
            }

            // Hitung ulang jumlah izin bulan ini
            $totalIzin = $this->hitungIzinBulanIni(
                $izin->user_id
            );

            $this->totalIzinBulanIni = $totalIzin;

            if ($totalIzin >= 5) {
                $this->batasIzinTercapai = true;

                $this->dispatch(
                    'scan-error',
                    message: 'Siswa tersebut sudah melampaui batas maksimal izin (5 kali)'
                );

                return false;
            }

            // Catat waktu keluar
            $waktuKeluar = now();

            $izin->update([
                'scanned_out_by' => Auth::id(),
                'waktu_keluar' => $waktuKeluar,
                'batas_kembali' => $waktuKeluar->copy()
                    ->addMinutes($izin->durasi_izin),
                'status' => 'outside',
            ]);

            return true;
        });

        if ($berhasil) {
            $this->izin = $this->izin->fresh();


            $this->batasIzinTercapai = false;
            $this->totalIzinBulanIni++;

            session()->flash(
                'success',
                'Waktu keluar siswa berhasil dicatat!'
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
                                Pemeriksaan Izin Keluar
                            </h4>

                            <p class="text-muted">
                                Scan QR Code siswa untuk mencatat waktu keluar sekolah.
                            </p>
                        </div>

                        {{-- Pesan berhasil --}}
                        @if (session()->has('success'))
                        <div class="alert alert-success">
                            <i class="bi bi-check-circle me-2"></i>
                            {{ session('success') }}
                        </div>
                        @endif

                        {{-- Jika QR belum ditemukan --}}
                        @if (!$izin)

                        <div id="reader" class="mx-auto" style="max-width: 450px;">
                        </div>

                        <div class="alert alert-info mt-3 mb-0">
                            <i class="bi bi-info-circle me-2"></i>
                            Arahkan kamera ke QR Code izin keluar yang ditunjukkan siswa.
                        </div>

                        @else

                        {{-- Informasi siswa --}}
                        <div class="alert alert-success">
                            <i class="bi bi-check-circle me-2"></i>
                            Data izin keluar berhasil ditemukan.
                        </div>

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
                                    <td>{{ $izin->user->name ?? '-' }}</td>
                                </tr>

                                <tr>
                                    <th>Kelas</th>
                                    <td>{{ $izin->user->kelas ?? '-' }}</td>
                                </tr>

                                <tr>
                                    <th>Tanggal Pengajuan</th>
                                    <td>
                                        {{ $izin->created_at->translatedformat('j F Y') }}
                                    </td>
                                </tr>

                                <tr>
                                    <th>Alasan</th>
                                    <td>{{ $izin->alasan }}</td>
                                </tr>

                                <tr>
                                    <th>Durasi Izin</th>
                                    <td>
                                        {{ $izin->durasi_izin }} menit
                                    </td>
                                </tr>

                            </table>
                        </div>

                        @if ($batasIzinTercapai)

                        <div class="alert alert-danger mt-3">
                            <h5 class="alert-heading">
                                <i class="bi bi-exclamation-triangle-fill"></i>
                                Izin Keluar Melebihi Batas
                            </h5>

                            <p class="mb-0">
                                Siswa telah menggunakan izin keluar sebanyak
                                <strong>{{ $totalIzinBulanIni }} kali</strong>
                                pada bulan ini.
                            </p>
                        </div>

                        @elseif ($izin->status === 'approved')

                        <div class="alert alert-success mt-3">
                            <strong>Data izin ditemukan.</strong>
                            <p class="mb-0">
                                Penggunaan izin bulan ini:
                                {{ $totalIzinBulanIni }} dari 5 kali.
                            </p>
                        </div>

                        <button type="button" onclick="konfirmasiIzin()" wire:loading.attr="disabled"
                            class="btn btn-success w-100">

                            <span wire:loading.remove wire:target="konfirmasi">
                                <i class="bi bi-check-circle me-1"></i>
                                Konfirmasi Siswa Keluar
                            </span>

                            <span wire:loading wire:target="konfirmasi">
                                Memproses...
                            </span>
                        </button>

                        @elseif (in_array($izin->status, ['outside', 'completed', 'late']))

                        <div class="alert alert-success mt-3">
                            <i class="bi bi-check-circle-fill me-2"></i>
                            Waktu keluar siswa berhasil dicatat.
                        </div>

                        <a href="{{ route('siswa.izin-keluar.surat', $izin->id) }}" class="btn btn-primary w-100"
                            target="_blank">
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
    
                                // QR Izin Keluar berisi token langsung
                                const token = decodedText.trim();
    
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
                                    text: error.message,
                                    confirmButtonText: 'Mengerti'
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
    
                    Swal.fire({
                        icon: 'error',
                        title: 'Kamera tidak dapat diakses',
                        text: 'Pastikan browser memiliki izin untuk menggunakan kamera.'
                    });
                }
            }
    
            // SweetAlert jika QR tidak valid
            window.addEventListener('scan-error', (event) => {
    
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
    
            // Konfirmasi pencatatan waktu keluar
            window.konfirmasiIzin = async function () {
    
                const hasil = await Swal.fire({
                    icon: 'question',
                    title: 'Konfirmasi Waktu Keluar?',
                    text: 'Apakah Anda yakin ingin mengonfirmasi waktu keluar siswa ini?',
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