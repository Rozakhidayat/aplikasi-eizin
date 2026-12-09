<?php

use Livewire\Component;
use App\Models\IzinKeluar;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

new class extends Component
{
    public array $durasi = [];

    public array $catatan = [];

    // Mengambil pengajuan yang masih menunggu persetujuan
    public function getPengajuansProperty()
    {
        return IzinKeluar::with('user')
            ->where('status', 'pending')
            ->latest()
            ->get();
    }

    // Menyetujui pengajuan
    public function setujui($id)
    {
        $this->validate([
            "durasi.$id" => 'required|integer|in:15,30,45,60,90,120',
        ], [
            "durasi.$id.required" => 'Silakan pilih durasi izin.',
            "durasi.$id.in" => 'Durasi izin tidak valid.',
        ]);

        DB::transaction(function () use ($id) {
            $izin = IzinKeluar::whereKey($id)
                ->lockForUpdate()
                ->firstOrFail();

            // Pastikan pengajuan masih menunggu
            if ($izin->status !== 'pending') {
                return;
            }

            $izin->update([
                'guru_id' => Auth::id(),
                'durasi_izin' => $this->durasi[$id],
                'qr_token' => Str::random(64),
                'approved_at' => now(),
                'status' => 'approved',
                'catatan_guru' => $this->catatan[$id] ?? null,
            ]);
        });

        unset($this->durasi[$id], $this->catatan[$id]);

        session()->flash(
            'success',
            'Pengajuan berhasil disetujui. QR Code sudah dibuat.'
        );
    }

   public function tolak($id)
    {
        $this->validate([
            "catatan.$id" => 'required|string|min:3|max:1000',
        ], [
            "catatan.$id.required" => 'Alasan penolakan wajib diisi.',
            "catatan.$id.min" => 'Catatan minimal 3 karakter.',
        ]);

        DB::transaction(function () use ($id) {
            $izin = IzinKeluar::whereKey($id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($izin->status !== 'pending') {
                return;
            }

            $izin->update([
                'guru_id' => Auth::id(),
                'status' => 'rejected',
                'catatan_guru' => $this->catatan[$id],
            ]);
        });

        unset($this->durasi[$id], $this->catatan[$id]);

        session()->flash(
            'success',
            'Pengajuan izin berhasil ditolak.'
        );
    }
   
};
?>

<div>
    <div class="pagetitle">
        <h1>Persetujuan Izin Keluar</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="#">Home</a></li>
                <li class="breadcrumb-item">Tables</li>
                <li class="breadcrumb-item active">Persetujuan</li>
            </ol>
        </nav>
    </div><!-- End Page Title -->

    <section class="section">
        <div class="row">
            <div class="col-lg-12">

                <div class="card">
                    <div class="card-body">

                        <div class="d-flex justify-content-between align-items-center mb-3 pt-3">
                            <h5 class="card-title mb-0">Daftar Menunggu Persetujuan</h5>
                        </div>

                        @if (session()->has('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                        @endif

                        <!-- Table with stripped rows -->
                        <div class="table-responsive">
                            <table class="table datatable mb-0 align-middle">
                                <thead>
                                    <tr>
                                        <th>Nama</th>
                                        <th>Tanggal</th>
                                        <th>Alasan</th>
                                        <th style="min-width: 160px;">Durasi Izin</th>
                                        <th style="min-width: 200px;">Catatan Guru (optional) </th>
                                        <th class="text-center" style="min-width: 170px;">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($this->pengajuans as $izin)
                                    <tr>
                                        <td class="fw-bold">{{ $izin->user->name ?? 'Siswa tidak ditemukan' }}</td>
                                        <td>{{ $izin->created_at->locale('id')->isoFormat('D MMMM YYYY') }}</td>
                                        <td>{{ $izin->alasan }}</td>
                                        <td>
                                            <select wire:model="durasi.{{ $izin->id }}"
                                                class="form-select form-select-sm">
                                                <option value="">Pilih durasi</option>
                                                <option value="15">15 Menit</option>
                                                <option value="30">30 Menit</option>
                                                <option value="45">45 Menit</option>
                                                <option value="60">1 Jam</option>
                                                <option value="90">1 Jam 30 Menit</option>
                                                <option value="120">2 Jam</option>
                                            </select>
                                            @error('durasi.' . $izin->id)
                                            <div class="text-danger small mt-1">
                                                {{ $message }}
                                            </div>
                                            @enderror
                                        </td>
                                        <td>
                                            <textarea wire:model="catatan.{{ $izin->id }}"
                                                class="form-control form-control-sm" rows="1"
                                                placeholder="Catatan..."></textarea>
                                            @error('catatan.' . $izin->id)
                                            <div class="text-danger small mt-1">
                                                {{ $message }}
                                            </div>
                                            @enderror
                                        </td>
                                        <td class="text-center">
                                            <div
                                                class="d-flex gap-1 justify-content-center align-items-center flex-nowrap">
                                                {{-- Tombol Setujui --}}
                                                <button type="button" wire:click="setujui({{ $izin->id }})"
                                                    wire:loading.attr="disabled"
                                                    class="btn btn-sm btn-success d-inline-flex align-items-center justify-content-center"
                                                    title="Setujui">
                                                    <i class="bi bi-check-lg"></i>
                                                    <span class="d-none d-md-inline ms-1">Setujui</span>
                                                </button>

                                                {{-- Tombol Tolak --}}
                                                <button type="button" onclick="konfirmasiTolak({{ $izin->id }})"
                                                    class="btn btn-sm btn-danger d-inline-flex align-items-center justify-content-center"
                                                    title="Tolak">
                                                    <i class="bi bi-x-lg"></i>
                                                    <span class="d-none d-md-inline ms-1">Tolak</span>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="6" class="text-center py-4 text-muted">
                                            Belum ada pengajuan izin keluar yang menunggu persetujuan.
                                        </td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                        <!-- End Table with stripped rows -->

                    </div>
                </div>

            </div>
        </div>
    </section>

    <script>
        function konfirmasiTolak(id) {
            Swal.fire({
                title: 'Tolak Izin?',
                text: 'Apakah kamu yakin ingin menolak pengajuan izin keluar ini?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc3545',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, Tolak',
                cancelButtonText: 'Batal',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    @this.call('tolak', id);
                }
            });
        }
    </script>

</div>