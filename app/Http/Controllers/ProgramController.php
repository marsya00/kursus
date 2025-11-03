<?php

namespace App\Http\Controllers;

use App\Models\Program;
use Illuminate\Http\Request;

class ProgramController extends Controller
{
    /**
     * Menampilkan semua program di halaman publik.
     */
    public function index()
    {
        // Ambil program dari cabang Podomoro saja, urut berdasarkan urutan khusus, dengan relasi bundles
        $cabangPodomoro = \App\Models\Cabang::where('nama_cabang', 'Podomoro')->first();
        if ($cabangPodomoro) {
            $programs = Program::where('cabang_id', $cabangPodomoro->id)
                              ->with('bundles')
                              ->get()
                              ->sortBy(function ($program) {
                                  // Urutan khusus: Reguler dulu, lalu Intensive, lalu Online
                                  $order = [
                                      'Reguler 2x' => 1,
                                      'Reguler 3x' => 2,
                                      'Reguler 5x' => 3,
                                      'Intensive Morning Class' => 4,
                                      'Intensive Full-day Class' => 5,
                                      'Online Class' => 6,
                                  ];
                                  return $order[$program->nama] ?? 999;
                              });
        } else {
            $programs = collect(); // Jika cabang tidak ditemukan, return empty collection
        }

        // Kirim data ke view resources/views/program.blade.php
        return view('program', compact('programs'));
    }
}
