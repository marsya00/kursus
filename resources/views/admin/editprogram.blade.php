@extends('layouts.admin')
@include('partials.navbar-admin')

@section('title', 'Edit Program')

@section('content')
<main class="bg-white p-10 min-h-screen ml-64">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-primary">Edit Program</h1>
        <a href="{{ route('admin.program') }}" 
           class="px-4 py-2 bg-gray-400 text-black rounded shadow hover:bg-gray-500">
            Kembali
        </a>
    </div>

    <div class="bg-white rounded-lg shadow p-6">
        <form action="{{ route('admin.program.update', $program->id) }}" method="POST">
            @csrf
            @method('PUT')

            <!-- Nama Program -->
            <div class="mb-4">
                <label for="nama" class="block text-sm font-semibold mb-2">Nama Program</label>
                <input type="text" name="nama" id="nama" 
                       value="{{ old('nama', $program->nama) }}" 
                       class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                @error('nama')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Jadwal Hari -->
            <div class="mb-4">
                <label for="jadwal_hari" class="block text-sm font-semibold mb-2">Jadwal Hari</label>
                <input type="text" name="jadwal_hari" id="jadwal_hari" 
                       value="{{ old('jadwal_hari', $program->jadwal_hari) }}" 
                       class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                @error('jadwal_hari')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Harga Registrasi -->
            <div class="mb-4">
                <label for="harga_registrasi" class="block text-sm font-semibold mb-2">Harga Registrasi</label>
                <input type="number" name="harga_registrasi" id="harga_registrasi" 
                       value="{{ old('harga_registrasi', $program->harga_registrasi) }}" 
                       class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                @error('harga_registrasi')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Harga Langganan Bulanan -->
            <div class="mb-4">
                <label for="harga_langganan_bulanan" class="block text-sm font-semibold mb-2">Harga Langganan Bulanan</label>
                <input type="number" name="harga_langganan_bulanan" id="harga_langganan_bulanan"
                       value="{{ old('harga_langganan_bulanan', $program->harga_langganan_bulanan) }}"
                       class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                @error('harga_langganan_bulanan')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Cabang -->
            <div class="mb-4">
                <label for="cabang_id" class="block text-sm font-semibold mb-2">Cabang</label>
                <select name="cabang_id" id="cabang_id"
                        class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">Pilih Cabang</option>
                    @foreach($cabangs as $cabang)
                        <option value="{{ $cabang->id }}" {{ old('cabang_id', $program->cabang_id) == $cabang->id ? 'selected' : '' }}>
                            {{ $cabang->nama_cabang }}
                        </option>
                    @endforeach
                </select>
                @error('cabang_id')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Bundles -->
            <div class="mb-4">
                <label class="block text-sm font-semibold mb-2">Bundle</label>
                <div class="space-y-2">
                    @foreach($bundles as $bundle)
                        @php
                            $pivot = $program->bundles->firstWhere('id', $bundle->id)?->pivot;
                        @endphp
                        <div class="flex items-center gap-3">
                            <input type="checkbox" 
                                   name="bundle_harga[{{ $bundle->id }}]" 
                                   id="bundle_{{ $bundle->id }}"
                                   value="{{ old('bundle_harga.'.$bundle->id, $pivot ? $pivot->harga_bundle : 0) }}"
                                   {{ $pivot ? 'checked' : '' }}>
                            <label for="bundle_{{ $bundle->id }}">
                                {{ $bundle->nama_bundle }} ({{ $bundle->durasi_bulan }} bulan)
                            </label>
                            <input type="number" 
                                   name="bundle_harga[{{ $bundle->id }}]" 
                                   value="{{ old('bundle_harga.'.$bundle->id, $pivot->harga_bundle ?? '') }}" 
                                   class="border border-gray-300 rounded px-2 py-1 w-32 appearance-none 
                                          focus:outline-none focus:ring-2 focus:ring-blue-500"
                                   placeholder="Rp.">
                        </div>
                    @endforeach
                </div>
                @error('bundle_harga')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Submit -->
            <div class="mt-6">
                <button type="submit" 
                        class="px-6 py-2 bg-blue-600 text-white rounded shadow hover:bg-blue-700">
                    Update Program
                </button>
            </div>
        </form>
    </div>
</main>
@endsection