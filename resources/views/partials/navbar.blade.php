<nav class="fixed top-0 w-full z-50 bg-white text-secondary shadow px-10 md:px-20 py-4">
  <div class="flex justify-between items-center">
    <!-- Logo -->
    <div class="flex items-center gap-2">
      <img src="/logo.png" alt="logo" class="h-10">
    </div>

    <!-- Burger Button (Mobile only) -->
    <button class="md:hidden focus:outline-none" onclick="document.getElementById('nav-menu').classList.toggle('hidden')">
      <svg class="w-6 h-6 text-secondary" fill="none" stroke="currentColor" viewBox="0 0 24 24"
           xmlns="http://www.w3.org/2000/svg">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="M4 6h16M4 12h16M4 18h16"/>
      </svg>
    </button>

    <!-- Desktop Menu -->
    <ul class="hidden md:flex gap-10 text-lg font-medium">
      <li>
        <a href="/" class="{{ request()->is('/') ? 'text-[#B0382E] font-bold' : 'text-[#5E5E5E] hover:text-secondary' }}">Home</a>
      </li>
      <li>
        <a href="/tentang" class="{{ request()->is('tentang') ? 'text-[#B0382E] font-bold' : 'text-[#5E5E5E] hover:text-secondary' }}">Tentang Kami</a>
      </li>
      <li>
        <a href="/program" class="{{ request()->is('program') ? 'text-[#B0382E] font-bold' : 'text-[#5E5E5E] hover:text-secondary' }}">Program</a>
      </li>
      <li>
        <a href="/galeri" class="{{ request()->is('galeri') ? 'text-[#B0382E] font-bold' : 'text-[#5E5E5E] hover:text-secondary' }}">Galeri</a>
      </li>
      <li>
        <a href="{{ route('daftar') }}" class="bg-[#B0382E] text-white px-4 py-2 rounded-md hover:bg-[#1f2d49]">
          Daftar
        </a>
      </li>
    </ul>
  </div>

  <!-- Mobile Menu -->
  <div id="nav-menu" class="md:hidden hidden mt-4">
    <ul class="flex flex-col gap-3 text-sm font-medium">
      <li>
        <a href="/" class="{{ request()->is('/') ? 'text-[#B0382E] font-bold' : 'text-[#5E5E5E] hover:text-secondary' }}">Home</a>
      </li>
      <li>
        <a href="/tentang" class="{{ request()->is('tentang') ? 'text-[#B0382E] font-bold' : 'text-[#5E5E5E] hover:text-secondary' }}">Tentang Kami</a>
      </li>
      <li>
        <a href="/program" class="{{ request()->is('program') ? 'text-[#B0382E] font-bold' : 'text-[#5E5E5E] hover:text-secondary' }}">Program</a>
      </li>
      <li>
        <a href="/galeri" class="{{ request()->is('galeri') ? 'text-[#B0382E] font-bold' : 'text-[#5E5E5E] hover:text-secondary' }}">Galeri</a>
      </li>
      <li>
        <a href="{{ route('daftar') }}" class="bg-[#B0382E] text-white px-4 py-2 rounded-md hover:bg-[#1f2d49]">
          Daftar
        </a>
      </li>
    </ul>
  </div>
</nav>
