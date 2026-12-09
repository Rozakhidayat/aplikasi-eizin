<?php

use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Auth;



new class extends Component
{
    use WithPagination;


    public string $filterStatus = '';

    public function updatingFilterStatus()
    {
        $this->resetPage();
    }

    public function getRiwayatProperty()
    {
        $query = \App\Models\IzinKeluar::query()
            ->where('user_id', Auth::id());

        if ($this->filterStatus) {
            $query->where('status', $this->filterStatus);
        }

        return $query->latest()->paginate(10);
    }
};
?>

<div>
    <div class="pagetitle">
        <h1>History Keluar</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="#">Home</a></li>
                <li class="breadcrumb-item">Tables</li>
                <li class="breadcrumb-item active">Data</li>
            </ol>
        </nav>
    </div><!-- End Page Title -->

    <section class="section">
        <div class="row">
            <div class="col-lg-12">

                <div class="card">
                    <div class="card-body">
                        <div
                            class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-2 mb-3">
                            <h5 class="card-title mb-0">Riwayat Izin Keluar</h5>

                            <div
                                class="user-toolbar d-flex align-items-center justify-content-end gap-2 flex-wrap w-30 w-md-auto">
                                <select wire:model.live="filterStatus" class="form-select">
                                    <option value="">Semua Status</option>
                                    <option value="pending">Menunggu Persetujuan</option>
                                    <option value="approved">Disetujui</option>
                                    <option value="rejected">Ditolak</option>
                                    <option value="outside">Sedang Izin Keluar</option>
                                    <option value="completed">Selesai</option>
                                    <option value="late">Terlambat</option>
                                </select>
                            </div>
                        </div>

                        <!-- Table with stripped rows -->
                        <div class="table-responsive">
                            <table class="table datatable mb-0 align-middle">
                                <thead>
                                    <tr>
                                        <th>Tanggal</th>
                                        <th>Alasan</th>
                                        <th>Status</th>
                                        <th>Catatan Guru</th>
                                        <th>QR Code</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($this->riwayat as $izin)
                                    <tr>
                                        <td>{{ $izin->created_at->translatedFormat('j F Y') }}</td>
                                        <td>{{ $izin->alasan }}</td>
                                        <td>
                                            @if ($izin->status === 'pending')
                                            <span class="badge bg-warning text-dark">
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
                                            <span class="badge bg-primary">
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
                                            @endif
                                        </td>
                                        <td>
                                            @if (!empty($izin->catatan_guru))
                                            <span class="text-dark">{{ $izin->catatan_guru }}</span>
                                            @else
                                            <span class="text-muted fst-italic small">-</span>
                                            @endif
                                        </td>

                                        <td>
                                            @if (in_array($izin->status, ['approved', 'outside']))
                                            <button type="button" class="btn btn-sm btn-success" data-bs-toggle="modal"
                                                data-bs-target="#qrIzin{{ $izin->id }}">
                                                <i class="fas fa-qrcode"></i>
                                                Lihat QR
                                            </button>
                                            @elseif (in_array($izin->status, ['completed', 'late']))
                                            <span class="text-muted text-muted fst-italic small">Sudah Digunakan</span>
                                            @elseif ($izin->status === 'rejected')
                                            <span class="text-danger fst-italic small">
                                                <i class="bi bi-x-circle me-1"></i>
                                                Izin Ditolak
                                            </span>
                                            @else
                                            <span class="badge bg-primary"><i class="bi bi-hourglass-split"></i>
                                                Menunggu</span>
                                            @endif
                                        </td>
                                        <div class="modal fade" id="qrIzin{{ $izin->id }}" tabindex="-1"
                                            wire:ignore.self>
                                            <div class="modal-dialog modal-dialog-centered">
                                                <div class="modal-content">

                                                    <div class="modal-header bg-success text-white">
                                                        <h5 class="modal-title">QR Code Izin Keluar</h5>

                                                        <button type="button" class="btn-close"
                                                            data-bs-dismiss="modal"></button>
                                                    </div>

                                                    <div class="modal-body text-center">



                                                        <img class="mx-auto"
                                                            src="{{ route('siswa.izin-keluar.qr', $izin->id) }}"
                                                            alt="QR Code Izin Keluar" width="250" height="250">

                                                        <p class="mt-3 mb-1">
                                                            <strong>Durasi Izin:</strong>
                                                            {{ $izin->durasi_izin }} menit
                                                        </p>

                                                        <p class="text-muted small">
                                                            Tunjukkan QR Code ini kepada Petugas saat akan keluar
                                                            sekolah.
                                                        </p>

                                                    </div>

                                                    <div class="modal-footer">

                                                        
                                                        <button type="button" class="btn btn-secondary"
                                                            data-bs-dismiss="modal">
                                                            Tutup
                                                        </button>

                                                    </div>

                                                </div>
                                            </div>
                                        </div>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="6" class="text-center py-3">Data Tidak ditemukan</td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                        <!-- End Table with stripped rows -->

                        <!-- Pagination Links -->
                        <div class="mt-3">
                            {{ $this->riwayat->links() }}
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </section>
</div>