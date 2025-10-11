@extends('layouts.admin')
@include('partials.navbar-admin')
@section('content')

<main class="bg-white p-10 min-h-screen ml-64">
    <h1 class="text-3xl font-bold text-primary mb-4">Dashboard Admin</h1>

    <div class="mb-8">
        <div class="p-4">
            <p class="text-sm text-[#5E5E5E]">Total Pendaftar Baru :</p>
            <h2 class="text-4xl font-bold text-[#2F4165]">
                {{-- Menghitung pendaftar yang masuk dalam sebulan terakhir --}}
                {{ \App\Models\CalonMember::where('created_at', '>=', now()->subMonth())->count() }}
            </h2>
            <p class="text-sm text-[#858585]">sebulan terakhir</p>
        </div>
    </div>

    <div class="bg-[#C8D9E6] rounded-xl p-6 shadow">
        <div class="flex justify-between items-center mb-4">
            <h2 class="font-bold text-[#2F4165]">Pendaftar Terbaru :</h2>
            <span class="text-sm text-[#5E5E5E]">Filter</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left border-separate border-spacing-0 rounded-lg overflow-hidden">
                <thead class="text-white bg-[#2F4165]">
                    <tr>
                        <th class="py-3 px-4 font-semibold">Nama Lengkap</th>
                        <th class="py-3 px-4 font-semibold">No HP</th>
                        <th class="py-3 px-4 font-semibold">Program</th>
                        <th class="py-3 px-4 font-semibold">Jam</th>
                        <th class="py-3 px-4 font-semibold">Bukti Transfer</th>
                        <th class="py-3 px-4 font-semibold">Aksi</th>
                    </tr>
                </thead>
                {{-- Ganti seluruh isi <tbody> dengan kode ini --}}

                <tbody>
                    @forelse($calonMembers as $member)
                        <tr class="border-b border-white/30 bg-white hover:bg-gray-50">
                            <td class="py-3 px-4">{{ $member->nama }}</td>
                            <td class="py-3 px-4">{{ $member->no_hp }}</td>
                            <td class="py-3 px-4 font-medium">
                                {{ $member->program->nama ?? 'Program tidak ditemukan' }}
                            </td>
                            <td class="py-3 px-4">{{ $member->jam_program }}</td>
                            <td class="py-3 px-4">
                                @if($member->bukti_transfer)
                                    <a href="{{ asset('storage/' . $member->bukti_transfer) }}" target="_blank" class="text-blue-600 hover:underline">
                                        Lihat Bukti
                                    </a>
                                @else
                                    <span class="text-gray-400">Tidak ada</span>
                                @endif
                            </td>
                            <td class="py-3 px-4">
                                <div class="flex items-center gap-2">
                                    @if($member->status === 'diterima')
                                        <span class="px-3 py-1 bg-green-100 text-green-700 text-xs font-semibold rounded-full">Diterima</span>
                                    @else
                                        {{-- Formulir Konfirmasi dengan ACTION yang BENAR --}}
                                        <form action="{{ route('calon-members.konfirmasi', $member->id) }}" method="POST" onsubmit="return confirm('Yakin ingin mengkonfirmasi pendaftaran ini?')">
                                            @csrf
                                            <button type="submit" class="px-3 py-1 text-xs bg-green-500 text-white rounded-md hover:bg-green-600">
                                                Konfirmasi
                                            </button>
                                        </form>

                                        {{-- Formulir Hapus dengan ACTION yang BENAR --}}
                                        <form action="{{ route('calon-members.destroy', $member->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="px-3 py-1 text-xs bg-red-500 text-white rounded-md hover:bg-red-600">
                                                Hapus
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4 text-gray-500">
                                Belum ada pendaftar baru
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $calonMembers->links() }}
        </div>
    </div>
</main>
@endsection