@extends('layouts.app')

@section('content')

<!-- ========== BANNER ========== -->
<section class="relative h-[300px] w-full">
  <img src="/program.jpeg" alt="Banner Program" class="object-cover w-full h-full">
  <div class="absolute inset-0 bg-black/50 flex items-center justify-center">
    <h1 class="text-3xl md:text-4xl font-bold text-white">Program Kampung Inggris</h1>
  </div>
</section>

<!-- ========== PROGRAM PEMBELAJARAN ========== -->
<section class="bg-white text-primary px-6 md:px-20 py-16">
  <h2 class="text-primary text-xl font-bold mb-4 border-b border-red-600 inline-block">
    Program Pembelajaran</h2>

  <div class="grid grid-cols-1 md:grid-cols-4 gap-8 place-items-start justify-items-center text-center">
    <!-- Layanan 1 -->
    <div class="bg-primary p-6 rounded-md shadow-md max-w-xs">
      <div class="w-24 h-24 mx-auto mb-4">
        <img src="/icons/reguler.png" alt="Reguler" class="w-full h-full object-contain">
      </div>
      <h3 class="text-primary font-bold mb-2">Reguler</h3>
      <p class="text-dark text-sm">Kini belajar bahasa Inggris bisa fleksibel sesuai jadwal Anda. Pilih frekuensi belajar 2, 3, atau 5 kali seminggu...</p>
    </div>

    <!-- Layanan 2 -->
    <div class="bg-primary p-6 rounded-md shadow-md max-w-xs">
      <div class="w-24 h-24 mx-auto mb-4">
        <img src="/icons/intensif.png" alt="Intensif" class="w-full h-full object-contain">
      </div>
      <h3 class="text-primary font-bold mb-2">Intensif</h3>
      <p class="text-dark text-sm">Cocok untuk Anda yang ingin fokus dalam waktu singkat. Program dengan durasi belajar yang lebih panjang setiap sesi...</p>
    </div>

    <!-- Layanan 3 -->
    <div class="bg-primary p-6 rounded-md shadow-md max-w-xs">
      <div class="w-24 h-24 mx-auto mb-4">
        <img src="/icons/saturday.png" alt="Saturday" class="w-full h-full object-contain">
      </div>
      <h3 class="text-primary font-bold mb-2">Saturday</h3>
      <p class="text-dark text-sm">Kelas yang hanya setiap hari Sabtu, Anda tetap bisa belajar tanpa mengganggu rutinitas kerja atau kuliah Anda...</p>
    </div>

    <!-- Layanan 4 -->
    <div class="bg-primary p-6 rounded-md shadow-md max-w-xs">
      <div class="w-24 h-24 mx-auto mb-4">
        <img src="/icons/online.png" alt="Online" class="w-full h-full object-contain">
      </div>
      <h3 class="text-primary font-bold mb-2">Online</h3>
      <p class="text-dark text-sm">Nikmati kenyamanan belajar dari rumah lewat sesi live interaktif via Zoom. Setiap kelas dibatasi maksimal 6 peserta...</p>
    </div>
  </div>
</section>



<section class="bg-white text-primary px-6 md:px-20 py-16">
  <div class="text-center mb-8">
    <h2 class="text-2xl font-bold text-gray-800">Fasilitas Lengkap</h2>
  </div>

  <div class="grid grid-cols-2 md:grid-cols-6 gap-6 max-w-6xl mx-auto px-4">
    <!-- SMART TV -->
    <div class="flex flex-col items-center p-6 rounded-lg shadow hover:shadow-md transition">
      <svg xmlns="http://www.w3.org/2000/svg" class="w-12 h-12 text-red-600 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path d="M2 6h20v12H2z" />
        <path d="M8 20h8" />
      </svg>
      <p class="text-blue-900 font-bold">SMART TV</p>
    </div>

    <!-- AC -->
    <div class="flex flex-col items-center p-6 rounded-lg shadow hover:shadow-md transition">
      <svg xmlns="http://www.w3.org/2000/svg" class="w-12 h-12 text-red-600 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path d="M4 8h16v8H4z" />
        <path d="M8 16v4M16 16v4" />
      </svg>
      <p class="text-blue-900 font-bold">AC</p>
    </div>

    <!-- WIFI -->
    <div class="flex flex-col items-center p-6 rounded-lg shadow hover:shadow-md transition">
      <svg xmlns="http://www.w3.org/2000/svg" class="w-12 h-12 text-red-600 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path d="M12 20h.01M9 16.5a3 3 0 016 0m-9-3.5a7 7 0 0112 0" />
      </svg>
      <p class="text-blue-900 font-bold">WIFI</p>
    </div>

    <!-- CCTV -->
    <div class="flex flex-col items-center p-6 rounded-lg shadow hover:shadow-md transition">
      <svg xmlns="http://www.w3.org/2000/svg" class="w-12 h-12 text-red-600 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path d="M17 10l4 4m0 0l-4 4m4-4H3" />
      </svg>
      <p class="text-blue-900 font-bold">CCTV</p>
    </div>

    <!-- SERTIFIKAT -->
    <div class="flex flex-col items-center p-6 rounded-lg shadow hover:shadow-md transition">
      <svg xmlns="http://www.w3.org/2000/svg" class="w-12 h-12 text-red-600 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path d="M9 12h6m-3-3v6m-7 8h14V4H5v16z" />
      </svg>
      <p class="text-blue-900 font-bold">SERTIFIKAT</p>
    </div>

    <!-- AULA -->
    <div class="flex flex-col items-center p-6 rounded-lg shadow hover:shadow-md transition">
      <svg xmlns="http://www.w3.org/2000/svg" class="w-12 h-12 text-red-600 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path d="M3 10l9-7 9 7v10H3z" />
      </svg>
      <p class="text-blue-900 font-bold">AULA</p>
    </div>
  </div>
