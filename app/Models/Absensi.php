<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Absensi extends Model
{
    use HasFactory;

    // Nama tabel (opsional)
    protected $table = 'absensis';

    // Field yang bisa diisi massal
    protected $fillable = [
        'member_id',
        'tanggal_absensi',
        'status',
    ];

    /**
     * Relasi ke member (Many-to-One)
     * Banyak absensi dimiliki oleh satu member
     */
    public function member()
    {
        return $this->belongsTo(Member::class, 'member_id');
    }
}
