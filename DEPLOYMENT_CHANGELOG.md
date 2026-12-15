# DEPLOYMENT_CHANGELOG

16 Oktober 2026. Perubahan siap ditinjau secara lokal. **Belum diunggah ke InfinityFree**. Root sumber hosting dipertahankan; jalankan aplikasi yang dikembangkan dari restore-local.

## Kode
- Service: LoanCalculator, Finance, ReceiptService, ReportData, Documents, Identity, DatabaseBackup.
- Controller: FinanceController, OperationsController, ReportController, BackupController, PaymentController; integrasi pada Pinjaman/Angsuran/Simpanan/Dashboard/Anggota existing. Validasi FormRequest untuk mutasi keuangan.
- Blade operasional memakai layout, palet teal, Inter, Material Symbols, tab/modal/toast existing. Tambah layar pengajuan/simulasi/monitor/kas/pelunasan/kuitansi/laporan/settings/audit/backup/sandbox.
- Query tab transaksi dipindahkan dari Blade ke controller. Pembayaran yang dibatalkan ditandai dalam histori dan dikecualikan dari total penerimaan efektif. Link tab angsuran diperbaiki.
- Tanggal efektif formulir, validasi, jadwal dan header mengikuti Asia/Jakarta, termasuk saat hari UTC masih berbeda. Konvensi timestamp aplikasi existing dipertahankan; data waktu historis tidak di-backfill.
- Login dan verifikasi publik di-rate-limit. Backup memerlukan password admin ulang. Storage local tidak menyediakan route download generik. PDF tidak boleh memuat remote resource/PHP; upload logo dibatasi dan di-reencode PNG.
- PaymentProvider + SimulationProvider hanya scaffold lokal; endpoint mock tidak memposting kas, webhook tidak menerima sukses palsu. Fitur provider sandbox belum lengkap dan tidak boleh diaktifkan sebagai pembayaran.
- Dependency baru gratis: dompdf/dompdf, openspout/openspout 4.32, bacon/bacon-qr-code. Composer memasang dev dependency dari lock tanpa scripts; penambahan paket dokumen memperbarui lock secara terarah. Paket Boost/MCP/roster/yaml yang tertinggal di lock source tetapi tidak diminta composer.json terhapus saat resolusi terarah; framework tidak di-upgrade.
- Inventaris kode/aset berubah: restore-local/audit/changed-files.json. Tidak ada repository Git pada ekspor.

## Aset
- package.json/vite.config.js dipulihkan dari sumber lokal yang hash lock/CSS/JS-nya dibandingkan; package-lock baru disimpan. npm build telah berhasil diuji saat restore; build awal dipertahankan dan semua entry manifest HTTP 200.
- public/fonts/fonts.css + delapan font binary Inter/Material Symbols dihosting lokal, lengkap lisensi, agar ikon tidak tampil sebagai teks ketika CDN font lambat. public/build tetap valid. Tailwind/Alpine runtime existing masih CDN; tidak mengklaim seluruh UI dapat offline.
- Sidebar ponsel sekarang tertutup ketika halaman dimuat; style/struktur utama dipertahankan.

## Migrasi database
Dilakukan pada koperasiku setelah persetujuan pengguna dan backup privat:
1. Existing pending 2026_10_09_135101_add_jasa_to_koperasi_tables. Hanya additive; posting jasa simpanan dinonaktifkan dalam migrasi berikut.
2. 2026_10_16_180000_add_financial_operations: policies, cash_book, financial_transactions, ledger_entries, loan_schedules, payment_allocations, activity_logs; kolom workflow/policy pinjaman dan referensi transaksi nullable pada domain legacy.
3. 2026_10_16_190000_add_receipts_and_identity: receipts dan cooperative_identity.

Nilai historis kolom existing tidak berubah (verifikasi hash kelima tabel utama PASS). Tidak ada backfill bunga atau jadwal pada legacy, tidak ada reset/fresh/seed finansial persisten. Saldo pembukaan kas belum diisi. Fixture integrasi MySQL di-rollback, semua row count kembali sama; autoincrement boleh memiliki gap.