</section>

<!-- ========== DAFTAR PROGRAM DINAMIS (KOTAK SERAGAM) ========== -->
<section class="bg-gray-50 text-primary px-6 md:px-20 py-16 space-y-20">

  <!-- ====== REGULER ====== -->
  <div>
    <div class="text-center mb-8">
      <h2 class="text-2xl font-bold text-gray-800">Reguler Class</h2>
      <p class="text-gray-600 mt-2">Program belajar reguler yang fleksibel sesuai kebutuhanmu</p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
      @php
        $regulerPrograms = $programs->filter(fn($program) => str_contains($program->nama, 'Reguler'));
      @endphp

      @forelse ($regulerPrograms as $program)
        @include('components.program-card', ['program' => $program])
      @empty
        <p class="col-span-full text-center text-gray-500">Belum ada program reguler yang tersedia saat ini.</p>
      @endforelse
    </div>
  </div>

  <!-- ====== INTENSIVE ====== -->
  <div>
    <div class="text-center mb-8">
      <h2 class="text-2xl font-bold text-gray-800">Intensive Class</h2>
      <p class="text-gray-600 mt-2">Program intensif untuk hasil maksimal dalam waktu singkat</p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
      @php
        $intensivePrograms = $programs->filter(fn($program) => str_contains($program->nama, 'Intensive'));
      @endphp

      @forelse ($intensivePrograms as $program)
        @include('components.program-card', ['program' => $program])
      @empty
        <p class="col-span-full text-center text-gray-500">Belum ada program intensive yang tersedia saat ini.</p>
      @endforelse
    </div>
  </div>

  <!-- ====== SATURDAY ====== -->
  <div>
    <div class="text-center mb-8">
      <h2 class="text-2xl font-bold text-gray-800">Saturday Class</h2>
      <p class="text-gray-600 mt-2">Khusus untuk kamu yang hanya bisa belajar di hari Sabtu</p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
      @php
        $saturdayPrograms = $programs->filter(fn($program) => str_contains($program->nama, 'Saturday'));
      @endphp

      @forelse ($saturdayPrograms as $program)
        @include('components.program-card', ['program' => $program])
      @empty
        <p class="col-span-full text-center text-gray-500">Belum ada program saturday yang tersedia saat ini.</p>
      @endforelse
    </div>
  </div>

  <!-- ====== ONLINE ====== -->
  <div>
    <div class="text-center mb-8">
      <h2 class="text-2xl font-bold text-gray-800">Online Class</h2>
      <p class="text-gray-600 mt-2">Belajar dari mana saja dengan fleksibilitas penuh</p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
      @php
        $onlinePrograms = $programs->filter(fn($program) => str_contains($program->nama, 'Online'));
      @endphp

      @forelse ($onlinePrograms as $program)
        @include('components.program-card', ['program' => $program])
      @empty
        <p class="col-span-full text-center text-gray-500">Belum ada program online yang tersedia saat ini.</p>
      @endforelse
    </div>
  </div>

