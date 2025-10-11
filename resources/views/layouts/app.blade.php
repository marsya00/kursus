<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title', 'Kampung Inggris Pontianak')</title>
  <link rel="icon" href="{{ asset('favicon.png') }}" type="png">

  <!-- Font & Tailwind -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
  <script src="https://cdn.tailwindcss.com"></script> 
  <script src="//unpkg.com/alpinejs" defer></script>
  <!-- Swiper CSS -->
  <link rel="stylesheet" href="https://unpkg.com/swiper/swiper-bundle.min.css" />

  <!-- Custom Tailwind Color -->
  <style>
    body {
      font-family: 'Poppins', sans-serif;
    }

    .bg-primary    { background-color: #F0F8FF; }
    .bg-secondary  { background-color: #2F4165; }
    .bg-biru      { background-color: #C8D9E6; }
    .bg-abu     { background-color: #858585; }

    .text-primary   { color: #2F4165; }
    .text-secondary { color: #F0F8FF; }
    .text-abu    { color: #858585; }
    .text-dark      { color: #5E5E5E; }
  </style>
</head>
<body class="bg-primary text-primary">

  @include('partials.navbar')

  <main>
    @yield('content')
  </main>

  {{-- tanpa Footer di daftar --}}
  @if (!Request::is('daftar'))
    @include('partials.footer')
  @endif

<!-- Floating WhatsApp -->
<div x-data="{ open: false }" class="fixed bottom-5 right-5 z-50">

  <!-- Tombol utama -->
  <button @click="open = !open" 
          class="relative bg-green-500 hover:bg-green-600 text-white p-4 rounded-full shadow-xl flex items-center justify-center transition-all duration-300">
    <!-- Icon WhatsApp -->
    <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" fill="currentColor" viewBox="0 0 24 24">
      <path d="M20.52 3.48A11.92 11.92 0 0 0 12.07 0C5.4 0 .13 5.5.13 12.18c0 2.15.57 4.26 1.66 6.12L0 
      24l5.9-1.55a12.17 12.17 0 0 0 6.14 1.6h.01c6.67 0 12.07-5.42 12.07-12.09 0-3.22-1.24-6.23-3.57-8.
      48zM12.07 22a10 10 0 0 1-5.2-1.46l-.37-.22-3.49.91.93-3.4-.24-.35a10.03 10.03 0 1 1 8.37 4.52zm5.
      5-7.56c-.3-.15-1.78-.88-2.05-.98-.27-.1-.47-.15-.66.15-.19.29-.76.97-.93 1.17-.17.2-.34.22-.64.07a8.
      4 8.4 0 0 1-2.48-1.53 9.25 9.25 0 0 1-1.71-2.12c-.18-.3-.02-.47.13-.62.13-.13.3-.34.45-.51.15-.17.2-
      .29.3-.48.1-.2.05-.37-.03-.52-.07-.15-.66-1.6-.91-2.19-.24-.57-.48-.5-.66-.51h-.57c-.19 0-.5.07-.76.37s
      -1 1-.95 2.4c.05 1.4.96 2.75 1.1 2.94.13.2 1.9 2.9 4.62 4.07 2.7 1.15 2.7.77 3.18.72.48-.06 1.57-.64 1.8-1
      .26.23-.62.23-1.15.16-1.26-.06-.1-.26-.16-.56-.3z"/>
    </svg>

    <!-- Notifikasi merah -->
    <span class="absolute -top-1 -right-1 bg-red-500 text-white text-xs font-bold px-2 py-0.5 rounded-full animate-pulse">
      2
    </span>
  </button>

  <!-- Popup Card -->
  <div x-show="open" 
       x-transition:enter="transform transition duration-300 ease-out"
       x-transition:enter-start="translate-y-5 opacity-0 scale-95"
       x-transition:enter-end="translate-y-0 opacity-100 scale-100"
       x-transition:leave="transform transition duration-200 ease-in"
       x-transition:leave-start="opacity-100 scale-100"
       x-transition:leave-end="opacity-0 scale-95"
       class="absolute bottom-16 right-0 w-80 backdrop-blur-xl bg-white/90 rounded-2xl shadow-2xl p-5 text-left border border-gray-200">
    
    <!-- Icon headset -->
    <div class="flex justify-center mb-4">
      <div class="bg-green-100 text-green-600 p-3 rounded-full shadow-md">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" fill="currentColor" viewBox="0 0 24 24">
          <path d="M12 1a9 9 0 0 0-9 9v2a5 5 0 0 0 5 5h1v-2H8a3 3 0 0 1-3-3v-2a7 7 0 0 1 14 0v2a3 3 0 0 1-3 3h-1v2h1a5 5 0 0 0 5-5v-2a9 9 0 0 0-9-9z"/>
        </svg>
      </div>
    </div>

    <!-- Teks -->
    <p class="text-gray-800 text-sm mb-2 font-medium">
      Ada pertanyaan? Langsung chat kami aja kak 😉
    </p>
    <p class="text-gray-500 text-xs mb-4">
      Service Hour : <span class="font-semibold">08.00 – 17.00 WIB</span>
    </p>

    <!-- Tombol CS 1 -->
<a href="https://wa.me/6281258994231" target="_blank" 
   class="flex items-center justify-center gap-2 w-full bg-green-500 hover:bg-green-600 text-white py-2 rounded-full mb-2 text-sm font-semibold transition">
  <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 0C5.37 0 0 5.19 0 11.6c0 2.04.55 4.05 1.59 5.8L0 24l6.2-1.63a12.3 12.3 0 0 0 5.8 1.44c6.63 0 12-5.19 12-11.6S18.63 0 12 0z"/></svg>
  Customer Service Pal 4   
</a>

<!-- Tombol CS 2 -->
<a href="https://wa.me/6282357852303" target="_blank" 
   class="flex items-center justify-center gap-2 w-full bg-green-500 hover:bg-green-600 text-white py-2 rounded-full mb-2 text-sm font-semibold transition">
  <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 0C5.37 0 0 5.19 0 11.6c0 2.04.55 4.05 1.59 5.8L0 24l6.2-1.63a12.3 12.3 0 0 0 5.8 1.44c6.63 0 12-5.19 12-11.6S18.63 0 12 0z"/></svg>
  Customer Service Podomoro
</a>

<!-- Tombol CS 3 -->
<a href="https://wa.me/6281349762765" target="_blank" 
   class="flex items-center justify-center gap-2 w-full bg-green-500 hover:bg-green-600 text-white py-2 rounded-full mb-2 text-sm font-semibold transition">
  <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 0C5.37 0 0 5.19 0 11.6c0 2.04.55 4.05 1.59 5.8L0 24l6.2-1.63a12.3 12.3 0 0 0 5.8 1.44c6.63 0 12-5.19 12-11.6S18.63 0 12 0z"/></svg>
  Customer Service Tantay 2 
</a>

<!-- Tombol CS 4 -->
<a href="https://wa.me/6282156313700" target="_blank" 
   class="flex items-center justify-center gap-2 w-full bg-green-500 hover:bg-green-600 text-white py-2 rounded-full mb-2 text-sm font-semibold transition">
  <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 0C5.37 0 0 5.19 0 11.6c0 2.04.55 4.05 1.59 5.8L0 24l6.2-1.63a12.3 12.3 0 0 0 5.8 1.44c6.63 0 12-5.19 12-11.6S18.63 0 12 0z"/></svg>
  Customer Service Pal 6   
</a>

<!-- Tombol CS 5 -->
<a href="https://wa.me/6282172122035" target="_blank" 
   class="flex items-center justify-center gap-2 w-full bg-green-500 hover:bg-green-600 text-white py-2 rounded-full mb-2 text-sm font-semibold transition">
  <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 0C5.37 0 0 5.19 0 11.6c0 2.04.55 4.05 1.59 5.8L0 24l6.2-1.63a12.3 12.3 0 0 0 5.8 1.44c6.63 0 12-5.19 12-11.6S18.63 0 12 0z"/></svg>
  Customer Service Paris 2 
</a>

<!-- Tombol CS 6 -->
<a href="https://wa.me/6282156313733" target="_blank" 
   class="flex items-center justify-center gap-2 w-full bg-green-500 hover:bg-green-600 text-white py-2 rounded-full text-sm font-semibold transition">
  <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 0C5.37 0 0 5.19 0 11.6c0 2.04.55 4.05 1.59 5.8L0 24l6.2-1.63a12.3 12.3 0 0 0 5.8 1.44c6.63 0 12-5.19 12-11.6S18.63 0 12 0z"/></svg>
  Customer Service Ampera
</a>

  </div>
</div>


  <!-- Script to hide text -->
  <script>
    setTimeout(() => {
      const text = document.getElementById('wa-text');
      if (text) {
        text.style.display = 'none';
      }

      const btn = document.getElementById('whatsappButton');
      if (btn) {
        btn.classList.remove('gap-3');
        btn.classList.add('px-3', 'py-3');
      }
    }, 5000); 
  </script>

  <script src="https://unpkg.com/swiper/swiper-bundle.min.js"></script>
  <script>
    const promoSwiper = new Swiper(".myPromoSwiper", {
      loop: true,
      autoplay: {
        delay: 5000,
      },
      pagination: {
        el: ".swiper-pagination",
        clickable: true,
      },
    });
  </script>

</body>
</html>
