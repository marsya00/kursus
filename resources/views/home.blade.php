@extends('layouts.app')

@section('content')

<!-- ========== HERO SECTION (Centered Text + BG Image) ========== -->
<section
  class="relative bg-cover bg-center bg-no-repeat min-h-[90vh] px-10 md:px-20 py-16 flex items-center justify-center"
  style="background-image: url('home.jpeg')">

  <div class="absolute inset-0 bg-black/60"></div>
  <div class="relative text-center text-white max-w-3xl">
    <h1 class="text-4xl md:text-5xl font-bold mb-6">Kampung Inggris Pontianak</h1>
    <p class="mb-8 text-lg md:text-xl">
      Kursus Speaking Bahasa Inggris Paling Super Seru di Kalbar! Belajar Speaking dengan metode
      Fun Learning Ala Kampung Inggris</p>
    <div class="flex justify-center gap-4">
      <a href="/daftar"
         class="bg-[#B0382E] text-secondary px-6 py-3 rounded font-semibold">
        Daftar Sekarang
      </a>
      <a href="/program"
         class="border-white text-white px-6 py-3 rounded font-semibold 
                hover:border-secondary hover:text-secondary transition ">
        Lihat Program
      </a>
    </div>
  </div>
</section>

<!-- ========== program KAMI ========== -->
<section class="bg-white text-center px-6 md:px-20 py-16">
  <h2 class="text-primary text-2xl md:text-3xl font-bold mb-4">Program Pembelajaran Kami</h2>
  <p class="text-primary max-w-2xl mx-auto mb-12 leading-relaxed">
    Kami menyediakan spektrum lengkap layanan konsultasi pertambangan, yang disesuaikan
    untuk memenuhi tantangan unik dari proyek Anda.
  </p>

  <div class="grid grid-cols-1 md:grid-cols-4 gap-8 place-items-start justify-items-center">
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

<!-- ========== TENTANG KAMI ========== -->
<section class="bg-primary grid md:grid-cols-2 gap-10 items-center px-6 md:px-20 py-16 text-white gap-x-16">
  <div>
    <h2 class="text-primary text-2xl md:text-3xl font-bold mb-6">Tentang Kami</h2>

    <p class="text-primary text-base leading-relaxed mb-6">
    Kampung Inggris Pontianak adalah lembaga kursus bahasa Inggris yang berfokus pada peningkatan keterampilan berbicara (speaking) dengan metode <em>fun learning</em> yang interaktif dan menyenangkan. Berdiri sejak tahun 2017 di 
    <strong>Gg. Warna Sari No. 11, Kecamatan Pontianak Barat, Kota Pontianak</strong>, kini Kampung Inggris Pontianak telah berkembang pesat dan memiliki <strong>6 cabang resmi</strong> yang tersebar di berbagai wilayah di Kota Pontianak. 
    </p>
    <p class="text-primary text-base leading-relaxed mb-6">
    Dengan dukungan tenaga pengajar profesional, berpengalaman, dan bersertifikat, kami menghadirkan suasana belajar yang efektif sekaligus santai. Setiap kelas dirancang untuk membuat peserta percaya diri berbicara dalam bahasa Inggris, baik untuk kebutuhan akademis, pekerjaan, maupun komunikasi sehari-hari.
    </p>

    <a href="/tentang" class="bg-[#B0382E] text-white font-semibold px-5 py-2 rounded shadow inline-block hover:bg-[#1f2d49] transition">
      Lihat Selengkapnya
    </a>
  </div>

  <div>
    <img src="team.jpeg" alt="Foto Tim" class="rounded w-full h-full max-h-[320px] object-cover object-top">
  </div>
</section>

<!-- ========== LOKASI KAMI ========== -->
<section class="bg-white px-6 md:px-20 py-16">
  <h2 class="text-2xl md:text-3xl font-bold text-center mb-8">Lokasi Cabang Kami</h2>

  <!-- Tombol Cabang (6 sejajar di atas) -->
  <div class="grid grid-cols-2 md:grid-cols-6 gap-4 mb-6">
    <button onclick="gantiPeta('cabang1')" class="w-full bg-primary p-3 rounded shadow hover:bg-gray-200">Pal 4</button>
    <button onclick="gantiPeta('cabang2')" class="w-full bg-primary p-3 rounded shadow hover:bg-gray-200">Podomoro</button>
    <button onclick="gantiPeta('cabang3')" class="w-full bg-primary p-3 rounded shadow hover:bg-gray-200">Tanray 2</button>
    <button onclick="gantiPeta('cabang4')" class="w-full bg-primary p-3 rounded shadow hover:bg-gray-200">Cendana (Pal 6)</button>
    <button onclick="gantiPeta('cabang5')" class="w-full bg-primary p-3 rounded shadow hover:bg-gray-200">Paris 2</button>
    <button onclick="gantiPeta('cabang6')" class="w-full bg-primary p-3 rounded shadow hover:bg-gray-200">Ampera</button>
  </div>

  <!-- Peta Full Lebar -->
  <div class="w-full">
    <iframe
      id="peta"
      src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3989.668942446002!2d109.296864!3d-0.0259097!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e1d58c4c8141123%3A0x703d192efb0d7b3f!2sGg.%20Warna%20Sari%20No.11%2C%20Pal%20Lima%2C%20Kec.%20Pontianak%20Bar.%2C%20Kota%20Pontianak%2C%20Kalimantan%20Barat%2078114!5e0!3m2!1sid!2sid!4v1694270132000!5m2!1sid!2sid"
      width="100%" height="400" style="border:0;" allowfullscreen="" loading="lazy"
      referrerpolicy="no-referrer-when-downgrade"
      class="rounded shadow"
    ></iframe>
  </div>
