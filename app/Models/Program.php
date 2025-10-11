<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Program extends Model
{
    protected $fillable = [
        'nama',
        'jadwal_hari',
        'harga_registrasi',
        'harga_langganan_bulanan',
    ];

    // relasi ke bundles lewat pivot
    public function bundles()
    {
        return $this->belongsToMany(Bundle::class, 'program_bundle')
                    ->withPivot('harga_bundle')
                    ->withTimestamps();
    }
}
