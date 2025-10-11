<footer class="bg-white text-primary px-6 md:px-20 py-8 border-t border-gray-200">
  <div class="grid grid-cols-1 md:grid-cols-5 gap-10 text-sm text-dark">

    <!-- Logo + Deskripsi -->
    <div class="space-y-3 text-center md:text-left col-span-1">
      <img src="{{ asset('logo.png') }}" alt="Logo Kampung Inggris" class="w-48 mx-auto md:mx-0">
      <p class="leading-relaxed">
        Rasakan atmosfer belajar bahasa Inggris yang berbeda bareng ratusan siswa dari berbagai kota lainnya di Kampung Inggris.
      </p>
    </div>

  <!-- admin place -->
 <div class="space-y-3 text-center md:text-left col-span-1">
    <h4 class="text-lg font-bold text-red-600">Admin Panel</h4>
    <ul class="space-y-1">
        <li>
            <a href="{{ route('admin.login') }}" class="text-red-600 hover:underline">
                Login
            </a>
        </li>
    </ul>
</div>


    <!-- Program Kelas -->
    <div class="space-y-3 text-center md:text-left col-span-1">
      <h4 class="text-lg font-bold text-red-600">Program Kelas</h4>
      <ul class="space-y-1">
        <li><a href="#" class="hover:underline hover:text-red-500">Reguler Class</a></li>
        <li><a href="#" class="hover:underline hover:text-red-500">Intensive Class</a></li>
        <li><a href="#" class="hover:underline hover:text-red-500">Saturday Class</a></li>
      </ul>
    </div>

    <!-- Cabang Kami -->
    <div class="space-y-3 text-center md:text-left col-span-1">
      <h4 class="text-lg font-bold text-red-600">Cabang Kami</h4>
      <ul class="space-y-1">
        <li>Kampung Inggris Pal 4</li>
        <li>Kampung Inggris Parit Haji Husin 2</li>
        <li>Kampung Inggris Sungai Jawi</li>
      </ul>
    </div>

    <!-- Kontak & Sosial Media -->
    <div class="space-y-3 text-center md:text-left col-span-1">
      <h4 class="text-lg font-bold text-red-600">Kontak Kami</h4>
      <p><strong>Email:</strong> <a href="mailto:kampunginggris@gmail.com" class="underline hover:text-red-500">kampunginggris@gmail.com</a></p>
      <p><strong>WhatsApp:</strong> <a href="https://wa.me/6285389848757" target="_blank" class="underline hover:text-red-500"><br>(+62) 853-8984-8757</a></p>
      <p><strong>Jam Operasional:</strong><br>Senin - Jumat: 08.00 - 20.00</p>

      <div class="mt-4">
    <h4 class="text-lg font-bold text-red-600 mb-2">Ikuti Kami</h4>
    <div class="flex justify-center md:justify-start gap-4 text-red-600">
      <a href="https://www.instagram.com/kampunginggris_pontianak/" target="_blank" class="hover:text-red-400">
        <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
          <path d="M7.75 2h8.5A5.75 5.75 0 0 1 22 7.75v8.5A5.75 5.75 0 0 1 16.25 22h-8.5A5.75 5.75 0 0 1 2 16.25v-8.5A5.75 5.75 0 0 1 7.75 2zm0 1.5A4.25 4.25 0 0 0 3.5 7.75v8.5A4.25 4.25 0 0 0 7.75 20.5h8.5A4.25 4.25 0 0 0 20.5 16.25v-8.5A4.25 4.25 0 0 0 16.25 3.5h-8.5zm8.5 2a.75.75 0 1 1 0 1.5.75.75 0 0 1 0-1.5zM12 7a5 5 0 1 1 0 10 5 5 0 0 1 0-10zm0 1.5a3.5 3.5 0 1 0 0 7 3.5 3.5 0 0 0 0-7z" />
        </svg>
      </a>
      <!-- Tambah ikon lainnya jika ada -->
    </div>
  </div>
    </div>
  </div>

  <!-- Copyright -->
  <div class="mt-4 text-center text-sm text-gray-500">
    &copy; 2025 PT. Kampung Inggris Pontianak · All rights reserved.
  </div>
</footer>
