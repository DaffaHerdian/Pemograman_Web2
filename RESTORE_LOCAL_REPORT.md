> Tahap 01: laporan baseline restore sebelum pengembangan fitur. Migrasi dan fitur sesudah persetujuan pengguna dicatat pada FEATURE_PROGRESS.md dan DEPLOYMENT_CHANGELOG.md.

# Laporan restore lokal KoperasiKu

Tanggal: 16 Oktober 2026 (Asia/Bangkok).
Status: PASS gerbang utama restore. Tahap 02 boleh dianalisis setelah laporan ini ditulis.

## Lokasi dan isolasi
- Sumber asli: C:\laragon\www\koperasikuu. Kode aplikasi dan .env sumber tidak diubah.
- Salinan kerja: C:\laragon\www\koperasikuu\restore-local.
- Backup .env hosting di luar webroot/repo, dalam direktori privat: C:\Users\user\AppData\Local\Temp\koperasikuu-private-be51ed573cad43e89b5ca91311cc34ce\hosting.env. Direktori temp bukan arsip jangka panjang. Nilainya tidak dicetak.
- download.zip tidak diekstrak atau dipakai; tidak ikut salinan kerja.
- Database yang dipakai adalah MySQL lokal yang sudah tersedia, bukan database hosting.

## Diagnosis dan bukti
- where.exe php: PHP Laragon 8.4.12; Composer 2.10.2.
- composer check-platform-reqs: PASS seluruh requirement vendor. php artisan --version: Laravel 13.33.0. composer.json meminta PHP ^8.3 dan Laravel ^13.17.
- public/index.php dan bootstrap/app.php standar; tidak diperbaiki karena tidak ada bukti kerusakan.
- Tidak ditemukan hardcoded domain InfinityFree pada app/bootstrap/config/resources/routes. public/hot tidak ada.
- Vendor autoload dan Artisan valid. Tidak menjalankan composer update/install atau script setup.
- Port 8000 ternyata dipakai proses PHP proyek koperasikuusbnrny milik pengguna. Pengujian awal ke port itu tidak dianggap bukti salinan restore; 404 aset awal berasal dari proyek tersebut. Proses pengguna tidak dihentikan. Seluruh gerbang diulang pada port 8001 dengan server salinan restore.
- Aset build sumber ternyata lengkap. JS app berukuran nol sah karena resources/js/app.js hanya berisi komentar. Seluruh aset build asli berhasil HTTP 200 pada server yang benar.
- package.json dan vite.config.js tidak ada dalam ekspor. Dipulihkan dari proyek lokal koperasikuusbnrny setelah SHA256 composer.lock, resources/css/app.css, resources/js/app.js, public/index.php, bootstrap/app.php cocok. composer.json pembanding berbeda karena tambahan laravel/boost dan script discover; composer.json itu tidak disalin.
- npm install --ignore-scripts --no-audit --no-fund berhasil, menghasilkan package-lock.json baru. npm run build berhasil. Peringatan fontaine opsional tidak memblokir build. Build asli dikembalikan sesudah tes build agar UI hasil ekspor dipertahankan; manifest asal juga disimpan di audit/original-build. Tidak ada perubahan business logic/UI.
- Izin sandbox menolak beberapa penulisan .env/config/direktori. Penulisan terbatas pada salinan kerja dijalankan melalui eskalasi yang disetujui otomatis; tidak ada perubahan ACL proyek asli.

## Perubahan pada salinan kerja
- .env baru: environment local, URL port 8001, MySQL loopback, session/cache file, queue sync, mail log. Tidak menyalin host/password/token hosting.
- APP_KEY lokal baru, setelah pencarian app/models tidak menemukan cast encrypted atau penggunaan Crypt/encrypt; tidak memakai session hosting.
- .gitignore/.gitattributes: abaikan env, arsip, SQL, dependency dan runtime rahasia; tidak ada repository Git pada ekspor ini. Jangan membuat paket deploy dengan memasukkan .env atau runtime.
- storage dan bootstrap/cache lokal dapat ditulis. Cache/session/log hosting tidak dipakai sebagai runtime salinan.
- package.json/vite.config.js: dipulihkan dari referensi yang dibandingkan; package-lock.json baru mengunci hasil install.
- tools/verify-restore.php: verifikasi HTTP localhost menggunakan akun uji sementara yang diizinkan pengguna. Password acak hanya berada di memori. Akun dan session akun uji dihapus setelah pengujian.
- audit/restore-http-results.json: bukti tiap pengujian tanpa data pribadi/kredensial.

## Database dan data
Koneksi MySQL 127.0.0.1:3306 berhasil. Database koperasiku sudah tersedia: users 1, anggota 11, simpanan 9, pinjaman 5, angsuran 18; migrations 7. Tidak menjalankan migrasi, seed, impor, reset, maupun operasi finansial. Hanya membuat/menghapus satu akun QA sementara sesuai izin pengguna; urutan auto-increment users dapat bertambah. Jumlah baris semua tabel tersebut kembali sama. Tidak membutuhkan data awal untuk gerbang restore.

## Gerbang verifikasi
| Gerbang | Status | Bukti |
| --- | --- | --- |
| Platform Composer | PASS | Seluruh requirement sukses |
| Artisan version + route:list | PASS | Laravel 13.33.0; 26 route termasuk vendor |
| artisan serve | PASS, penyesuaian port | Server port 8001; port 8000 sudah digunakan proyek lain |
| GET / dan /login | PASS | HTTP 200 |
| Login akun QA | PASS | POST dengan CSRF asli HTTP 302; dashboard terautentikasi HTTP 200 |
| Dashboard, anggota/list/create/detail/edit | PASS | HTTP 200 |
| Simpanan, pinjaman/detail, angsuran | PASS | HTTP 200; dua index redirect 302 ke tab simpanan yang tepat lalu HTTP 200 |
| Laporan dan print 4 jenis | PASS | Semua HTTP 200 |
| Seluruh aset manifest | PASS | Semua HTTP 200; tidak ada 404/500 |
| MySQL dan tabel utama | PASS | Tersambung; row count sebelum/sesudah sama |
| Test suite bawaan | TIDAK TERSEDIA | Ekspor tidak memiliki tests/, phpunit.xml, vendor/bin/phpunit atau Collision dev; php artisan test menghasilkan Command test is not defined |
| Uji tulis transaksi finansial | TIDAK DIJALANKAN | Restore hanya menguji baca dan login agar data yang sudah ada aman |
| Rendering visual browser/CDN eksternal | BELUM DIVERIFIKASI VISUAL | Halaman memakai Tailwind/Alpine/Google Fonts CDN; uji HTTP lokal tidak membuktikan tampilan offline/browser |

## Menjalankan
Dari PowerShell:
```powershell
cd C:\laragon\www\koperasikuu\restore-local
php artisan serve --host=127.0.0.1 --port=8001
```
Buka http://127.0.0.1:8001. Server tersebut sudah dinyalakan selama pengerjaan. Port 8000 hanya boleh dipakai setelah server proyek lain dihentikan oleh pemiliknya; sesuaikan APP_URL lokal jika mengganti port.

Ulang gerbang HTTP hanya setelah izin membuat akun uji sementara:
```powershell
php tools/verify-restore.php --allow-temp-user
```

Tidak ada blocker runtime utama. Keterbatasan test suite dan inspeksi visual dicatat di atas; tidak diklaim lulus. Tahap 02 akan bekerja pada salinan restore, dengan perlindungan data sesuai instruksinya.