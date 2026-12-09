<?php

use BaconQrCode\Writer;
use App\Models\IzinMasuk;
use App\Models\IzinKeluar;
use Barryvdh\DomPDF\Facade\Pdf;
use BaconQrCode\Encoder\Encoder;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use BaconQrCode\Renderer\GDLibRenderer;
use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Common\ErrorCorrectionLevel;
use BaconQrCode\Renderer\Image\PngImageBackEnd;
use BaconQrCode\Renderer\Image\SvgImageBackEnd;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;

Route::get('/', function () {
    return view('home');
});


Route::livewire('/profile', 'profile.index')->name('/profile');
Route::livewire('/forgot-password', 'auth.forgot-password')->name('password.request');
Route::livewire('/reset-password/{token}', 'auth.reset-password')
    ->name('password.reset');

Route::group(['middleware' => 'guest'], function(){
Route::livewire('/login', 'auth.login')->name('login');
});

Route::middleware(['auth', 'role:Admin'])->group(function () {
    Route::livewire('/admin/dashboard', 'admin.dashboard')->name('admin/dashboard');
    Route::livewire('/users', 'admin.user.index')->name('users');
    Route::livewire('/admin/rekap/izin', 'admin.rekap.izin')->name('admin/rekap/izin');
});


Route::middleware(['auth', 'role:Guru'])->group(function () {
    Route::livewire('/guru/dashboard', 'guru.dashboard')->name('guru/dashboard');
    Route::livewire('/approvalIzinKeluar', 'guru.izin-keluar')->name('approvalIzinKeluar');
    Route::livewire('/guru/scan-kembali', 'guru.scan-kembali')->name('guru/scan-kembali');
});

Route::middleware(['auth', 'role:Workstation'])->group(function () {
    Route::livewire('/dashboard/workstation', 'workstation.dashboard')->name('dashboard/workstation');
    Route::livewire('/workstation/izin-masuk/scan', 'workstation.izin-masuk.scan')->name('workstation/izin-masuk/scan');
   Route::get('/siswa/izin-masuk/{izin}/surat', function ($izinId) {
    $izin = App\Models\IzinMasuk::with(['user', 'workstation'])->findOrFail($izinId);

    abort_unless(
        $izin->user_id === Auth::id()
        || Auth::user()?->role?->name === 'Workstation',
        403
    );

    // Load view PDF khusus thermal izin masuk
    $pdf = Barryvdh\DomPDF\Facade\Pdf::loadView('workstation.izin-masuk.pdf', [
        'izin' => $izin,
    ])->setPaper([0, 0, 164.41, 283.46]); // Lebar 58mm (164.41pt) x Tinggi 360pt

    // Tampilkan sebagai preview inline di browser (bukan download otomatis)
    return $pdf->stream('Surat-Izin-Masuk-' . $izin->id . '.pdf');
})->name('workstation.izin-masuk.pdf');

    // Route Surat Izin Keluar PDF
Route::get('/siswa/izin-keluar/{izin}/surat', function (IzinKeluar $izin) {

    // Pastikan surat hanya bisa diunduh oleh pemilik izin.
    abort_unless(
        $izin->user_id === Auth::id()
        || Auth::user()?->role?->name === 'Workstation',
        403
    );

    // Surat hanya tersedia jika izin sudah disetujui.
    abort_unless(
        in_array($izin->status, [
            'approved',
            'outside',
            'completed',
            'late',
        ]),
        403,
        'Surat izin belum tersedia.'
    );

    // Pastikan token QR tersedia.
    abort_unless($izin->qr_token, 404, 'QR Code tidak tersedia.');

    // Ambil data relasi.
    $izin->load(['user', 'guru', 'workstation']);

    // Buat QR Code matrix.
    $matrix = Encoder::encode(
        $izin->qr_token,
        ErrorCorrectionLevel::M(),
        'UTF-8'
    )->getMatrix();

    $pdf = Pdf::loadView('students.surat.izin-keluar', [
        'izin'   => $izin,
        'matrix' => $matrix,
    ])->setPaper([0, 0, 164.41, 280]); 

    return $pdf->stream('Surat-Izin-Keluar-' . $izin->id . '.pdf');

})->name('siswa.izin-keluar.surat');


    Route::livewire('/workstation/izin-keluar/scan', 'workstation.izin-keluar.scan')->name('workstation/izin-keluar/scan');
});


Route::middleware(['auth', 'role:Siswa'])->group(function () {
    Route::livewire('/siswa/dashboard', 'students.dashboard')->name('siswa/dashboard');
    Route::livewire('/siswa/izin-masuk', 'students.izin-masuk')->name('siswa/izin-masuk');
    Route::livewire('/siswa/izin-keluar', 'students.izin-keluar')->name('siswa/izin-keluar');
    Route::get('/siswa/izin-masuk/{izin}/qr', function (IzinMasuk $izin) {

        abort_unless($izin->user_id === Auth::id(), 403);

        $url = route('workstation/izin-masuk/scan', [
            'token' => $izin->qr_token
        ]);

        $renderer = new ImageRenderer(
            new RendererStyle(200),
            new SvgImageBackEnd()
        );

        $writer = new Writer($renderer);

        return response($writer->writeString($url))
            ->header('Content-Type', 'image/svg+xml');

    })->name('siswa.izin-masuk.qr');

    Route::get('/siswa/izin-keluar/{izin}/qr', function (IzinKeluar $izin) {

    // Pastikan QR hanya bisa dilihat oleh pemilik pengajuan
    abort_unless($izin->user_id === Auth::id(), 403);

    // QR hanya tersedia jika sudah disetujui atau sedang izin keluar
    abort_unless(
        in_array($izin->status, ['approved', 'outside']),
        403,
        'QR Code belum tersedia.'
    );

    abort_unless($izin->qr_token, 404);

    // Isi QR berupa token unik
    $renderer = new ImageRenderer(
        new RendererStyle(200),
        new SvgImageBackEnd()
    );

    $writer = new Writer($renderer);

    return response($writer->writeString($izin->qr_token))
        ->header('Content-Type', 'image/svg+xml');

})->name('siswa.izin-keluar.qr');



    Route::livewire('/siswa/history-masuk', 'students.history-masuk')->name('siswa/history-masuk');
    Route::livewire('/siswa/history-keluar', 'students.history-keluar')->name('siswa/history-keluar');
    Route::livewire('/siswa/detail-masuk/{izin}', 'students.detail-masuk')->name('siswa/detail-masuk');

});



