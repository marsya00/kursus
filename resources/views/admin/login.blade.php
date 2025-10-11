@extends('layouts.admin')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-[#C8D9E6] px-4">
  <!-- Card dengan rasio 4:3 -->
  <div class="bg-white rounded-md shadow-2xl p-8  max-w-sm aspect-[4/3] flex flex-col justify-center">
     <!-- Logo -->
        <div class="flex justify-center mb-10">
            <img src="{{ asset('logo.png') }}" alt="Logo Kampung Inggris Pontianak" class="h-20">
        </div>

        <!-- Form Login -->
        <form action="{{ route('admin.login') }}" method="POST" class="space-y-4 mt-10">
            @csrf

            <!-- Email -->
            <input type="email" name="email" placeholder="Email" required
                class="w-full px-4 py-2 rounded-md bg-[#C8D9E6] focus:outline-none focus:ring-2 focus:ring-[#2F4165]">

            <!-- Password -->
            <input type="password" name="password" placeholder="Password" required
                class="w-full px-4 py-2 rounded-md bg-[#C8D9E6] focus:outline-none focus:ring-2 focus:ring-[#2F4165]">

            <!-- Tombol Masuk -->
            <button type="submit"
                class="w-full bg-[#2F4165] hover:bg-[#2F4165] text-white py-2 rounded-md font-semibold transition">
                Masuk
            </button>
        </form>
    </div>
</div>
@endsection
