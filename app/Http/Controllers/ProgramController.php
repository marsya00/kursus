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
        // Ambil semua data program dari database, urut terbaru dulu
        $programs = Program::orderBy('created_at', 'desc')->get();

        // Kirim data ke view resources/views/program.blade.php
        return view('program', compact('programs'));
    }
}
