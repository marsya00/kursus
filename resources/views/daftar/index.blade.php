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

        {{-- Cabang --}}
        <div class="mb-4">
            <label for="cabang_id" class="block font-semibold mb-1">Pilih Cabang</label>
            <select id="cabang_id" name="cabang_id" class="w-full border rounded px-3 py-2" required>
                <option value="" disabled selected>-- Pilih Cabang --</option>
                {{-- Loop data cabang dari controller --}}
                @foreach($cabangs as $cabang)
                    <option
                        value="{{ $cabang->id }}"
                        {{ old('cabang_id') == $cabang->id ? 'selected' : '' }}>
                        {{ $cabang->nama_cabang }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- Program --}}
        <div class="mb-4">
            <label for="program_id" class="block font-semibold mb-1">Pilih Program</label>
            <select id="program_id" name="program_id" class="w-full border rounded px-3 py-2" required>
                <option value="" disabled selected>-- Pilih Cabang Dulu --</option>
                {{-- Loop data program dari controller --}}
                @foreach($programs as $program)
                    <option
                        value="{{ $program->id }}"
                        data-jadwal="{{ $program->jadwal_hari }}" {{-- Tambah data-attribute untuk jadwal --}}
                        data-cabang="{{ $program->cabang_id }}"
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
    const cabangSelect = document.getElementById('cabang_id');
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

    function filterPrograms() {
        const selectedCabangId = cabangSelect.value;
        const programOptions = programSelect.querySelectorAll('option');

        // Reset program select
        programSelect.innerHTML = '<option value="" disabled selected>-- Pilih Program Kursus --</option>';

        // Filter dan tampilkan program berdasarkan cabang yang dipilih
        programOptions.forEach(option => {
            if (option.value && option.getAttribute('data-cabang') === selectedCabangId) {
                programSelect.appendChild(option.cloneNode(true));
            }
        });

        // Reset jam select
        jamSelect.innerHTML = '<option value="" disabled selected>-- Pilih Program Dulu --</option>';
    }

    function updateJamOptions() {
        // Ambil nama program dari selected option
        const selectedOption = programSelect.options[programSelect.selectedIndex];
        const programName = selectedOption ? selectedOption.textContent.trim() : null;

        // Logika untuk mengubah opsi jam berdasarkan nama program
        if (programName === 'Intensive Morning Class') {
            jamSelect.innerHTML = '<option value="08:30 - 11:45" selected>08:30 - 11:45</option>';
        } else if (programName === 'Intensive Full-day Class') {
            jamSelect.innerHTML = '<option value="08:30 - 15:30" selected>08:30 - 15:30</option>';
        } else if (programName === 'Saturday Class') {
            jamSelect.innerHTML = `
                <option value="" disabled selected>-- Pilih Jam --</option>
                <option value="09:30 - 11:30">09:30 - 11:30</option>
                <option value="13:00 - 15:00">13:00 - 15:00</option>
            `;
        } else if (programName === 'Saturday Full-day Class') {
            jamSelect.innerHTML = '<option value="09:30 - 15:00" selected>09:30 - 15:00</option>';
        } else if (programName === 'Online Class') {
            jamSelect.innerHTML = `
                <option value="" disabled selected>-- Pilih Jam --</option>
                <option value="16:30 - 17:30">16:30 - 17:30</option>
                <option value="19:30 - 20:30">19:30 - 20:30</option>
            `;
        } else {
            jamSelect.innerHTML = defaultJamOptions;
        }
    }

    // Panggil fungsi saat cabang berubah
    cabangSelect.addEventListener('change', filterPrograms);

    // Panggil fungsi setiap kali pilihan program berubah
    programSelect.addEventListener('change', updateJamOptions);

    // Panggil fungsi saat halaman pertama kali dimuat (jika ada old value)
    if (cabangSelect.value) {
        filterPrograms();
        if (programSelect.value) {
            updateJamOptions();
        }
    }
});
</script>

@endsection