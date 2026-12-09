<?php

use Carbon\Carbon;
use App\Models\User;
use Livewire\Component;
use App\Models\IzinMasuk;
use App\Models\IzinKeluar;
use Barryvdh\DomPDF\Facade\Pdf;
use Livewire\Attributes\Computed;

new class extends Component
{
    public $bulan;
    public $tahun;
    public $siswaId = '';

    // Filter jenis izin
    public $jenisIzin = 'semua';

    public $showDetail = false;
    public $siswaDetailId = null;


    public function openModal($id)
    {
        $this->siswaDetailId = $id;
        $this->showDetail = true;
    }

    public function closeModal()
    {
        $this->showDetail = false;
        $this->siswaDetailId = null;
    }

    public function mount()
    {
        $this->bulan = now()->month;
        $this->tahun = now()->year;
    }

    // Daftar siswa yang memiliki riwayat izin
    #[Computed()]
    public function daftarSiswa()
    {
        $awal = Carbon::create($this->tahun, $this->bulan, 1)->startOfMonth();
        $akhir = $awal->copy()->endOfMonth();

        $semuaUserId = collect();

        // Ambil siswa yang memiliki izin masuk
        if (in_array($this->jenisIzin, ['semua', 'masuk'])) {
            $izinMasuk = IzinMasuk::whereBetween('created_at', [$awal, $akhir])
                ->distinct()
                ->pluck('user_id');

            $semuaUserId = $semuaUserId->merge($izinMasuk);
        }

        // Ambil siswa yang memiliki izin keluar
        if (in_array($this->jenisIzin, ['semua', 'keluar'])) {
            $izinKeluar = IzinKeluar::whereBetween('created_at', [$awal, $akhir])
                ->whereIn('status', ['completed', 'late'])
                ->distinct()
                ->pluck('user_id');

            $semuaUserId = $semuaUserId->merge($izinKeluar);
        }

        return User::whereIn('id', $semuaUserId->unique())
            ->orderBy('name')
            ->get();
    }

    
    // Rekapitulasi izin sesuai filter
    #[Computed()]
    public function rekap()
    {
        $awal = Carbon::create($this->tahun, $this->bulan, 1)->startOfMonth();
        $akhir = $awal->copy()->endOfMonth();

        $dataMasuk = collect();
        $dataKeluar = collect();

        // Ambil data izin masuk
        if (in_array($this->jenisIzin, ['semua', 'masuk'])) {

            $queryMasuk = IzinMasuk::with('user')
                ->whereBetween('created_at', [$awal, $akhir]);

            if ($this->siswaId !== '') {
                $queryMasuk->where('user_id', $this->siswaId);
            }

            $dataMasuk = $queryMasuk->get()->groupBy('user_id');
        }

        // Ambil data izin keluar
        if (in_array($this->jenisIzin, ['semua', 'keluar'])) {

            $queryKeluar = IzinKeluar::with('user')
                ->whereBetween('created_at', [$awal, $akhir])
                ->whereIn('status', ['completed', 'late']);

            if ($this->siswaId !== '') {
                $queryKeluar->where('user_id', $this->siswaId);
            }

            $dataKeluar = $queryKeluar->get()->groupBy('user_id');
        }

        // Gabungkan ID siswa
        $semuaIzin = $dataMasuk->keys()
            ->merge($dataKeluar->keys())
            ->unique();

        $users = User::whereIn('id', $semuaIzin)
            ->orderBy('name')
            ->get();

        return $users->map(function ($user) use ($dataMasuk, $dataKeluar) {

            $masuk = $dataMasuk->get($user->id, collect());
            $keluar = $dataKeluar->get($user->id, collect());

            // Detail izin masuk
            $detailMasuk = $masuk->map(function ($izin) {
                return [
                    'tanggal' => $izin->created_at,
                    'jenis' => 'Izin Masuk',
                    'alasan' => $izin->alasan ?? '-',
                    'status' => 'Selesai',
                ];
            });

            // Detail izin keluar
            $detailKeluar = $keluar->map(function ($izin) {
                return [
                    'tanggal' => $izin->created_at,
                    'jenis' => 'Izin Keluar',
                    'alasan' => $izin->alasan ?? '-',
                    'status' => $izin->status,
                ];
            });

            // Gabungkan detail
            $detail = $detailMasuk->merge($detailKeluar)
                ->sortByDesc('tanggal')
                ->values();

            return [
                'user' => $user,
                'izin_masuk' => $masuk->count(),
                'izin_keluar' => $keluar->count(),
                'total' => $masuk->count() + $keluar->count(),
                'detail' => $detail,
            ];
        });
    }
    // Total pengajuan
    #[Computed()]
    public function totalPengajuan()
    {
        return $this->rekap->sum('total');
    }

    // Total izin masuk
    #[Computed()]
    public function totalIzinMasuk()
    {
        return $this->rekap->sum('izin_masuk');
    }

    // Total izin keluar
    #[Computed()]
    public function totalIzinKeluar()
    {
        return $this->rekap->sum('izin_keluar');
    }

    // Unduh PDF
    public function unduhPdf()
    {
        $data = $this->rekap;

        if ($data->isEmpty()) {
            $this->dispatch('rekap-kosong');
            return;
        }

        $namaBulan = Carbon::create()
            ->month((int) $this->bulan)
            ->translatedFormat('F');

        $namaJenis = match ($this->jenisIzin) {
            'masuk' => 'Izin Masuk',
            'keluar' => 'Izin Keluar',
            default => 'Semua Izin',
        };

        $pdf = Pdf::loadView('pdf.rekap-izin', [
            'rekap' => $data,
            'bulan' => $namaBulan,
            'tahun' => $this->tahun,
            'totalPengajuan' => $this->totalPengajuan,
            'totalIzinMasuk' => $this->totalIzinMasuk,
            'totalIzinKeluar' => $this->totalIzinKeluar,
            'jenisIzin' => $namaJenis,
        ])->setPaper('a4', 'portrait');

        $namaFile = 'rekap-izin-' .
            $this->jenisIzin . '-' .
            $this->tahun . '-' .
            \str_pad((string) $this->bulan, 2, '0', \STR_PAD_LEFT) . '.pdf';

        return response()->streamDownload(
            fn () => print($pdf->output()),
            $namaFile
        );
    }

};
?>