</section>

<script>
  function gantiPeta(cabang) {
    const peta = document.getElementById('peta');
    const links = {
      cabang1: "https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3989.668942446002!2d109.296864!3d-0.0259097!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e1d58c4c8141123%3A0x703d192efb0d7b3f!2sGg.%20Warna%20Sari%20No.11%2C%20Pal%20Lima%2C%20Kec.%20Pontianak%20Bar.%2C%20Kota%20Pontianak%2C%20Kalimantan%20Barat%2078114!5e0!3m2!1sid!2sid!4v1694270132000!5m2!1sid!2sid",
      cabang2: "https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3989.6716570466945!2d109.3203901!3d-0.0364427!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e1d590241825eaf%3A0x573c1ffe6923fa7e!2sGg.%20Trijaya%20No.20%2C%20Sungai%20Bangkong%2C%20Pontianak%20Kota%2C%20Kota%20Pontianak%2C%20Kalimantan%20Barat%2078113!5e0!3m2!1sid!2sid!4v1694270200000!5m2!1sid!2sid",
      cabang3: "https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3989.6845622451265!2d109.3661888!3d-0.0470962!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e1d591e66e6ce83%3A0x8f38d90dcf200c80!2sKampung%20Inggris%20Tanray%202!5e0!3m2!1sid!2sid!4v1694270300000!5m2!1sid!2sid",
      cabang4: "https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3989.675878446243!2d109.2767931!3d-0.0430258!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zMMKwMDInMzQuOSJTIDEwOcKwMTYnMzYuMyJF!5e0!3m2!1sid!2sid!4v1694270400000!5m2!1sid!2sid",
      cabang5: "https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3989.702804325452!2d109.3523103!3d-0.0661102!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e1d59f4aa74b05b%3A0xdf356df37bca3dea!2sJl.%20Komp.%20Buana%20Lestari%2C%20Pontianak%20Tenggara%2C%20Kota%20Pontianak%2C%20Kalimantan%20Barat%2078111!5e0!3m2!1sid!2sid!4v1694270500000!5m2!1sid!2sid",
      cabang6: "https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3989.6812466456776!2d109.2953518!3d-0.0525301!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zMMKwMDMnMDkuMSJTIDEwOcKwMTcnNDMuMiJF!5e0!3m2!1sid!2sid!4v1694270600000!5m2!1sid!2sid"
    };
    peta.src = links[cabang];
  }
</script>



<!-- ========== GALERI ========== -->
<section class="bg-white text-white px-6 md:px-20 py-16">
  <div class="flex justify-between items-start mb-8">
    <div>
      <h2 class="text-2xl md:text-3xl font-bold text-primary mb-2">Kegiatan kami</h2>
      <p class="text-primary text-base">Dokumentasi Kegiatan Tim Kami Di Lapangan</p>
    </div>
    <a href="/galeri" class="bg-[#B0382E] text-white font-semibold px-5 py-2 rounded shadow hover:bg-[#1f2d49] transition">
      Lihat Selengkapnya
    </a>
  </div>

  <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
    <img src="home.jpeg" alt="Kegiatan 1" class="rounded-lg w-full h-64 object-cover" />
    <img src="home.jpeg" alt="Kegiatan 2" class="rounded-lg w-full h-64 object-cover" />
    <img src="home.jpeg" alt="Kegiatan 3" class="rounded-lg w-full h-64 object-cover" />
    <img src="home.jpeg" alt="Kegiatan 4" class="rounded-lg w-full h-64 object-cover" />
    <img src="home.jpeg" alt="Kegiatan 5" class="rounded-lg w-full h-64 object-cover" />
    <img src="home.jpeg" alt="Kegiatan 6" class="rounded-lg w-full h-64 object-cover" />
  </div>
</section>

@include('partials.cta')
@endsection
