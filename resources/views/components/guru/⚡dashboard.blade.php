<?php

use Livewire\Component;
use App\Models\IzinMasuk;
use App\Models\IzinKeluar;
use Livewire\WithPagination;

new class extends Component
{
    use WithPagination;
    
    public function getStatistikProperty()
    {
        return [
            'izinMasuk' => IzinMasuk::whereMonth('created_at', now()->month)
                ->whereYear('created_at', now()->year)
                ->count(),
            'izinKeluar' => IzinKeluar::whereMonth('created_at', now()->month)
                ->whereYear('created_at', now()->year)
                ->count(),
            'pending' => IzinKeluar::where('status', 'pending')->count(),
            
            
        ];
    }

    public function getSiswaBelumKembaliProperty()
    {
        return IzinKeluar::with('user')
            ->whereDate('created_at', today())
            ->where('status', 'outside')
            ->latest()
            ->paginate(6);
    }

    public function getPengajuansProperty()
    {
        return IzinKeluar::with('user')
            ->where('status', 'pending')
            ->latest()
            ->get();
    }
};
?>

<div>
    <div>
        <div class="pagetitle">
            <h1>Dashboard</h1>
            <nav>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="#">Home</a></li>
                    <li class="breadcrumb-item active">Dashboard</li>
                </ol>
            </nav>
        </div><!-- End Page Title -->

        <section class="section dashboard">
            <div class="row g-3">

                <!-- Selamat datang -->
                <div class="col-12">
                    <div class="welcome-box">
                        <h5>Selamat datang, {{ auth()->user()->name }}</h5>
                        <p>Berikut ringkasan data bulan ini.</p>
                    </div>
                </div>

                <!-- Izin Masuk -->
                <div class="col-xxl-4 col-md-4">
                    <div class="stat-card masuk">
                        <div>
                            <div class="stat-title">Izin Masuk <span>| Bulan ini</span></div>
                            <h3 class="stat-value">{{ number_format($this->statistik['izinMasuk']) }}</h3>
                        </div>
                        <div class="stat-icon"><i class="ri-school-fill"></i></div>
                    </div>
                </div>

                <!-- Izin Keluar -->
                <div class="col-xxl-4 col-md-4">
                    <div class="stat-card keluar-guru">
                        <div>
                            <div class="stat-title">Izin Keluar <span>| Bulan ini</span></div>
                            <h3 class="stat-value">{{ number_format($this->statistik['izinKeluar']) }}</h3>
                        </div>
                        <div class="stat-icon"><i class="bi bi-box-arrow-right"></i></div>
                    </div>
                </div>

                <!-- Menunggu Persetujuan -->
                <div class="col-xxl-4 col-md-4">
                    <div class="stat-card pending">
                        <div>
                            <div class="stat-title">Menunggu <span>| Persetujuan</span></div>
                            <h3 class="stat-value">{{ number_format($this->statistik['pending']) }}</h3>
                        </div>
                        <div class="stat-icon"><i class="bi bi-clock"></i></div>
                    </div>
                </div>

                <!-- Daftar siswa belum kembali -->
                <div class="col-12">
                    <div class="card recent-sales overflow-auto">
                        <div class="card-body">

                            <h5 class="card-title">
                                Daftar siswa belum kembali
                            </h5>

                            <table class="table table-borderless">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Nama Siswa</th>
                                        <th>Kelas</th>
                                        <th>Tanggal Izin</th>
                                        <th>Alasan</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @forelse ($this->siswaBelumKembali as $izin)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>

                                        <td>
                                            {{ $izin->user->name ?? '-' }}
                                        </td>

                                        <td>
                                            {{ $izin->user->kelas ?? '-' }}
                                        </td>

                                        <td>
                                            {{ $izin->created_at->translatedFormat('j F Y, H:i') }}
                                        </td>

                                        <td>
                                            {{ \Illuminate\Support\Str::limit($izin->alasan, 35) }}
                                        </td>

                                        <td>
                                            <span class="badge bg-info">
                                                Sedang Izin Keluar
                                            </span>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="6" class="text-center text-muted py-4">
                                            <i class="bi bi-check-circle text-success fs-4 d-block mb-2"></i>
                                            Semua siswa telah kembali
                                        </td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>

                            <div class="mt-3">
                                {{ $this->siswaBelumKembali->links() }}
                            </div>

                        </div>
                    </div>
                </div>

            </div>
        </section>
    </div>
</div>