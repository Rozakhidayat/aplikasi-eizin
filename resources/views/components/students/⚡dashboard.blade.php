<?php

use Livewire\Component;
use App\Models\IzinMasuk;
use App\Models\IzinKeluar;
use Illuminate\Support\Facades\Auth;

new class extends Component
{
    public function getStatistikProperty()
    {
        return [
            'izinMasuk' => IzinMasuk::where('user_id', Auth::id())
                ->whereMonth('created_at', now()->month)
                ->whereYear('created_at', now()->year)
                ->count(),
            'izinKeluar' => IzinKeluar::where('user_id', Auth::id())
                ->whereMonth('created_at', now()->month)
                ->whereYear('created_at', now()->year)
                ->count(),
        ];
    }

    public function getBatasIzinProperty()
    {
        return IzinKeluar::where('user_id', Auth::id())
            ->whereNotNull('waktu_keluar')
            ->whereBetween('waktu_keluar', [
                now()->startOfMonth(),
                now()->endOfMonth(),
            ])
            ->count();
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
                        <p>Berikut ringkasan perizinan bulan ini.</p>
                    </div>
                </div>

                <!-- Alert Batas Izin Keluar -->
                @if ($this->batasIzin >= 5)
                <div class="col-12">
                    <div class="alert alert-warning alert-dismissible fade show" role="alert">

                        <h5 class="alert-heading">
                            <i class="bi bi-exclamation-triangle-fill me-2"></i>
                            Peringatan Batas Izin Keluar
                        </h5>

                        <p class="mb-0">
                            Anda telah mencapai batas maksimal izin keluar
                            sebanyak 5 kali pada bulan
                            {{ now()->translatedFormat('F Y') }}.
                        </p>

                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close">
                        </button>

                    </div>
                </div>
                @endif

                <!-- Izin Masuk -->
                <div class="col-md-6 col-xl-4">
                    <div class="stat-card masuk">
                        <div>
                            <div class="stat-label">Izin Masuk</div>
                            <h3 class="stat-value">{{ number_format($this->statistik['izinMasuk']) }}</h3>
                            <div class="stat-period">Bulan ini</div>
                        </div>
                        <div class="stat-icon"><i class="ri-school-fill"></i></div>
                    </div>
                </div>

                <!-- Izin Keluar -->
                <div class="col-md-6 col-xl-4">
                    <div class="stat-card keluar">
                        <div>
                            <div class="stat-label">Izin Keluar</div>
                            <h3 class="stat-value">{{ number_format($this->statistik['izinKeluar']) }}</h3>
                            <div class="stat-period">Bulan ini</div>
                        </div>
                        <div class="stat-icon"><i class="bi bi-box-arrow-right"></i></div>
                    </div>
                </div>



                <!-- Total -->
                <div class="col-md-12 col-xl-4">
                    <div class="stat-card total">
                        <div>
                            <div class="stat-label">Total Perizinan</div>
                            <h3 class="stat-value">
                                {{ number_format($this->statistik['izinMasuk'] + $this->statistik['izinKeluar']) }}
                            </h3>
                            <div class="stat-period">Bulan ini</div>
                        </div>
                        <div class="stat-icon"><i class="bi bi-clipboard-data"></i></div>
                    </div>
                </div>

            </div>
        </section>
    </div>
</div>