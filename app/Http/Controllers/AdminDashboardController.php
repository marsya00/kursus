<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CalonMember;

class AdminDashboardController extends Controller
{
    /**
     * Menampilkan halaman dashboard admin.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        // Ambil data members terbaru, misalnya 5 data terakhir
        $calonMembers = CalonMember::with('program')->latest()->paginate(5);

        return view('admin.dashboard', compact('calonMembers'));
    }
}
