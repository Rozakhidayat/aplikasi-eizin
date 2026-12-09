<?php

namespace App\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class IzinMasuk extends Model
{
    protected $fillable = [
        'user_id',
        'alasan',
        'tanggal_izin',
        'qr_token',
        'scanned_by',
        'scanned_at',
    ];

     protected $casts = [
        'tanggal_izin' => 'date',
        'scanned_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function workstation()
    {
        return $this->belongsTo(User::class, 'scanned_by');
    }

}
