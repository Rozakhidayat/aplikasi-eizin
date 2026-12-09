<?php

use App\Models\User;
use Livewire\Component;
use App\Models\IzinMasuk;
use App\Models\IzinKeluar;

new class extends Component
{
    //
// Statistik dashboard
    public function getStatistikProperty()
    {
        return [
            'user' => User::count(),


            'pending' => IzinKeluar::where('status', 'pending')->count(),

            'izinMasuk' => IzinMasuk::whereDate('created_at', today())->count(),

            'izinKeluar' => IzinKeluar::whereDate('created_at', today())->count(),
        ];
    }

    // Pengajuan izin keluar terbaru
    public function getPengajuanTerbaruProperty()
    {
        return IzinKeluar::with('user')
            ->whereDate('created_at', today())
            ->latest()
            ->take(5)
            ->get();
    }

    // Pengajuan izin masuk terbaru
    public function getIzinMasukTerbaruProperty()
    {
        return IzinMasuk::with('user')
            ->whereDate('created_at', today())
            ->latest()
            ->take(5)
            ->get();
    }

    public function getGrafikIzinProperty()
    {
        $labels = [
            'Jan', 'Feb', 'Mar', 'Apr',
            'Mei', 'Jun', 'Jul', 'Agu',
            'Sep', 'Okt', 'Nov', 'Des'
        ];

        $totalPengajuan = [];

        for ($bulan = 1; $bulan <= 12; $bulan++) {

            $izinMasuk = IzinMasuk::whereYear('created_at', now()->year)
                ->whereMonth('created_at', $bulan)
                ->count();

            $izinKeluar = IzinKeluar::whereYear('created_at', now()->year)
                ->whereMonth('created_at', $bulan)
                ->count();

            $totalPengajuan[] = $izinMasuk + $izinKeluar;
        }

        return [
            'labels' => $labels,
            'totalPengajuan' => $totalPengajuan,
        ];
    }
};
?>

<div>
    <div class="pagetitle">
        <h1>Dashboard</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item">
                    <a href="#">Home</a>
                </li>
                <li class="breadcrumb-item active">
                    Dashboard
                </li>
            </ol>
        </nav>
    </div>

    <section class="section dashboard">
        <div class="row">

            {{-- Left Side Columns --}}
            <div class="col-lg-8 order-2 order-lg-1">
                <div class="row">


                    {{-- Total User --}}
                    <div class="col-xxl-4 col-md-6">
                        <div class="card info-card revenue-card">
                            <div class="card-body">
                                <h5 class="card-title">Total User</h5>

                                <div class="d-flex align-items-center">
                                    <div
                                        class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                                        <i class="bi bi-person-badge"></i>
                                    </div>

                                    <div class="ps-3">
                                        <h6>{{ number_format($this->statistik['user']) }}</h6>
                                        <span class="text-muted small">
                                            User terdaftar
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Menunggu Persetujuan --}}
                    <div class="col-xxl-4 col-md-6">
                        <div class="card info-card">
                            <div class="card-body">
                                <h5 class="card-title">
                                    Menunggu Persetujuan
                                </h5>

                                <div class="d-flex align-items-center">
                                    <div
                                        class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                                        <i class="bi bi-hourglass-split"></i>
                                    </div>

                                    <div class="ps-3">
                                        <h6>{{ number_format($this->statistik['pending']) }}</h6>
                                        <span class="text-warning small">
                                            Pengajuan izin keluar
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>


                    {{-- Izin Masuk Hari Ini --}}
                    <div class="col-xxl-4 col-md-6">
                        <div class="card info-card revenue-card">
                            <div class="card-body">
                                <h5 class="card-title">
                                    Izin Masuk <span>| Hari Ini</span>
                                </h5>

                                <div class="d-flex align-items-center">
                                    <div
                                        class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                                        <i class="bi bi-box-arrow-in-right"></i>
                                    </div>

                                    <div class="ps-3">
                                        <h6>{{ number_format($this->statistik['izinMasuk']) }}</h6>
                                        <span class="text-success small">
                                            Pengajuan hari ini
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Izin Keluar Hari Ini --}}
                    <div class="col-xxl-4 col-md-6">
                        <div class="card info-card customers-card">
                            <div class="card-body">
                                <h5 class="card-title">
                                    Izin Keluar <span>| Hari Ini</span>
                                </h5>

                                <div class="d-flex align-items-center">
                                    <div
                                        class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                                        <i class="bi bi-box-arrow-right"></i>
                                    </div>

                                    <div class="ps-3">
                                        <h6>{{ number_format($this->statistik['izinKeluar']) }}</h6>
                                        <span class="text-primary small">
                                            Pengajuan hari ini
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Tabel Izin Keluar Terbaru --}}
                    <div class="col-12">
                        <div class="card recent-sales overflow-auto">
                            <div class="card-body">
                                <h5 class="card-title">
                                    Pengajuan Izin Keluar Terbaru
                                </h5>

                                <table class="table table-borderless datatable">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Nama Siswa</th>
                                            <th>Tanggal</th>
                                            <th>Alasan</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        @forelse ($this->pengajuanTerbaru as $izin)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>

                                            <td>
                                                {{ $izin->user->name ?? '-' }}
                                            </td>

                                            <td>
                                                {{ $izin->created_at->translatedFormat('j F Y') }}
                                            </td>

                                            <td>
                                                {{ \Illuminate\Support\Str::limit($izin->alasan, 35) }}
                                            </td>

                                            <td>
                                                @if ($izin->status === 'pending')
                                                <span class="badge bg-warning">
                                                    Menunggu Persetujuan
                                                </span>
                                                @elseif ($izin->status === 'approved')
                                                <span class="badge bg-success">
                                                    Disetujui
                                                </span>
                                                @elseif ($izin->status === 'rejected')
                                                <span class="badge bg-danger">
                                                    Ditolak
                                                </span>
                                                @elseif ($izin->status === 'outside')
                                                <span class="badge bg-info">
                                                    Sedang Izin Keluar
                                                </span>
                                                @elseif ($izin->status === 'completed')
                                                <span class="badge bg-success">
                                                    Kembali
                                                </span>
                                                @elseif ($izin->status === 'late')
                                                <span class="badge bg-danger">
                                                    Terlambat
                                                </span>
                                                @else
                                                <span class="badge bg-secondary">
                                                    {{ ucfirst($izin->status) }}
                                                </span>
                                                @endif
                                            </td>
                                        </tr>
                                        @empty
                                        <tr>
                                            <td colspan="5" class="text-center text-muted">
                                                Belum ada pengajuan izin keluar.
                                            </td>
                                        </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    {{-- Tabel Izin Masuk Terbaru --}}
                    <div class="col-12">
                        <div class="card recent-sales overflow-auto">
                            <div class="card-body">
                                <h5 class="card-title">
                                    Pengajuan Izin Masuk Terbaru
                                </h5>

                                <table class="table table-borderless datatable">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Nama Siswa</th>
                                            <th>Tanggal</th>
                                            <th>Alasan</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        @forelse ($this->izinMasukTerbaru as $izin)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>

                                            <td>
                                                {{ $izin->user->name ?? '-' }}
                                            </td>

                                            <td>
                                                {{ $izin->created_at->translatedFormat('j F Y') }}
                                            </td>

                                            <td>
                                                {{ $izin->alasan }}
                                            </td>
                                        </tr>
                                        @empty
                                        <tr>
                                            <td colspan="4" class="text-center text-muted">
                                                Belum ada pengajuan izin masuk.
                                            </td>
                                        </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

            {{-- Right Side Columns --}}
            <div class="col-lg-4 order-1 order-lg-2">

                {{-- Informasi Sistem --}}
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">
                            Informasi Sistem
                        </h5>
                        <div class="d-flex align-items-center mb-3">
                            <div class="card-icon rounded-circle d-flex align-items-center justify-content-center me-3"
                                style="width: 50px; height: 50px; overflow: hidden; flex-shrink: 0;">

                                <img src="{{ asset('assets/img/logo-sma.png') }}" alt="Logo E-Izin"
                                    style="width: 100%; height: 100%; object-fit: contain;">

                            </div>

                            <div>
                                <h5 class="mb-0 fw-bold">E-Izin</h5>

                            </div>
                        </div>

                        <hr>

                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Tanggal</span>

                            <strong>
                                {{ now()->timezone('Asia/Jakarta')->translatedFormat('j F Y') }}
                            </strong>
                        </div>

                        <div class="d-flex justify-content-between">
                            <span class="text-muted">Waktu</span>

                            <strong id="live-clock">
                                {{ now()->timezone('Asia/Jakarta')->format('H:i:s') }} WIB
                            </strong>
                        </div>
                    </div>
                </div>

                {{-- Grafik Statistik Perizinan --}}
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">
                            Total Pengajuan Izin
                            <span>| {{ now()->year }}</span>
                        </h5>

                        <div id="grafikIzinContainer">
                            <canvas id="grafikIzin"></canvas>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>
