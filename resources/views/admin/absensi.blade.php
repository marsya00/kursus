@extends('layouts.admin')
@include('partials.navbar-admin')

@section('content')
<main class="bg-white p-10 min-h-screen ml-64">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-primary">Absensi Member</h1>

        <form action="{{ route('admin.absensi') }}" method="GET" class="flex items-center gap-2">
            @php
                $prev = \Carbon\Carbon::parse($date)->subDay()->toDateString();
                $next = \Carbon\Carbon::parse($date)->addDay()->toDateString();
            @endphp

            <a href="{{ route('admin.absensi', ['date' => $prev]) }}" class="px-3 py-1 bg-gray-200 rounded">‹ Prev</a>

            <input type="date" name="date" value="{{ $date }}" class="rounded-full px-4 py-2 border border-gray-300 text-sm">
            <button type="submit" class="px-3 py-1 bg-blue-600 text-white rounded">Go</button>

            <a href="{{ route('admin.absensi', ['date' => $next]) }}" class="px-3 py-1 bg-gray-200 rounded">Next ›</a>
        </form>
    </div>

    <div>
        <table class="w-full text-sm text-left border-separate border-spacing-0 rounded-lg overflow-hidden">
            <thead class="text-white bg-[#2F4165]">
                <tr>
                    <th class="py-3 px-4 font-semibold">Nama Member</th>
                    <th class="py-3 px-4 font-semibold">Program</th>
                    <th class="py-3 px-4 font-semibold">Status Terakhir</th>
                    <th class="py-3 px-4 font-semibold">Tanggal</th>
                    <th class="py-3 px-4 font-semibold">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($members as $member)
                    @php $last = $member->absensis->first(); @endphp
                    <tr class="border-b border-white/30 bg-white hover:bg-gray-50">
                        <td class="py-3 px-4">{{ $member->nama }}</td>
                        <td class="py-3 px-4">{{ $member->program }}</td>

                        <td class="py-3 px-4">
                            @if($last)
                                <span class="
                                    {{ $last->status === 'Hadir' ? 'text-green-600' : '' }}
                                    {{ $last->status === 'Sakit' ? 'text-yellow-600' : '' }}
                                    {{ $last->status === 'Izin' ? 'text-blue-600' : '' }}
                                    {{ $last->status === 'Alpa' ? 'text-red-600' : '' }}
                                ">
                                    {{ $last->status }}
                                </span>
                            @else
                                <span class="text-gray-400">Belum ada</span>
                            @endif
                        </td>

                        <td class="py-3 px-4">
                            {{ $last ? \Carbon\Carbon::parse($last->tanggal_absensi)->format('d-m-Y') : '-' }}
                        </td>

                        <td class="py-3 px-4">
                            <div class="flex gap-2">
                                @php
                                    $absensiHariIni = $member->absensis
                                        ->where('tanggal_absensi', $date)
                                        ->first();
                                @endphp

                                @if ($absensiHariIni)
                                    {{-- Jika sudah absen, tampilkan status --}}
                                    <span 
                                        class="
                                            px-3 py-1 rounded
                                            @if($absensiHariIni->status === 'Hadir') bg-green-500 text-white
                                            @elseif($absensiHariIni->status === 'Sakit') bg-yellow-500 text-black
                                            @elseif($absensiHariIni->status === 'Izin') bg-blue-500 text-black
                                            @elseif($absensiHariIni->status === 'Alpa') bg-red-500 text-black
                                            @endif
                                        "
                                    >
                                        {{ $absensiHariIni->status }}
                                    </span>
                                @else
                                    {{-- Jika belum absen, tampilkan tombol --}}
                                    {{-- SAKIT --}}
                                    <form action="{{ route('admin.absensi.store', $member->id) }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="status" value="Hadir">
                                        <input type="hidden" name="date" value="{{ $date }}">
                                        <button type="submit" class="px-3 py-1 bg-yellow-500 text-black cursor-pointer rounded">Hadir</button>
                                    </form>

                                    {{-- IZIN --}}
                                    <form action="{{ route('admin.absensi.store', $member->id) }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="status" value="Sakit">
                                        <input type="hidden" name="date" value="{{ $date }}">
                                        <button type="submit" class="px-3 py-1 bg-blue-500 text-black cursor-pointer rounded">Sakit</button>
                                    </form>

                                    {{-- ALPA --}}
                                    <form action="{{ route('admin.absensi.store', $member->id) }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="status" value="Alpa">
                                        <input type="hidden" name="date" value="{{ $date }}">
                                        <button type="submit" class="px-3 py-1 bg-red-500 text-black cursor-pointer rounded">Alpa</button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</main>
@endsection
