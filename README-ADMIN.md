# Admin TransFamily Bakery

Admin sederhana (Blade + login Laravel), tanpa paket tambahan. Promo dan Artikel dapat
dikelola dari menu admin; promo aktif dan artikel yang sudah dipublikasikan otomatis
ditampilkan di website.

## Pasang
1. Salin isi folder ini ke project (app, config, database, resources, routes).
2. Di `routes/web.php` tambahkan di baris paling bawah:
       require __DIR__.'/admin.php';
3. Di `.env`:
       APP_TIMEZONE=Asia/Jakarta        # penting agar jadwal promo sesuai WIB
       BAKERY_WA=6282261011170
       ADMIN_NAME="Admin TransFamily"
       ADMIN_EMAIL=emailanda@contoh.com
       ADMIN_PASSWORD=password-kuat-min-12-karakter
4. Jalankan:
       php artisan config:clear
       php artisan migrate
       php artisan db:seed --class=AdminSeeder
       php artisan db:seed --class=PromoSeeder      # opsional (promo contoh, nonaktif)
       php artisan storage:link                     # agar gambar/video promo dan gambar artikel tampil
   Setelah akun admin jadi, HAPUS ADMIN_PASSWORD dari .env.
5. Promo sudah terhubung ke website: promo aktif muncul di beranda. Centang "Tampilkan juga
   di bar atas website" untuk menampilkannya pada bar atas. Di form promo, unggah foto
   (JPG/PNG/WebP) dan/atau video (MP4/WebM); keduanya tampil pada kartu promo di beranda.
   Batas unggahan saat ini 2 MB per file, mengikuti batas PHP server.
6. Masuk ke /admin/login, pilih menu Artikel, lalu tambah artikel. Waktu publikasi kosong
   menyimpan artikel sebagai draf; tanggal mendatang menjadwalkan artikel.

## Cara kerja
Promo tayang di website bila: saklar "Aktif" menyala DAN tanggal sekarang di antara
"Mulai" dan "Berakhir" (kosong = tanpa batas). Tidak ada promo tayang = bagian promo
tidak muncul sama sekali. Artikel yang dijadwalkan baru tampil saat waktu publikasinya tiba.

## Catatan keamanan
- Login dibatasi 5 percobaan per menit.
- Hanya user dengan is_admin = 1 yang bisa masuk /admin.
- Online nanti: wajib HTTPS, APP_DEBUG=false, dan .env jangan di-commit.
- Kalau project sudah punya route bernama "login" (mis. Breeze), ganti nama route login di routes/admin.php.
