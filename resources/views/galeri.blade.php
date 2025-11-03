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
<!-- ========== TESTIMONI ========== -->
<section class="bg-gray-50 px-10 md:px-20 py-16">
  <div class="text-center mb-12">
    <h2 class="text-3xl font-bold text-gray-800">Apa Kata Mereka?</h2>
    <p class="text-gray-600 mt-3 text-base max-w-2xl mx-auto">
      Cerita nyata dari peserta yang telah merasakan pengalaman belajar di Kampung Inggris Pontianak.
    </p>
  </div>

  <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 justify-items-center">
    <!-- Testimoni 1 -->
    <div class="bg-white border border-red-100 rounded-2xl shadow-md hover:shadow-xl transition-transform transform hover:-translate-y-1 duration-300 p-6 max-w-sm text-center">
      <p class="text-gray-700 italic mb-6">
        “Belajarnya seru banget! Gurunya sabar dan metode pengajarannya bikin cepat paham. Sekarang aku jauh lebih percaya diri ngomong bahasa Inggris.”
      </p>
      <div class="mt-auto">
        <h4 class="font-semibold text-gray-800">Marsya Putri</h4>
        <p class="text-sm text-gray-500">Mahasiswa</p>
      </div>
    </div>

    <!-- Testimoni 2 -->
    <div class="bg-white border border-red-100 rounded-2xl shadow-md hover:shadow-xl transition-transform transform hover:-translate-y-1 duration-300 p-6 max-w-sm text-center">
      <p class="text-gray-700 italic mb-6">
        “Suasananya asik banget, banyak teman baru dan kegiatan interaktif yang bikin belajar jadi nggak membosankan!”
      </p>
      <div class="mt-auto">
        <h4 class="font-semibold text-gray-800">Budi Santoso</h4>
        <p class="text-sm text-gray-500">Karyawan Swasta</p>
      </div>
    </div>

    <!-- Testimoni 3 -->
    <div class="bg-white border border-red-100 rounded-2xl shadow-md hover:shadow-xl transition-transform transform hover:-translate-y-1 duration-300 p-6 max-w-sm text-center">
      <p class="text-gray-700 italic mb-6">
        “Programnya terstruktur, pengajarnya profesional, dan hasilnya terasa banget. Recommended banget buat siapa pun yang mau improve English!”
      </p>
      <div class="mt-auto">
        <h4 class="font-semibold text-gray-800">Rina Dewi</h4>
        <p class="text-sm text-gray-500">Pelajar SMA</p>
      </div>
    </div>
  </div>
</section>

@include('partials.cta')

@endsection
