<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Bundle extends Model
{
    protected $fillable = ['nama_bundle', 'durasi_bulan'];

    public function programs()
    {
        return $this->belongsToMany(Program::class, 'program_bundle')
                    ->withPivot('harga_bundle')
                    ->withTimestamps();
    }
}
