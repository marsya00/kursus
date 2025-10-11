<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Member;
use App\Models\CalonMember;
use Illuminate\Support\Facades\DB; // Import DB Facade untuk transaction

class CalonMemberController extends Controller
{
    // app/Http/Controllers/CalonMemberController.php

    public function konfirmasi($id)
    {
        // 1. Ambil data calon member BESERTA relasi programnya
        $calonMember = CalonMember::with('program')->findOrFail($id);

        // Gunakan transaction untuk memastikan kedua operasi (create & update) berhasil
        DB::transaction(function () use ($calonMember) {
            
            // 2. Ambil atribut yang namanya sama antara CalonMember dan Member
            $memberAttributes = $calonMember->only([
                'nama', 'tanggal_lahir', 'alamat', 'no_hp', 'pendidikan',
                'jam_program', 'bukti_transfer'
            ]);

            // 3. Tambahkan NAMA PROGRAM secara manual ke dalam array dari relasi
            // Ini adalah langkah kunci untuk memperbaiki error
            if ($calonMember->program) {
                $memberAttributes['program'] = $calonMember->program->nama;
            } else {
                // Fallback jika karena suatu hal program tidak ditemukan
                $memberAttributes['program'] = 'Program Tidak Ditemukan';
            }

            // 4. Buat record baru di tabel Member menggunakan data yang sudah lengkap
            Member::create($memberAttributes);

            // 5. Ubah status di calon member
            $calonMember->status = 'diterima';
            $calonMember->save();
        });

        return redirect()->back()->with('success', 'Pendaftaran berhasil dikonfirmasi.');
    }

    /**
     * Metode destroy Anda sudah bagus, tidak perlu diubah.
     */
    public function destroy($id)
    {
        $calonMember = CalonMember::findOrFail($id);
        $calonMember->delete();

        return redirect()->back()->with('success', 'Pendaftaran berhasil dihapus.');
    }
}