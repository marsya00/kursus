<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Bundle;

class BundleSeeder extends Seeder
{
    public function run(): void
    {
        $bundles = [
            ['nama_bundle' => '3 Bulan', 'durasi_bulan' => 3],
            ['nama_bundle' => '6 Bulan', 'durasi_bulan' => 6],
            ['nama_bundle' => '10 Bulan', 'durasi_bulan' => 10],
        ];

        foreach ($bundles as $bundle) {
            Bundle::updateOrCreate(['durasi_bulan' => $bundle['durasi_bulan']], $bundle);
        }
    }
}
