@extends('layouts.admin')
@include('partials.navbar-admin')

@section('content')
<main class="bg-white p-10 min-h-screen ml-64">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-primary">Program</h1>

        <a href="{{ route('admin.program.create') }}" 
           class="px-4 py-2 bg-blue-600 text-white rounded shadow hover:bg-blue-700">
            + Tambah Program
        </a>
    </div>

    <div>
        <table class="w-full text-sm text-left border-separate border-spacing-0 rounded-lg overflow-hidden">
            <thead class="text-white bg-[#2F4165]">
                <tr>
                    <th class="py-3 px-4 font-semibold">Nama Program</th>
                    <th class="py-3 px-4 font-semibold">Cabang</th>
                    <th class="py-3 px-4 font-semibold">Jadwal Hari</th>
                    <th class="py-3 px-4 font-semibold">Harga Registrasi</th>
                    <th class="py-3 px-4 font-semibold">Harga Bulanan</th>
                    <th class="py-3 px-4 font-semibold">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($programs as $program)
                    <tr class="border-b border-white/30 bg-white hover:bg-gray-50">
                        <td class="py-3 px-4">{{ $program->nama }}</td>
                        <td class="py-3 px-4">{{ $program->cabang->nama_cabang ?? 'N/A' }}</td>
                        <td class="py-3 px-4">{{ $program->jadwal_hari }}</td>
                        <td class="py-3 px-4">Rp {{ number_format($program->harga_registrasi, 0, ',', '.') }}</td>
                        <td class="py-3 px-4">Rp {{ number_format($program->harga_langganan_bulanan, 0, ',', '.') }}</td>
                        <td class="py-3 px-4">
                            <div class="flex gap-2">
                                <a href="{{ route('admin.program.edit', $program->id) }}" 
                                   class="px-3 py-1 bg-yellow-500 text-black rounded hover:bg-yellow-600">
                                    Edit
                                </a>
                                <form action="{{ route('admin.program.destroy', $program->id) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" 
                                            onclick="return confirm('Yakin ingin menghapus program ini?')" 
                                            class="px-3 py-1 bg-red-600 text-white rounded hover:bg-red-700">
                                        Hapus
                                    </button>
                                </form>

                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-4 text-gray-500">
                            Belum ada program
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</main>
@endsection
