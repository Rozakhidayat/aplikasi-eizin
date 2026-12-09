<?php

use Livewire\Component;
use App\Models\IzinMasuk;
use Livewire\WithPagination;
use Livewire\Attributes\Computed;
use Illuminate\Support\Facades\Auth;
new class extends Component
{
    use WithPagination;
    
    #[Computed()]
    public function riwayatMasuk()
    {
        return IzinMasuk::where('user_id', Auth::id())
            ->latest()
            ->paginate(10);
    }
};
?>

<div>
    <div class="pagetitle">
        <h1>History</h1>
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
                            <h5 class="card-title mb-0">Riwayat Izin Masuk</h5>
                        </div>

                        <!-- Table with stripped rows wrapped securely for mobile -->
                        <div class="table-responsive w-100 overflow-x-auto">
                            <table class="table mb-0 align-middle text-nowrap text-md-nowrap">
                                <thead>
                                    <tr>
                                        <th>Tanggal</th>
                                        <th>Alasan</th>
                                        <th>Status Pemeriksaan</th>
                                        <th>QR Code</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($this->riwayatMasuk as $izin)
                                    <tr>
                                        <td>{{ $izin->tanggal_izin->translatedFormat('d F Y') }}</td>
                                        <td class="text-wrap" style="min-width: 150px;">{{ $izin->alasan }}</td>
                                        <td>
                                            @if ($izin->scanned_at)
                                            <span class="badge bg-success">
                                                Sudah Dipindai
                                            </span>
                                            @else
                                            <span class="badge bg-danger text-white">
                                                Belum Dipindai
                                            </span>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="d-flex gap-2 align-items-center flex-nowrap">
                                                @if (!empty($izin->scanned_at))
                                                <span class="text-muted fst-italic small">Sudah Digunakan</span>
                                                @else
                                                <a wire:navigate href="{{ route('siswa/detail-masuk', $izin->id) }}"
                                                    class="btn btn-sm btn-primary">
                                                    <i class="bi bi-qr-code"></i> Lihat QR
                                                </a>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="4" class="text-center py-4">No izin found.</td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                            <div class="mt-3">
                                {{ $this->riwayatMasuk->links() }}
                            </div>
                        </div>
                        <!-- End Table with stripped rows -->
                    </div>
                </div>

            </div>
        </div>
    </section>
</div>