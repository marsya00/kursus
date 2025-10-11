@extends('layouts.app')

@section('content')
<div class="container mx-auto max-w-2xl bg-white p-8 rounded shadow mt-28">
    <h1 class="text-2xl font-bold mb-6 text-center">Formulir Pendaftaran Kursus</h1>

    @if(session('success'))
        <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="mb-4 p-3 bg-red-100 text-red-700 rounded">
            <ul class="list-disc list-inside text-sm">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('daftar.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        {{-- Data Diri (tidak ada perubahan) --}}
        <div class="mb-4">
            <label class="block font-semibold mb-1">Nama Lengkap</label>
            <input type="text" name="nama" value="{{ old('nama') }}" class="w-full border rounded px-3 py-2" required>
        </div>
        <div class="mb-4">
            <label class="block font-semibold mb-1">Tanggal Lahir</label>
            <input type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir') }}" class="w-full border rounded px-3 py-2" required>
        </div>
        <div class="mb-4">
            <label class="block font-semibold mb-1">Alamat Lengkap</label>
            <textarea name="alamat" class="w-full border rounded px-3 py-2" rows="3" required>{{ old('alamat') }}</textarea>
        </div>
        <div class="mb-4">
            <label class="block font-semibold mb-1">Nomor HP / WhatsApp</label>
            <input type="text" name="no_hp" value="{{ old('no_hp') }}" class="w-full border rounded px-3 py-2" required>
        </div>
        <div class="mb-4">
            <label class="block font-semibold mb-1">Pendidikan Saat Ini</label>
            <input type="text" name="pendidikan" value="{{ old('pendidikan') }}" class="w-full border rounded px-3 py-2" required>
        </div>

        {{-- ====================================================== --}}
        {{-- BAGIAN YANG DIPERBAIKI (START) --}}
        {{-- ====================================================== --}}

        {{-- Program --}}
        <div class="mb-4">
            <label for="program_id" class="block font-semibold mb-1">Pilih Program</label>
            <select id="program_id" name="program_id" class="w-full border rounded px-3 py-2" required>
                <option value="" disabled selected>-- Pilih Program Kursus --</option>
                {{-- Loop data program dari controller --}}
                @foreach($programs as $program)
                    <option 
                        value="{{ $program->id }}" 
                        data-jadwal="{{ $program->jadwal_hari }}" {{-- Tambah data-attribute untuk jadwal --}}
                        {{ old('program_id') == $program->id ? 'selected' : '' }}>
                        {{ $program->nama }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- Jam Kursus --}}
        <div class="mb-4">
            <label class="block font-semibold mb-1">Jam Kursus yang Diinginkan</label>
            <select id="jam_program" name="jam_program" class="w-full border rounded px-3 py-2" required>
                <option value="" disabled selected>-- Pilih Program Dulu --</option>
                {{-- Opsi jam akan diisi oleh JavaScript --}}
            </select>
        </div>

        {{-- ====================================================== --}}
        {{-- BAGIAN YANG DIPERBAIKI (END) --}}
        {{-- ====================================================== --}}

        {{-- Bagian Pembayaran dan Persetujuan (tidak ada perubahan) --}}
        <div class="mb-4">
            <label class="block font-semibold mb-1">Metode Pembayaran</label>
            <P class="w-full border rounded px-3 py-2 bg-gray-100">Transfer Bank</P>
            <p class="text-sm mt-1 text-gray-600">Silakan transfer ke rekening: <br><strong>Bank BCA 1234567890 a.n. Kampung Inggris Pontianak</strong></p>
        </div>

        <div class="mb-4">
            <label class="block font-semibold mb-1">Upload Bukti Transfer</label>
            <input type="file" name="bukti_transfer" class="w-full border rounded px-3 py-2" accept="image/*,.pdf" required>
        </div>

        <div class="mb-6">
            <label class="block text-sm text-gray-700">
                <input type="checkbox" name="persetujuan" required class="mr-2">
                Dengan ini saya menyatakan bahwa informasi yang saya tuliskan di atas adalah benar...
            </label>
        </div>

        <div>
            <button type="submit" class="w-full bg-[#B0382E] hover:bg-[#B0382E] text-white font-semibold px-4 py-2 rounded">Setuju dan Daftar</button>
        </div>
    </form>
</div>

{{-- SCRIPT BARU YANG LEBIH DINAMIS --}}
<script>
document.addEventListener('DOMContentLoaded', function() {
    const programSelect = document.getElementById('program_id');
    const jamSelect = document.getElementById('jam_program');

    // Opsi jam default
    const defaultJamOptions = `
        <option value="" disabled selected>-- Pilih Jam --</option>
        <option value="08:00 - 09:30">08:00 - 09:30</option>
        <option value="10:00 - 11:30">10:00 - 11:30</option>
        <option value="13:00 - 14:30">13:00 - 14:30</option>
        <option value="15:00 - 16:30">15:00 - 16:30</option>
    `;

    function updateJamOptions() {
        // Ambil jadwal dari atribut data-jadwal
        const selectedOption = programSelect.options[programSelect.selectedIndex];
        const jadwal = selectedOption.getAttribute('data-jadwal');

        // Logika untuk mengubah opsi jam berdasarkan jadwal dari database
        if (jadwal === 'Intensive Morning') {
            jamSelect.innerHTML = '<option value="08:00 - 11:30" selected>08:00 - 11:30</option>';
        } else if (jadwal === 'Saturday') { // Sesuaikan dengan nilai di database Anda
            jamSelect.innerHTML = '<option value="08:00 - 16:30" selected>08:00 - 16:30</option>';
        } else {
            jamSelect.innerHTML = defaultJamOptions;
        }
    }

    // Panggil fungsi saat halaman pertama kali dimuat (jika ada old value)
    if (programSelect.value) {
        updateJamOptions();
    }

    // Panggil fungsi setiap kali pilihan program berubah
    programSelect.addEventListener('change', updateJamOptions);
});
</script>

@endsection