<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Member extends Model
{
    use HasFactory;

    // Nama tabel (opsional, Laravel akan otomatis pakai 'members')
    protected $table = 'members';

    // Field yang bisa diisi massal
    protected $fillable = [
        'nama',
        'tanggal_lahir',
        'alamat',
        'no_hp',
        'pendidikan',
        'program',
        'jam_program',
        'bukti_transfer',
    ];

    /**
     * Relasi ke absensi (One-to-Many)
     * Satu member punya banyak absensi
     */
    public function absensis()
    {
        return $this->hasMany(Absensi::class, 'member_id');
    }
}
