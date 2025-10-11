@extends('layouts.app')

@section('content')

<!-- ========== BANNER ========== -->
<section class="relative h-[300px] w-full">
  <img src="/tentang.jpeg" alt="Banner Tentang Kami" class="object-cover w-full h-full">
  <div class="absolute inset-0 bg-black/50 flex items-center justify-center">
    <h1 class="text-3xl md:text-4xl font-bold text-white">Tentang Kami</h1>
  </div>
</section>

<!-- ========== TENTANG KAMI ========== -->
<section class="bg-white text-primary px-10 md:px-20 py-16">
  <h2 class="text-primary text-xl font-bold mb-4 border-b border-red-600 inline-block">Tentang Kami</h2>
  <div class="grid md:grid-cols-2 gap-8 items-start">
    <div>
    <p class="mb-4">
    Kampung Inggris Pontianak adalah lembaga kursus bahasa Inggris yang berfokus pada peningkatan keterampilan berbicara (speaking) dengan metode <em>fun learning</em> yang interaktif dan menyenangkan. Berdiri sejak tahun 2017 di 
    <strong>Gg. Warna Sari No. 11, Kecamatan Pontianak Barat, Kota Pontianak</strong>, kini Kampung Inggris Pontianak telah berkembang pesat dan memiliki <strong>6 cabang resmi</strong> yang tersebar di berbagai wilayah di Kota Pontianak. 
    </p>
    <p class="mb-4">
    Dengan dukungan tenaga pengajar profesional, berpengalaman, dan bersertifikat, kami menghadirkan suasana belajar yang efektif sekaligus santai. Setiap kelas dirancang untuk membuat peserta percaya diri berbicara dalam bahasa Inggris, baik untuk kebutuhan akademis, pekerjaan, maupun komunikasi sehari-hari.
    </p>
    </div>
    <div>
      <img src="team.jpeg" alt="Foto Tim" class="rounded w-full h-full max-h-[320px] object-cover object-top">
    </div>
  </div>  

  <div class="text-center">
    <h3 class="font-semibold mt-6 mb-4 text-primary">Visi Kami</h3>
    <p class="mb-4">Menjadi lembaga kursus bahasa Inggris terdepan di Kalimantan Barat yang menghadirkan pengalaman belajar berkualitas, terjangkau, dan menyenangkan untuk semua kalangan.</p>

    <h3 class="font-semibold mb-4 text-primary">Misi Kami</h3>
    <p class="mb-2">1. Menyediakan metode pembelajaran yang interaktif dan relevan dengan kebutuhan siswa.</p>
    <p class="mb-2">2. Menciptakan lingkungan belajar yang mendukung kepercayaan diri dan keterampilan komunikasi.</p>  
    <p class="mb-2">3. Memberikan layanan pendidikan yang profesional, ramah, dan mudah diakses.</p>
    <p class="mb-2">4. Mendorong motivasi belajar melalui program dan kegiatan yang kreatif.</p>
  </div>


<!-- ========== FAQ SECTION ========== -->
<div class="mt-12 py-20 text-center">
  <h2 class="text-[#B0382E] text-2xl font-bold mb-6  inline-block">
    FAQ
  </h2>
  
  <div x-data="{ selected: null }" class="space-y-4 max-w-2xl mx-auto text-left">
    
    <!-- FAQ 1 -->
    <div class="border rounded-lg">
      <button @click="selected !== 1 ? selected = 1 : selected = null" 
              class="w-full flex justify-between items-center px-4 py-3 text-left font-medium text-gray-800 focus:outline-none">
        <span>Apa itu Kampung Inggris Pontianak?</span>
        <span x-show="selected !== 1">+</span>
        <span x-show="selected === 1">-</span>
      </button>
      <div x-show="selected === 1" class="px-4 pb-4 text-gray-600">
        Kampung Inggris Pontianak adalah tempat belajar bahasa Inggris yang dirancang agar siapa pun bisa cepat percaya diri saat berbicara. Kami fokus pada keterampilan speaking, namun juga mengajarkan kosakata (vocabulary) dan tata bahasa (grammar) dengan cara menyenangkan dan interaktif.
      </div>
    </div>

    <!-- FAQ 2 -->
    <div class="border rounded-lg">
      <button @click="selected !== 2 ? selected = 2 : selected = null" 
              class="w-full flex justify-between items-center px-4 py-3 text-left font-medium text-gray-800 focus:outline-none">
        <span>Siapa saja yang bisa ikut belajar di sini?</span>
        <span x-show="selected !== 2">+</span>
        <span x-show="selected === 2">-</span>
      </button>
      <div x-show="selected === 2" class="px-4 pb-4 text-gray-600">
        Semua orang bisa ikut! Mulai dari pelajar, mahasiswa, pekerja kantoran, pebisnis, hingga ibu rumah tangga. Tidak ada batasan usia. Kami juga memiliki pilihan kelas intensif maupun akhir pekan untuk menyesuaikan jadwal peserta.
      </div>
    </div>

    <!-- FAQ 3 -->
    <div class="border rounded-lg">
      <button @click="selected !== 3 ? selected = 3 : selected = null" 
              class="w-full flex justify-between items-center px-4 py-3 text-left font-medium text-gray-800 focus:outline-none">
        <span>Bagaimana metode pembelajarannya?</span>
        <span x-show="selected !== 3">+</span>
        <span x-show="selected === 3">-</span>
      </button>
      <div x-show="selected === 3" class="px-4 pb-4 text-gray-600">
        Kami mengutamakan metode belajar <em>learning by doing</em>, yaitu peserta langsung mempraktikkan bahasa Inggris dalam berbagai aktivitas seperti percakapan, games, presentasi, dan simulasi situasi sehari-hari. Materi disesuaikan dengan kebutuhan dan level peserta.
      </div>
    </div>

    <!-- FAQ 4 -->
    <div class="border rounded-lg">
      <button @click="selected !== 4 ? selected = 4 : selected = null" 
              class="w-full flex justify-between items-center px-4 py-3 text-left font-medium text-gray-800 focus:outline-none">
        <span>Apakah harus punya kemampuan bahasa Inggris sebelumnya?</span>
        <span x-show="selected !== 4">+</span>
        <span x-show="selected === 4">-</span>
      </button>
      <div x-show="selected === 4" class="px-4 pb-4 text-gray-600">
        Tidak perlu. Kami memiliki kelas dari tingkat pemula hingga mahir. Peserta akan diarahkan untuk memilih program yang sesuai dengan kemampuannya agar proses belajar menjadi nyaman dan efektif.
      </div>
    </div>

    <!-- FAQ 5 -->
    <div class="border rounded-lg">
      <button @click="selected !== 5 ? selected = 5 : selected = null" 
              class="w-full flex justify-between items-center px-4 py-3 text-left font-medium text-gray-800 focus:outline-none">
        <span>Apakah tersedia kelas online?</span>
        <span x-show="selected !== 5">+</span>
        <span x-show="selected === 5">-</span>
      </button>
      <div x-show="selected === 5" class="px-4 pb-4 text-gray-600">
        Ya, tersedia. Kelas online dilakukan melalui Zoom dengan peserta terbatas agar pembelajaran tetap fokus dan interaktif, meskipun dilakukan dari rumah.
      </div>
    </div>

  </div>
</div>

</section>

@include('partials.cta')

@endsection