</section>



  <!-- ========== FAQ PROGRAM ========== -->
   <section class="bg-white text-primary px-6 md:px-20 py-16">
  <h2 class="text-primary text-xl font-bold mb-6 border-b border-red-600 inline-block">
    Pertanyaan Seputar Program Pembelajaran
  </h2>
  <div x-data="{ selected: null }" class="space-y-4">

    <!-- FAQ 1 -->
    <div class="border rounded-lg">
      <button @click="selected !== 1 ? selected = 1 : selected = null"
        class="w-full flex justify-between items-center px-4 py-3 text-left font-medium text-gray-800 focus:outline-none">
        <span>Berapa lama durasi belajar per sesi di Program Reguler?</span>
        <span x-show="selected !== 1">+</span>
        <span x-show="selected === 1">-</span>
      </button>
      <div x-show="selected === 1" class="px-4 pb-4 text-gray-600">
        Setiap pertemuan Program <strong>Reguler</strong> berdurasi ±90 menit. 
        Peserta bisa memilih frekuensi 2x, 3x, atau 5x per minggu sesuai jadwal yang paling sesuai dengan aktivitas sehari-hari.
      </div>
    </div>

    <!-- FAQ 2 -->
    <div class="border rounded-lg">
      <button @click="selected !== 2 ? selected = 2 : selected = null"
        class="w-full flex justify-between items-center px-4 py-3 text-left font-medium text-gray-800 focus:outline-none">
        <span>Apa keunggulan Program Intensif dibanding Reguler?</span>
        <span x-show="selected !== 2">+</span>
        <span x-show="selected === 2">-</span>
      </button>
      <div x-show="selected === 2" class="px-4 pb-4 text-gray-600">
        Program <strong>Intensif</strong> memiliki durasi belajar lebih panjang, yaitu 2–3 jam per sesi dengan pertemuan hampir setiap hari.  
        Materi lebih padat dan disampaikan lebih detail, cocok bagi peserta yang ingin melihat progres signifikan dalam waktu singkat, misalnya untuk persiapan ujian atau interview.
      </div>
    </div>

    <!-- FAQ 3 -->
    <div class="border rounded-lg">
      <button @click="selected !== 3 ? selected = 3 : selected = null"
        class="w-full flex justify-between items-center px-4 py-3 text-left font-medium text-gray-800 focus:outline-none">
        <span>Apakah Program Saturday hanya sekali seminggu?</span>
        <span x-show="selected !== 3">+</span>
        <span x-show="selected === 3">-</span>
      </button>
      <div x-show="selected === 3" class="px-4 pb-4 text-gray-600">
        Betul, Program <strong>Saturday</strong> hanya dilaksanakan 1x per minggu, setiap hari Sabtu.  
        Durasi belajar lebih panjang (±3 jam per sesi) agar materi tetap tuntas.  
        Program ini dirancang khusus untuk pekerja atau mahasiswa yang tidak punya banyak waktu di hari kerja.
      </div>
    </div>

    <!-- FAQ 4 -->
    <div class="border rounded-lg">
      <button @click="selected !== 4 ? selected = 4 : selected = null"
        class="w-full flex justify-between items-center px-4 py-3 text-left font-medium text-gray-800 focus:outline-none">
        <span>Bagaimana teknis pembelajaran di Program Online?</span>
        <span x-show="selected !== 4">+</span>
        <span x-show="selected === 4">-</span>
      </button>
      <div x-show="selected === 4" class="px-4 pb-4 text-gray-600">
        Program <strong>Online</strong> menggunakan platform Zoom dengan sistem <em>live interactive</em>.  
        Setiap kelas maksimal hanya 6 peserta agar lebih fokus dan personal.  
        Peserta juga akan mendapatkan rekaman kelas serta bahan ajar digital yang bisa dipelajari kembali di rumah.
      </div>
    </div>

    <!-- FAQ 5 -->
    <div class="border rounded-lg">
      <button @click="selected !== 5 ? selected = 5 : selected = null"
        class="w-full flex justify-between items-center px-4 py-3 text-left font-medium text-gray-800 focus:outline-none">
        <span>Apakah saya bisa pindah program jika jadwal saya berubah?</span>
        <span x-show="selected !== 5">+</span>
        <span x-show="selected === 5">-</span>
      </button>
      <div x-show="selected === 5" class="px-4 pb-4 text-gray-600">
        Ya, tentu bisa. Peserta dapat mengajukan perpindahan program (misalnya dari Reguler ke Online atau dari Intensif ke Saturday) 
        sesuai ketersediaan kelas. Perpindahan bisa dilakukan dengan menghubungi admin, dan biaya akan disesuaikan dengan program baru.
      </div>
    </div>

    <!-- FAQ 6 -->
    <div class="border rounded-lg">
      <button @click="selected !== 6 ? selected = 6 : selected = null"
        class="w-full flex justify-between items-center px-4 py-3 text-left font-medium text-gray-800 focus:outline-none">
        <span>Apakah semua program mendapat materi yang sama?</span>
        <span x-show="selected !== 6">+</span>
        <span x-show="selected === 6">-</span>
      </button>
      <div x-show="selected === 6" class="px-4 pb-4 text-gray-600">
        Ya, semua program tetap mendapatkan materi utama: speaking, vocabulary, dan grammar.  
        Perbedaan terletak pada intensitas, durasi belajar, serta metode penyampaiannya (tatap muka atau online).
      </div>
    </div>

  </div>
</div>
</section>

@include('partials.cta')

@endsection
