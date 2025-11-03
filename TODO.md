# TODO: Menambahkan Class Cabang ke Tabel Program

## Completed Tasks
- [x] Buat migration untuk tabel cabangs dengan kolom nama_cabang dan alamat
- [x] Buat model Cabang dengan fillable dan relasi hasMany ke Program
- [x] Buat migration untuk menambahkan kolom cabang_id ke tabel programs
- [x] Update model Program: tambahkan cabang_id ke fillable dan relasi belongsTo ke Cabang
- [x] Jalankan php artisan migrate untuk menerapkan perubahan
- [x] Update AdminProgramController: tambahkan import Cabang, load cabang di index/create/edit, tambahkan cabang_id ke validation
- [x] Update view program.blade.php: tambahkan kolom Cabang di tabel
- [x] Update buatprogram.blade.php: tambahkan dropdown select untuk cabang
- [x] Update editprogram.blade.php: tambahkan dropdown select untuk cabang
- [x] Buat seeder data cabang menggunakan tinker

## Next Steps
- [x] Update tampilan program publik untuk menampilkan paket langganan per 3, 6, dan 10 bulan
- [x] Jalankan seeder untuk bundle 3, 6, 10 bulan
- [x] Buat data cabang menggunakan tinker
- [x] Hapus duplikasi data cabang (ada 12, sekarang 6)
- [x] Duplikasi program yang ada ke semua cabang (total 36 program: 6 program x 6 cabang)
- [x] Update ProgramController untuk hanya tampilkan program dari cabang Podomoro di halaman publik
- [x] Update grid layout program publik menjadi 3 kolom maksimal (bukan 4)
- [x] Update tampilan program: teks rata tengah, harga bulanan lebih besar dan menonjol
- [x] Update ukuran kotak program menjadi sama besar (h-80) dan konten center
- [x] Update urutan program: Reguler dulu, Intensive, lalu Online Class di bawah Intensive
- [x] Update layout program menjadi 4 susun ke bawah: 3 kotak Reguler, 2 kotak Intensive, 2 kotak Saturday, 1 kotak Online
- [x] Tambahkan pilihan cabang di halaman daftar, filter program berdasarkan cabang yang dipilih
- [x] Update opsi jam program sesuai spesifikasi: Intensive Morning (08:30-11:45), Intensive Full-day (08:30-15:30), Saturday (09:30-11:30 & 13:00-15:00), Saturday Full-day (09:30-15:00), Online (16:30-17:30 & 19:30-20:30)
- [x] Test dashboard admin untuk memastikan cabang muncul di tabel program dan form create/edit
- [x] Jika ada program yang sudah ada tanpa cabang, pertimbangkan untuk update atau handle null
- [x] Duplikasi program Saturday Class, Saturday Full-day Class, dan Online Class dari Podomoro ke semua cabang lainnya