</div>

{{-- CSS Grafik --}}
<style>
    #grafikIzinContainer {
        position: relative;
        height: 350px;
        width: 100%;
    }
</style>

{{-- Chart.js --}}
@assets
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
@endassets

@script
<script>
    const grafikData = @js($this->grafikIzin);

    const canvas = document.getElementById('grafikIzin');

    if (canvas && typeof Chart !== 'undefined') {

        new Chart(canvas, {
            type: 'bar',

            data: {
                labels: grafikData.labels,

                datasets: [{
                    label: 'Total Pengajuan',
                    data: grafikData.totalPengajuan,

                    backgroundColor: 'rgba(65, 160, 105, 0.7)',
                    borderColor: '#2e8b57',
                    borderWidth: 1,
                    borderRadius: 5,
                    maxBarThickness: 40
                }]
            },

            options: {
                responsive: true,
                maintainAspectRatio: false,

                plugins: {
                    legend: {
                        display: false
                    },

                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return 'Total: ' + context.raw + ' pengajuan';
                            }
                        }
                    }
                },

                scales: {
                    y: {
                        beginAtZero: true,

                        ticks: {
                            precision: 0
                        },

                        title: {
                            display: true,
                            text: 'Jumlah Pengajuan'
                        }
                    },

                    x: {
                        title: {
                            display: true,
                            text: 'Bulan'
                        }
                    }
                }
            }
        });
    }
</script>
@endscript

@script
<script>
    let clockInterval;

    function updateClock() {
        const clock = document.getElementById('live-clock');

        if (!clock) return;

        const now = new Date();

        clock.textContent = new Intl.DateTimeFormat('id-ID', {
            timeZone: 'Asia/Jakarta',
            hour: '2-digit',
            minute: '2-digit',
            second: '2-digit',
            hour12: false
        }).format(now) + ' WIB';
    }

    updateClock();

    if (clockInterval) {
        clearInterval(clockInterval);
    }

    clockInterval = setInterval(updateClock, 1000);

    $wire.on('destroy', () => {
        clearInterval(clockInterval);
    });
</script>
@endscript
</div>