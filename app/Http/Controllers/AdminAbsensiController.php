<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Member;
use App\Models\Absensi;
use Carbon\Carbon;

class AdminAbsensiController extends Controller
{
    // tampilkan halaman absensi untuk tanggal tertentu (default hari ini)
    public function index(Request $request)
    {
        // gunakan timezone Pontianak
        $tz = 'Asia/Pontianak';

        // ambil tanggal dari query ?date=YYYY-MM-DD, default hari ini
        $date = $request->query('date')
            ? Carbon::parse($request->query('date'), $tz)->toDateString()
            : Carbon::now($tz)->toDateString();

        // Ambil semua members bersama absensi untuk tanggal yang dipilih
        $members = Member::with(['absensis' => function ($q) use ($date) {
            $q->whereDate('tanggal_absensi', $date)->orderByDesc('tanggal_absensi');
        }])->orderBy('nama')->get();

        return view('admin.absensi', compact('members', 'date'));
    }

    // simpan atau ubah absensi untuk member pada tanggal tertentu
    public function store(Request $request, $memberId)
    {
        $tz = 'Asia/Pontianak';
        $request->validate([
            'status' => 'required|string', // atau in:Hadir,Sakit,Alpa,Izin
            'date' => 'nullable|date',
        ]);

        // gunakan tanggal dari input (jika ada) atau hari ini
        $date = $request->input('date')
            ? Carbon::parse($request->input('date'), $tz)->toDateString()
            : Carbon::now($tz)->toDateString();

        // Jika kamu mengubah tanggal_absensi jadi datetime dan ingin menyimpan waktu:
        // $datetime = Carbon::now($tz)->toDateTimeString();

        // update jika sudah ada, create jika belum (prevent duplicate)
        Absensi::updateOrCreate(
            [
                'member_id' => $memberId,
                'tanggal_absensi' => $date,
            ],
            [
                'status' => $request->status,
                // jika kolom datetime: 'tanggal_absensi' => $datetime,
            ]
        );

        return redirect()->route('admin.absensi', ['date' => $date])
                         ->with('success', 'Absensi tersimpan untuk ' . $date);
    }
}