<div>
    {{-- Judul Halaman --}}
    <div class="pagetitle">
        <h1>Rekapitulasi Izin Siswa</h1>

        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item">
                    <a href="#">Home</a>
                </li>

                <li class="breadcrumb-item active">
                    Rekapitulasi Izin
                </li>
            </ol>
        </nav>
    </div>

    <section class="section">

        {{-- Filter Rekapitulasi --}}
        <div class="card">
            <div class="card-body">

                <h5 class="card-title">
                    Filter Rekapitulasi
                </h5>

                <div class="row g-3 align-items-end">

                    {{-- Filter Bulan --}}
                    <div class="col-12 col-sm-6 col-md-2">
                        <label class="form-label">
                            Bulan
                        </label>

                        <select wire:model.live="bulan" class="form-select">

                            @foreach ([
                            1 => 'Januari',
                            2 => 'Februari',
                            3 => 'Maret',
                            4 => 'April',
                            5 => 'Mei',
                            6 => 'Juni',
                            7 => 'Juli',
                            8 => 'Agustus',
                            9 => 'September',
                            10 => 'Oktober',
                            11 => 'November',
                            12 => 'Desember'
                            ] as $nomor => $nama)

                            <option value="{{ $nomor }}">
                                {{ $nama }}
                            </option>

                            @endforeach

                        </select>
                    </div>

                    {{-- Filter Tahun --}}
                    <div class="col-12 col-sm-6 col-md-2">
                        <label class="form-label">
                            Tahun
                        </label>

                        <select wire:model.live="tahun" class="form-select">

                            @for ($i = now()->year; $i >= now()->year - 5; $i--)

                            <option value="{{ $i }}">
                                {{ $i }}
                            </option>

                            @endfor

                        </select>
                    </div>

                    {{-- Filter Jenis Izin --}}
                    <div class="col-12 col-sm-6 col-md-3">
                        <label class="form-label">
                            Jenis Izin
                        </label>

                        <select wire:model.live="jenisIzin" class="form-select">

                            <option value="semua">
                                Semua Izin
                            </option>

                            <option value="masuk">
                                Izin Masuk
                            </option>

                            <option value="keluar">
                                Izin Keluar
                            </option>

                        </select>
                    </div>

                    {{-- Filter Siswa --}}
                    {{-- Filter Siswa dengan Alpine.js --}}
                    <div class="col-12 col-sm-6 col-md-3">
                        <label class="form-label">
                            Nama Siswa
                        </label>

                        <div x-data="{
                        open: false,
                        search: '',
                        selectedName: '{{ $siswaId ? optional($this->daftarSiswa->firstWhere('id', $siswaId))->name : 'Semua Siswa' }}',
                        selectedId: '{{ $siswaId }}',
                        
                        init() {
                            // Sinkron jika $siswaId berubah dari Livewire
                            $watch('$wire.siswaId', (value) => {
                                if (!value) {
                                    this.selectedName = 'Semua Siswa';
                                    this.selectedId = '';
                                }
                            });
                        }
                    }" class="position-relative" @click.away="open = false">

                            {{-- Input Trigger / Kotak Pencarian --}}
                            <div @click="open = !open"
                                class="form-control bg-white d-flex align-items-center justify-content-between cursor-pointer"
                                style="cursor: pointer; min-height: 38px;">
                                <span x-text="selectedName" class="text-truncate"></span>
                                <i class="bi bi-chevron-down small text-muted"></i>
                            </div>

                            {{-- Dropdown Menu --}}
                            <div x-show="open"
                                style="display: none; z-index: 1050; max-height: 250px; overflow-y: auto;"
                                class="position-absolute w-100 mt-1 bg-white border rounded shadow-sm">

                                {{-- Input Search di dalam Dropdown --}}
                                <div class="p-2 border-bottom sticky-top bg-white">
                                    <input type="text" x-model="search" placeholder="Ketik nama siswa..."
                                        class="form-control form-control-sm" @click.stop>
                                </div>

                                <div class="list-group list-group-flush">
                                    {{-- Opsi Semua Siswa --}}
                                    <button type="button"
                                        class="list-group-item list-group-item-action py-2 small text-start" @click="
                                            selectedName = 'Semua Siswa';
                                            selectedId = '';
                                            $wire.set('siswaId', '');
                                            open = false;
                                            search = '';
                                        ">
                                        <em>Semua Siswa</em>
                                    </button>

                                    {{-- Daftar Siswa dari Backend --}}
                                    @foreach ($this->daftarSiswa as $siswa)
                                    <button type="button"
                                        class="list-group-item list-group-item-action py-2 small text-start"
                                        x-show="search === '' || '{{ strtolower($siswa->name) }}'.includes(search.toLowerCase())"
                                        @click="
                                            selectedName = '{{ $siswa->name }}';
                                            selectedId = '{{ $siswa->id }}';
                                            $wire.set('siswaId', '{{ $siswa->id }}');
                                            open = false;
                                            search = '';
                                        ">
                                        {{ $siswa->name }}
                                    </button>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                    {{-- Tombol PDF --}}
                    <div class="col-12 col-md-2">

                        <button type="button" wire:click="unduhPdf" wire:loading.attr="disabled"
                            class="btn btn-sm p-2 btn-danger w-100">

                            <span wire:loading.remove wire:target="unduhPdf">
                                <i class="bi bi-file-earmark-pdf me-1"></i>
                                Unduh PDF
                            </span>

                            <span wire:loading wire:target="unduhPdf">
                                Memproses...
                            </span>

                        </button>

                    </div>

                </div>
            </div>
        </div>

        {{-- Ringkasan --}}
        <div class="row g-3 mb-3">

            {{-- Jumlah Siswa --}}
            <div class="col-12 col-md-6 col-lg-4">
                <div class="card info-card h-100">

                    <div class="card-body">

                        <h5 class="card-title">
                            Jumlah Siswa
                        </h5>

                        <div class="d-flex align-items-center">

                            <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                                <i class="bi bi-people"></i>
                            </div>

                            <div class="ps-3">

                                <h6>
                                    {{ $this->rekap->count() }}
                                </h6>

                                <span class="text-muted small">
                                    Siswa memiliki riwayat izin
                                </span>

                            </div>

                        </div>
                    </div>
                </div>
            </div>

            {{-- Total Pengajuan --}}
            <div class="col-12 col-md-6 col-lg-4">
                <div class="card info-card revenue-card h-100">

                    <div class="card-body">

                        <h5 class="card-title">
                            Total Pengajuan
                        </h5>

                        <div class="d-flex align-items-center">

                            <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                                <i class="bi bi-file-earmark-text"></i>
                            </div>

                            <div class="ps-3">

                                <h6>
                                    {{ $this->totalPengajuan }}
                                </h6>

                                <span class="text-muted small">
                                    {{ match ($jenisIzin) {
                                    'masuk' => 'Seluruh izin masuk',
                                    'keluar' => 'Seluruh izin keluar',
                                    default => 'Seluruh jenis izin',
                                    } }}
                                </span>

                            </div>

                        </div>
                    </div>
                </div>
            </div>

            {{-- Periode Laporan --}}
            <div class="col-12 col-md-12 col-lg-4">
                <div class="card info-card customers-card h-100">

                    <div class="card-body">

                        <h5 class="card-title">
                            Periode Laporan
                        </h5>

                        <div class="d-flex align-items-center">

                            <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                                <i class="bi bi-calendar-month"></i>
                            </div>

                            <div class="ps-3">

                                <h6>
                                    {{ Carbon::create()->month((int) $bulan)->translatedFormat('F') }}
                                </h6>

                                <span class="text-muted small">
                                    Tahun {{ $tahun }}
                                </span>

                            </div>

                        </div>
                    </div>
                </div>
            </div>

        </div>

        {{-- Tabel Rekapitulasi --}}
        <div class="card">
            <div class="card-body">

                <h5 class="card-title">
                    Rekapitulasi {{ match ($jenisIzin) {
                    'masuk' => 'Izin Masuk',
                    'keluar' => 'Izin Keluar',
                    default => 'Izin Siswa',
                    } }}
                </h5>

                <div class="table-responsive">

                    <table class="table table-hover align-middle">

                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Siswa</th>
                                <th>Kelas</th>

                                @if ($jenisIzin !== 'keluar')
                                <th>Izin Masuk</th>
                                @endif

                                @if ($jenisIzin !== 'masuk')
                                <th>Izin Keluar</th>
                                @endif

                                <th>Total Izin</th>
                                <th>Detail</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse ($this->rekap as $item)

                            <tr wire:key="rekap-{{ $item['user']->id }}">

                                <td>
                                    {{ $loop->iteration }}
                                </td>

                                <td>
                                    <strong>
                                        {{ $item['user']->name }}
                                    </strong>
                                </td>

                                <td>
                                    <strong>
                                        {{ $item['user']->kelas }}
                                    </strong>
                                </td>

                                @if ($jenisIzin !== 'keluar')
                                <td>
                                    <span class="badge bg-success">
                                        {{ $item['izin_masuk'] }}
                                    </span>
                                </td>
                                @endif

                                @if ($jenisIzin !== 'masuk')
                                <td>
                                    <span class="badge bg-primary">
                                        {{ $item['izin_keluar'] }}
                                    </span>
                                </td>
                                @endif

                                <td>
                                    <span class="badge bg-danger">
                                        {{ $item['total'] }}
                                    </span>
                                </td>

                                <td>
                                    <button type="button" wire:click="openModal({{ $item['user']->id }})"
                                        class="btn btn-sm btn-outline-primary">

                                        <i class="bi bi-eye"></i>

                                        <span class="d-none d-md-inline">
                                            Detail
                                        </span>

                                    </button>
                                </td>

                            </tr>

                            @empty

                            <tr>
                                <td colspan="{{ $jenisIzin === 'semua' ? 7 : 6 }}" class="text-center py-4">

                                    <i class="bi bi-inbox fs-1 text-muted"></i>

                                    <p class="text-muted mb-0">
                                        Belum ada data izin pada periode ini.
                                    </p>

                                </td>
                            </tr>

                            @endforelse

                        </tbody>

                        {{-- Total Keseluruhan --}}
                        @if ($this->rekap->isNotEmpty())

                        <tfoot>
                            <tr>

                                <th colspan="3">
                                    Total
                                </th>

                                @if ($jenisIzin !== 'keluar')
                                <th>
                                    {{ $this->totalIzinMasuk }}
                                </th>
                                @endif

                                @if ($jenisIzin !== 'masuk')
                                <th>
                                    {{ $this->totalIzinKeluar }}
                                </th>
                                @endif

                                <th>
                                    {{ $this->totalPengajuan }}
                                </th>

                                <th></th>

                            </tr>
                        </tfoot>

                        @endif

                    </table>

                </div>
            </div>
        </div>

        {{-- Modal Detail Siswa --}}
        @if ($showDetail)

        <div class="modal d-block" tabindex="-1" role="dialog" aria-modal="true" wire:keydown.escape.window="closeModal"
            style="background-color: rgba(0, 0, 0, 0.5);">

            <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">

                <div class="modal-content">

                    @foreach ($this->rekap as $item)

                    @if ($siswaDetailId == $item['user']->id)

                    {{-- Header --}}
                    <div class="modal-header">

                        <h5 class="modal-title">
                            Detail Izin - {{ $item['user']->name }}
                        </h5>

                        <button type="button" class="btn-close" wire:click="closeModal">
                        </button>

                    </div>

                    {{-- Body --}}
                    <div class="modal-body">

                        <p>
                            Nama Siswa:
                            <strong>
                                {{ $item['user']->name }}
                            </strong>
                        </p>

                        <p>
                            Periode:
                            <strong>
                                {{ Carbon::create()->month((int) $bulan)->translatedFormat('F') }}
                                {{ $tahun }}
                            </strong>
                        </p>

                        <p>
                            Jenis Izin:
                            <strong>
                                {{ match ($jenisIzin) {
                                'masuk' => 'Izin Masuk',
                                'keluar' => 'Izin Keluar',
                                default => 'Semua Izin',
                                } }}
                            </strong>
                        </p>

                        {{-- Ringkasan Detail --}}
                        <div class="row g-3 mb-3">

                            @if ($jenisIzin !== 'keluar')

                            <div class="{{ $jenisIzin === 'masuk' ? 'col-12' : 'col-6' }}">
                                <div class="border rounded p-3">

                                    <small class="text-muted">
                                        Izin Masuk
                                    </small>

                                    <h5 class="text-success mb-0">
                                        {{ $item['izin_masuk'] }}
                                    </h5>

                                </div>
                            </div>

                            @endif

                            @if ($jenisIzin !== 'masuk')

                            <div class="{{ $jenisIzin === 'keluar' ? 'col-12' : 'col-6' }}">
                                <div class="border rounded p-3">

                                    <small class="text-muted">
                                        Izin Keluar
                                    </small>

                                    <h5 class="text-primary mb-0">
                                        {{ $item['izin_keluar'] }}
                                    </h5>

                                </div>
                            </div>

                            @endif

                        </div>

                        {{-- Tabel Detail --}}
                        <div class="table-responsive">

                            <table class="table table-bordered table-hover align-middle">

                                <thead class="table-light">
                                    <tr>
                                        <th>No</th>
                                        <th>Tanggal</th>
                                        <th>Jenis Izin</th>
                                        <th>Alasan</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>

                                <tbody>

                                    @forelse ($item['detail'] as $detail)

                                    <tr>

                                        <td>
                                            {{ $loop->iteration }}
                                        </td>

                                        <td>
                                            {{ $detail['tanggal']->format('d-m-Y') }}
                                        </td>

                                        <td>
                                            {{ $detail['jenis'] }}
                                        </td>

                                        <td>
                                            {{ $detail['alasan'] }}
                                        </td>

                                        <td>
                                            {{ match ($detail['status']) {
                                            'pending' => 'Menunggu Persetujuan',
                                            'approved' => 'Disetujui',
                                            'rejected' => 'Ditolak',
                                            'outside' => 'Sedang Izin Keluar',
                                            'completed' => 'Kembali',
                                            'late' => 'Terlambat',
                                            'Selesai' => 'Selesai',
                                            default => ucfirst($detail['status']),
                                            } }}
                                        </td>

                                    </tr>

                                    @empty

                                    <tr>
                                        <td colspan="5" class="text-center">
                                            Tidak ada data izin.
                                        </td>
                                    </tr>

                                    @endforelse

                                </tbody>

                            </table>

                        </div>

                    </div>

                    {{-- Footer --}}
                    <div class="modal-footer">

                        <button type="button" wire:click="closeModal" class="btn btn-secondary">

                            Tutup

                        </button>

                    </div>

                    @endif

                    @endforeach

                </div>
            </div>
        </div>

        {{-- Backdrop --}}
        <div class="modal-backdrop fade show"></div>

        @endif

    </section>

    {{-- Notifikasi --}}
    @script
    <script>
        $wire.on('rekap-kosong', () => {
            Swal.fire({
                icon: 'info',
                title: 'Data Tidak Ditemukan',
                text: 'Tidak ada data izin pada periode dan filter yang dipilih.',
                confirmButtonText: 'Mengerti',
                confirmButtonColor: '#087f3f'
            });
        });
    </script>
    @endscript
</div>