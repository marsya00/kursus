@extends('layouts.app')

@section('content')

<!-- ========== BANNER ========== -->
<section class="relative h-[300px] w-full">
  <img src="galeri.jpeg" alt="Banner Galeri" class="object-cover w-full h-full">
  <div class="absolute inset-0 bg-black/50 flex items-center justify-center">
    <h1 class="text-3xl md:text-4xl font-bold text-white">Galeri Kegiatan</h1>
  </div>
</section>

<!-- ========== ISI GALERI ========== -->
<section class="bg-white text-primary px-10 md:px-20 py-16">
  <h2 class="text-xl font-bold mb-2 text-primary border-b border-red-600 inline-block">Dokumentasi Kami</h2>
  <p class="mb-4 max-w-3xl text-sm md:text-base">
    Berikut adalah dokumentasi berbagai kegiatan belajar dan aktivitas peserta di Kampung Inggris Pontianak yang mencerminkan semangat, kebersamaan, serta dedikasi kami dalam menciptakan pengalaman belajar bahasa Inggris yang menyenangkan.
  </p>

  <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
    <img src="galeri1.jpeg" alt="Kegiatan 1" class="rounded-lg w-full h-64 object-cover" />
    <img src="galeri1.jpeg" alt="Kegiatan 2" class="rounded-lg w-full h-64 object-cover" />
    <img src="galeri1.jpeg" alt="Kegiatan 3" class="rounded-lg w-full h-64 object-cover" />
    <img src="galeri1.jpeg" alt="Kegiatan 4" class="rounded-lg w-full h-64 object-cover" />
    <img src="galeri1.jpeg" alt="Kegiatan 5" class="rounded-lg w-full h-64 object-cover" />
    <img src="galeri1.jpeg" alt="Kegiatan 6" class="rounded-lg w-full h-64 object-cover" />
  </div>
</section>

@include('partials.cta')

@endsection
