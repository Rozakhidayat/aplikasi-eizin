<?php

namespace App\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class IzinKeluar extends Model
{
    protected $fillable = [
        'user_id',
        'guru_id',
        'scanned_out_by',
        'scanned_in_by',
        'alasan',
        'durasi_izin',
        'qr_token',
        'catatan_guru',
        'status',
        'approved_at',
        'waktu_keluar',
        'batas_kembali',
        'waktu_kembali',
    ];

    protected $with = ['user', 'guru', 'workstation', 'guruKembali'];

        protected $casts = [
        'approved_at' => 'datetime',
        'waktu_keluar' => 'datetime',
        'batas_kembali' => 'datetime',
        'waktu_kembali' => 'datetime',
    ];

     // Relasi ke siswa
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Relasi ke Guru yang menyetujui
    public function guru()
    {
        return $this->belongsTo(User::class, 'guru_id');
    }

    // Relasi ke Petugas yang mencatat siswa keluar
    public function workstation()
    {
        return $this->belongsTo(User::class, 'scanned_out_by');
    }

    // Relasi ke Guru yang mencatat siswa kembali
    public function guruKembali()
    {
        return $this->belongsTo(User::class, 'scanned_in_by');
    }

    public function getStatusLabelAttribute()
    {
        return match ($this->status) {
            'pending' => 'Menunggu Persetujuan',
            'approved' => 'Disetujui',
            'rejected' => 'Ditolak',
            'outside' => 'Sedang Keluar',
            'completed' => 'Kembali',
            'late' => 'Terlambat',
            default => ucfirst($this->status),
        };

    }
}
