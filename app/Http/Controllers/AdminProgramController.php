<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Program;
use App\Models\Bundle;
use App\Models\Cabang;

class AdminProgramController extends Controller
{
    /**
     * Display a listing of programs.
    **/
    public function index()
    {
        $programs = Program::with('bundles', 'cabang')->latest()->get();
        return view('admin.program', compact('programs'));
    }

    /**
     * Show the form for creating a new program.
    **/
    public function create()
    {
        // Pass all bundles and cabangs to the view so user can select
        $bundles = Bundle::all();
        $cabangs = Cabang::all();
        return view('admin.buatprogram', compact('bundles', 'cabangs'));
    }

    /**
     * Store a newly created program in storage.
    **/
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'jadwal_hari' => 'required|string|max:255',
            'harga_registrasi' => 'required|numeric|min:0',
            'harga_langganan_bulanan' => 'required|numeric|min:0',
            'cabang_id' => 'required|exists:cabangs,id',
            'bundle_harga.*' => 'nullable|numeric|min:0', // harga bundle per program
        ]);

        // Create the program
        $program = Program::create($validated);

        // Save bundle prices into pivot table
        if ($request->has('bundle_harga')) {
            foreach ($request->bundle_harga as $bundleId => $harga) {
                if ($harga !== null && $harga !== '') {
                    $program->bundles()->attach($bundleId, ['harga_bundle' => $harga]);
                }
            }
        }

        return redirect()->route('admin.program') // match your manual route
                         ->with('success', 'Program berhasil ditambahkan');
    }

    /**
     * Show the form for editing a program.
    **/
    public function edit($id)
    {
        $program = Program::with('bundles')->findOrFail($id);
        $bundles = Bundle::all();
        $cabangs = Cabang::all();
        return view('admin.editprogram', compact('program', 'bundles', 'cabangs'));
    }

    /**
     * Update the specified program in storage.
    **/
    public function update(Request $request, $id)
    {
        $program = Program::findOrFail($id);

        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'jadwal_hari' => 'required|string|max:255',
            'harga_registrasi' => 'required|numeric|min:0',
            'harga_langganan_bulanan' => 'required|numeric|min:0',
            'cabang_id' => 'required|exists:cabangs,id',
            'bundle_harga.*' => 'nullable|numeric|min:0',
        ]);

        $program->update($validated);

        // Sync bundle prices into pivot
        $syncData = [];
        foreach ($request->bundle_harga ?? [] as $bundleId => $harga) {
            if ($harga !== null && $harga !== '') {
                $syncData[$bundleId] = ['harga_bundle' => $harga];
            }
        }
        $program->bundles()->sync($syncData);

        return redirect()->route('admin.program') // match your manual route
                         ->with('success', 'Program berhasil diperbarui');
    }

    /**
     * Remove a program from storage.
    **/
    public function destroy($id)
    {
        $program = Program::findOrFail($id);
        $program->bundles()->detach(); // detach pivot first
        $program->delete();

        return redirect()->route('admin.program')
                         ->with('success', 'Program berhasil dihapus');
    }
}