Backup pra-migrasi: C:\Users\user\AppData\Local\KoperasiKuBackups\20261016-172510\koperasiku-before-upgrade.sql; backup sebelum fase 2 berada di folder sama dengan nama koperasiku-before-phase2.sql. Metadata hash/ukuran tanpa isi SQL tersedia dalam audit/database-backup*.json. Dump berhasil dibuat dan struktur/header/tabel diverifikasi; belum melakukan latihan restore dump ke database MySQL terpisah.

Migrasi finansial baru sengaja menolak rollback drop table yang dapat menghapus histori. Pemulihan harus memakai backup terverifikasi dan rencana rekonsiliasi terpisah, bukan rollback destruktif ke database aktif.

## Variabel environment dan runtime
- .env hosting asli tidak diubah atau dicetak.
- Restore-local memakai konfigurasi lokal dan APP_KEY lokal; URL port 8001. Jangan mengganti key setelah token kuitansi terenkripsi mulai dipakai.
- RECEIPT_PUBLIC_URL: opsional, origin HTTPS publik aplikasi yang benar, tanpa token/password; diperlukan untuk QR yang bisa diakses ponsel. Jangan isi domain contoh sebagai aktivasi.
- MYSQLDUMP_PATH: opsional, lokasi executable dump di server; default lokal Laragon. Hosting tanpa dukungan dump aman memakai panduan phpMyAdmin.
- Tidak ada secret gateway ditambahkan. Akun/API dan adapter sandbox terverifikasi masih diperlukan bila fitur opsional dilanjutkan.
- PHP ^8.3 source dipertahankan. Seluruh platform requirements pada PHP Laragon 8.4.12 PASS; verifikasi hosting terhadap lock sebelum deployment, bukan menganggap cocok tanpa cek.

## Paket deploy dan pengoperasian
Jangan sertakan .env, arsip/download.zip, SQL, audit, tools QA, tests, browser profile, node_modules, log/session/cache, atau storage/app/private/backups dalam paket publik. .gitignore/.gitattributes telah menandai pengecualian, tetapi zip manual harus memilih file dengan benar. Root dokumen web harus public/. Dependency production perlu composer install --no-dev sesuai lock, bukan composer update.

Gunakan hanya versi restore-local untuk posting pada database ini. Server proyek lain di port 8000 tidak dihentikan; kode lama tidak mengenal ledger/lock baru dan tidak aman dipakai bergantian untuk transaksi setelah aktivasi.

## Validasi
42 tes/502 assertions PASS; alur finansial MySQL rollback PASS; serialisasi dua koneksi MySQL PASS; HTTP localhost, manifest/font, PDF/XLSX/QR keamanan dan Edge desktop/mobile PASS. Bukti detail dan batas konfigurasi pada FEATURE_PROGRESS.md. QR scan ponsel dan gateway provider tidak diklaim lulus.
## Data latihan lokal
Ditambahkan database/seeders/DemoFlowSeeder.php, app/Console/Commands/PrepareDemo.php dan tests/Feature/DemoFlowSeederTest.php. Command koperasi:demo membuat file database/demo-flow.sqlite dan .env.demo khusus latihan; keduanya dikecualikan dari Git/paket deploy. Tidak ada seed tambahan pada MySQL utama. RUN_DEMO.ps1 menyalakan latihan port 8002 dengan --env=demo --no-reload. Panduan: DEMO_FLOW_GUIDE.md.

