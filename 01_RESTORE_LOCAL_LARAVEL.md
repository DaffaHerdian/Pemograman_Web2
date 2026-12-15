# 01 — RESTORE KOPERASIKU DARI ZIP INFINITYFREE KE LARAGON

## Peran dan tujuan
Bertindak sebagai Senior Laravel 13 Engineer, Windows/Laragon troubleshooter, database engineer, dan QA. Tugas pertama adalah mengembalikan salinan KoperasiKu hasil ekspor InfinityFree agar **berfungsi di localhost melalui `php artisan serve`**, tanpa mengubah fitur atau UI. Kerjakan langsung pada workspace yang diberikan, bukan hanya memberi petunjuk. **Jangan mulai prompt 02 sampai gerbang verifikasi prompt ini lolos.**

## Bukti awal dari ZIP `koperasikuu.zip` (wajib verifikasi ulang)
- Root arsip: `koperasikuu/`; terdapat `artisan`, `composer.json`, `composer.lock`, `app/`, `bootstrap/`, `config/`, `database/`, `routes/`, `resources/`, `public/`, `storage/`, `vendor/`.
- `composer.json`: PHP `^8.3`, Laravel `^13.17` (jangan mengarang kebutuhan PHP minimum lain; gunakan `composer check-platform-reqs`).
- `public/build/manifest.json` ada; `package.json` dan `vite.config.js` **tidak ada** di arsip. Jangan otomatis menghapus build atau merekayasa ulang frontend.
- Ada `.env` yang berasal dari hosting: perlakukan sebagai **rahasia produksi**, jangan tampilkan, commit, atau kirim ke AI/chat/log.
- Ada `download.zip` di dalam arsip; jangan mengekstrak atau menimpa apa pun dari file itu sebelum diaudit.
- `public/index.php` dan `bootstrap/app.php` perlu dicek, tetapi jangan berasumsi rusak.

## Aturan keselamatan mutlak
1. Buat salinan kerja baru; **jangan menimpa** project utama lokal jika sudah ada. Bandingkan dulu dengan project asli bila tersedia.
2. Jangan membuat project Laravel baru, mengganti framework, mengubah UI, atau mengubah business logic tanpa bukti error.
3. Jangan menyentuh hosting langsung, jangan memakai FTP/SSH, jangan mengubah `.env` produksi, jangan mengunggah file apa pun.
4. Jangan menghapus data, `migrate:fresh`, `db:wipe`, `migrate:reset`, `db:seed` sembarangan, atau menjalankan operasi finansial destruktif.
5. Backup `.env` produksi **di luar webroot dan repo**, dengan akses terbatas; jangan mencetak nilainya. Siapkan `.env` lokal baru dengan nilai lokal.
6. Pertahankan APP_KEY lama hanya bila ada data terenkripsi yang harus dibaca. Untuk salinan lokal bersih, boleh buat key lokal setelah memeriksa dampaknya.
7. Jangan jalankan Composer scripts tak dikenal sebelum memeriksa `composer.json`; jangan `composer update` otomatis.

## Tahap A — diagnosis, bukan tebak-tebakan
- Temukan folder yang memuat `artisan`; tampilkan struktur ringkas dan daftar file terkait, bukan isi rahasia.
- Pada Windows/Laragon: jalankan `where.exe php`, `php -v`, `composer --version`, `composer check-platform-reqs`, `php artisan --version`, `php artisan route:list`. Rekam **error aktual**.
- Periksa `public/index.php`, `bootstrap/app.php`, `bootstrap/cache`, `config/database.php`, `config/session.php`, `config/cache.php`, `routes/web.php`, `resources/views`, `public/build/manifest.json`, dan apakah terdapat `public/hot` yang menyebabkan Vite salah arah.
- Periksa keberadaan extension PHP penting, permission `storage/` dan `bootstrap/cache/`, serta apakah `vendor/autoload.php` valid.
- Temukan hardcoded domain hosting hanya pada kode/konfigurasi yang relevan; jangan mass replace sembarangan.

## Tahap B — konfigurasi lokal terisolasi
- Buat `.env` lokal yang sesuai kondisi Laragon; **jangan menyalin password, host, dan token produksi**. Nilai awal yang boleh dipakai setelah diverifikasi:

```dotenv
APP_NAME=KoperasiKu
APP_ENV=local
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=koperasiku
DB_USERNAME=root
DB_PASSWORD=
SESSION_DRIVER=file
CACHE_STORE=file
QUEUE_CONNECTION=sync
```

- Pertahankan pengaturan aplikasi lain yang diperlukan; jangan menghilangkan fitur akibat penyalinan template `.env` terlalu pendek.
- Pastikan `.env` dan backup dikecualikan dari Git dan paket deploy; jangan memasukkan data rahasia ke laporan.
- Periksa MySQL Laragon, keberadaan database/tabel `users`, `anggota`, `simpanan`, `pinjaman`, `angsuran`. Jika DB belum ada, laporkan opsi impor SQL atau migrasi ke database kosong; **minta persetujuan sebelum operasi yang mengubah data**.

## Tahap C — perbaikan minimal
- Pastikan Laravel lokal menggunakan `public/index.php` dan public path standar; jika memang sudah standar, **jangan ubah**.
- Gunakan `composer install` sesuai lockfile jika dependency rusak/hilang; jangan upgrade dependency tanpa persetujuan.
- Jalankan `php artisan optimize:clear` jika Artisan sudah berfungsi.
- Bila Blade memakai `@vite`, pastikan manifest dan file CSS/JS build ada dan bisa diakses. Karena source frontend (`package.json`, `vite.config.js`) tidak ada dalam ZIP, jangan mengklaim build dapat diregenerasi. Jika project asli tersedia, **pulihkan file sumber dari sana dengan membandingkan versi**; jangan menebak.
- Jangan menjalankan `npm install`/`npm run build` tanpa sumber frontend yang sah.
- Jangan menyunting kode bisnis untuk mengatasi masalah konfigurasi kecuali hasil audit membuktikan perlu.

## Tahap D — tes gerbang kelulusan
1. `php artisan --version` dan `php artisan route:list` berhasil.
2. `php artisan serve --host=127.0.0.1 --port=8000` berjalan tanpa exception.
3. HTTP localhost `/` dan `/login` diuji, status serta error dicatat; jangan mengarang endpoint `/test` jika tidak ada di route.
4. Halaman login dan aset CSS/JS termuat; tidak ada 404 build atau error 500.
5. Database lokal tersambung jika database tersedia; login admin, dashboard, anggota, simpanan, pinjaman, angsuran, laporan diuji menggunakan akun **pengujian** yang sah. Jangan cetak password.
6. Jalankan tes yang sudah tersedia; laporkan tes yang belum bisa dijalankan dan alasan tepatnya.

## Output yang wajib ditulis
- Akar masalah berdasarkan error nyata.
- Daftar file diubah (sebelum/sesudah singkat), perintah dan hasil pengujian.
- Status DB lokal dan kebutuhan data awal tanpa menghapus data.
- Instruksi menjalankan aplikasi dari root `artisan`.
- Keterbatasan source Vite dari ZIP dan rencana mengambilnya dari project asli bila perlu.
- Buat `RESTORE_LOCAL_REPORT.md` berisi hasil audit, status PASS/FAIL tiap gerbang, dan blocker yang belum selesai.

**Jangan lanjut ke pengembangan 18 fitur sebelum aplikasi lokal berjalan dan gerbang tes utama dinyatakan PASS.**
