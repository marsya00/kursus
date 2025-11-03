<?php

namespace App\Http\Controllers;

use App\Models\CalonMember;
use Illuminate\Http\Request;
use App\Models\Member;
use App\Models\Program;
use App\Models\Cabang;


class DaftarController extends Controller
{
    // Tampilkan halaman form pendaftaran
    public function index()
    {
        $programs = Program::all();
        $cabangs = Cabang::all();
        return view('daftar.index', compact('programs', 'cabangs'));
    }

    // Simpan data dari form pendaftaran
    public function store(Request $request)
{
    $validated = $request->validate([
        'nama' => 'required|string|max:100',
        'tanggal_lahir' => 'required|date',
        'alamat' => 'required|string',
        'no_hp' => 'required|string',
        'pendidikan' => 'required|string',
        'cabang_id' => 'required|exists:cabangs,id',
        'program_id' => 'required|exists:programs,id',
        'jam_program' => 'required|string',
        'bukti_transfer' => 'required|file|mimes:jpg,jpeg,png,pdf|max:2048',
        'persetujuan' => 'accepted',
    ]);

    // Upload file dan simpan ke storage
    $path = $request->file('bukti_transfer')->store('bukti_transfer', 'public');
    $validated['bukti_transfer'] = $path;

    // Simpan ke database
    CalonMember::create($validated);

    return redirect()
        ->route('daftar')
        ->with('success', 'Pendaftaran berhasil! Kami akan menghubungi Anda segera.');
}

}
