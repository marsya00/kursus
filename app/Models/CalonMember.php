<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CalonMember extends Model
{
    protected $fillable = [
        'nama',
        'tanggal_lahir',
        'alamat',
        'no_hp',
        'pendidikan',
        'program_id',
        'bundle_id', // bundle chosen by calon member
        'jam_program',
        'bukti_transfer',
        'status',
    ];

    /**
     * Relasi ke Program
     */
    public function program()
    {
        return $this->belongsTo(Program::class, 'program_id');
    }

    /**
     * Relasi ke Bundle yang dipilih calon member
     */
    public function bundle()
    {
        return $this->belongsTo(Bundle::class);
    }
}
