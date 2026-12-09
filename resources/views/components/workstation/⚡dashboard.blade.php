<?php

use Livewire\Component;
use App\Models\IzinMasuk;
use App\Models\IzinKeluar;
use Livewire\Attributes\Computed;
use Illuminate\Support\Facades\Auth;

new class extends Component
{
    public function getStatistikProperty()
    {
        return [
            'izinMasuk' => IzinMasuk::whereMonth('created_at', now()->month)
                ->whereYear('created_at', now()->year)
                ->count(),
            'izinKeluar' => IzinKeluar::whereMonth('created_at', now()->month)
                ->whereYear('created_at', now()->year)
                ->count(),
        ];
    }
    #[Computed()]
    public function totalScan()
    {
        $izinMasuk = IzinMasuk::whereHas('workstation.role', function ($query) {
        $query->where('name', 'Workstation');
        })->count();

        $izinKeluar = IzinKeluar::whereHas('workstation.role', function ($query) {
            $query->where('name', 'Workstation');
        })->count();

        
        return $izinMasuk + $izinKeluar;
    }
};
?>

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
                <div class="stat-card keluar-wo">
                    <div>
                        <div class="stat-title">Izin Keluar <span>| Bulan ini</span></div>
                        <h3 class="stat-value">{{ number_format($this->statistik['izinKeluar']) }}</h3>
                    </div>
                    <div class="stat-icon"><i class="bi bi-box-arrow-right"></i></div>
                </div>
            </div>

            <!-- Total Pemindaian -->
            <div class="col-xxl-4 col-md-4">
                <div class="stat-card scan">
                    <div>
                        <div class="stat-title">Total <span>| Pemindaian</span></div>
                        <h3 class="stat-value">{{ number_format($this->totalScan) }}</h3>
                    </div>
                    <div class="stat-icon"><i class="ri-qr-scan-2-line"></i></div>
                </div>
            </div>

        </div>
    </section>
</div>