## Perapian UI lokal — 16 Oktober 2026
- Layout bersama memakai jarak konten, navigasi berkelompok, kontrol dan tabel yang lebih lega; warna teal dan font existing dipertahankan.
- Form Buku Kas, Laporan, Pengajuan, Pengaturan, Jatuh Tempo, dan Simulasi dirapikan. Filter lanjutan dan tindakan pengajuan memakai disclosure agar layar lebih ringkas. Modal diberi x-cloak untuk mencegah tampil bertumpuk sebelum Alpine siap.
- Tambahan stylesheet public/css/ui.css dengan versi cache berbasis waktu file; tidak memerlukan build ulang.
- Validasi: kompilasi Blade berhasil; suite regresi 42 tes / 502 assertions lulus setelah perubahan utama. Pemeriksaan browser akhir 7 tampilan desktop/ponsel di port 8001 lulus tanpa overflow halaman; akun dan sesi QA sementara telah dihapus. Bukti lokal audit/after-ui-results.json dan tangkapan layar terkait.
## Penyederhanaan alur operasional — 16 Oktober 2026
- Pecah Transaksi menjadi Simpanan dan Angsuran; hapus tab/daftar/form pinjaman duplikat. Pusatkan pengajuan, keputusan, pencairan dan riwayat di menu Pinjaman, dengan satu formulir pengajuan baru.
- Hapus menu Form Anggota dan Simulasi yang terpisah; akses lewat tombol pada halaman terkait. Hapus halaman sandbox pembayaran dan route GET-nya yang belum operasional; endpoint developer tetap tidak memposting uang.
- Tautan lama diarahkan ke alur baru. Detail menampilkan status workflow dan hanya menawarkan angsuran untuk pinjaman yang sudah cair. Tombol Bayar angsuran membawa pilihan pinjaman ke formulir pembayaran.
- Dashboard memuat petunjuk langkah dan persiapan kas. Panduan aktif: FLOW_GUIDE.md.
- Tidak ada migrasi atau penghapusan data. Kompilasi Blade PASS; 43 tes / 516 assertions PASS; tujuh tampilan browser desktop/ponsel di port 8001 tanpa overflow halaman.
## Tiga laporan utama — 16 Oktober 2026
Halaman Laporan menampilkan Simpanan, Pinjaman, dan Angsuran sebagai pilihan terpisah; default Simpanan. Setiap jenis dapat difilter periode/anggota dan dicetak atau diekspor PDF/Excel. Tambahkan ID anggota pada ketiganya, jenis setoran/penarikan pada Simpanan, dan ID pinjaman pada Angsuran. Label proses pinjaman serta filter pada hasil cetak dibuat mudah dibaca. Endpoint laporan tambahan lama tetap kompatibel. Tidak mengubah data atau aturan angsuran.

## Perapian dokumen cetak, PDF, dan Excel — 16 Oktober 2026
- Layout dokumen bersama pada resources/views/layouts/document.blade.php: kop koperasi, metadata periode, tabel teal, nominal rata kanan, ringkasan total, tanda tangan, serta footer. Preview browser menyerupai lembar kertas dan kontrol disembunyikan saat dicetak.
- Laporan pinjaman dengan banyak kolom memakai A4 landscape; laporan lain portrait. PDF menggunakan media print, header tabel berulang dan nomor halaman. Kuitansi memakai layout serupa dengan identitas transaksi dan status pembatalan tetap dipertahankan.
- Excel memakai judul/periode, lebar kolom, header teal, baris selang-seling, header tetap, autofilter dan nominal numerik berformat. Pencegahan formula injection pada nilai teks tetap berlaku.
- Validasi: 43 tes / 552 assertions PASS; tiga preview browser cetak di port 8001 tanpa overflow. PDF asli dirender melalui fasilitas PDF Windows: Simpanan 11 baris dan Pinjaman 6 baris masing-masing satu halaman; contoh 90 baris empat halaman dengan header berulang; kuitansi contoh satu halaman. Pratinjau di audit/styled-* hanya untuk pemeriksaan lokal, dikecualikan dari deploy.
- Tidak mengubah data atau perhitungan transaksi. File PDF/Excel yang telah diunduh perlu diunduh ulang untuk mendapat desain terbaru.
## Validasi input lokal — 17 Oktober 2026
- Tambah dan edit anggota memakai aturan yang sama: NIK tepat 16 digit ASCII dan unik; telepon hanya digit maksimal 15 karakter; nama memakai huruf Unicode, spasi dan tanda baca nama tanpa angka.
- Telepon koperasi juga divalidasi hanya digit. Nama institusi dan alamat tetap dapat memuat angka yang sesuai konteks.
- public/js/input-constraints.js membatasi ketikan/paste pada nama, NIK, telepon dan seluruh input angka; notasi eksponen serta simbol +/- ditolak untuk kolom angka nonnegatif. Pattern HTML dan validasi server tetap berlaku. Pesan kesalahan menggunakan bahasa Indonesia.
- Validasi: 48 tes / 636 assertions PASS, kompilasi Blade PASS, 13 pemeriksaan perilaku input pada browser 8001 PASS. Pengujian formulir di browser tidak menyimpan perubahan anggota; akun QA sementara dibersihkan.
- Berlaku pada restore-local. Paket InfinityFree yang terpisah belum dibuat ulang; push GitHub ditunda atas permintaan pengguna.