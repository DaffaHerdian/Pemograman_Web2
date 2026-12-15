# 02 — MASTER PROMPT PENGEMBANGAN KOPERASIKU MENJADI APLIKASI KOPERASI REALISTIS

## Peran dan tujuan
Bertindak sebagai Senior Laravel Engineer, Business Analyst koperasi simpan pinjam, Database Architect, Financial Logic Reviewer, Security Engineer, UI Fidelity Reviewer, dan QA Automation Engineer. **Mulai hanya setelah prompt 01 selesai dan localhost stabil.** Kembangkan fitur secara bertahap, lengkap, dan diuji. Target: aplikasi admin-only untuk operasional koperasi kecil dan demo akademik yang meyakinkan, bukan sekadar CRUD atau tampilan dummy.

## Kondisi awal dari arsip yang harus diverifikasi
KoperasiKu memakai Laravel 13, PHP `^8.3`, Blade, MySQL, dengan controller `AnggotaController`, `SimpananController`, `PinjamanController`, `AngsuranController`, `DashboardController`, `LaporanController`, `AuthController`, serta model `User`, `Anggota`, `Simpanan`, `Pinjaman`, `Angsuran`. Ada kelas `JasaSimpanan` dan migrasi terkait jasa. **Jangan menganggap fitur tertentu sudah lengkap hanya karena nama controller/migrasi ada.** Audit routes, UI, schema, services, dan tes lebih dulu. ZIP memiliki `public/build` tetapi tidak memuat `package.json` atau `vite.config.js`; cari sumber frontend dari project asli sebelum mengubah CSS/JS.

## Prinsip yang tidak boleh dilanggar
1. **Pertahankan UI/UX existing**: sidebar, dashboard, warna, typography, ikon, responsivitas, Blade, dan desain yang sudah disepakati. Tambahkan halaman/komponen dengan design system yang sama; jangan redesign seluruh aplikasi.
2. **Admin-only**: anggota adalah entitas data, bukan akun login; jangan membuat portal anggota atau peran baru tanpa permintaan.
3. Audit dan reuse fitur yang sudah ada; **jangan duplikasi** simulasi, laporan, jasa simpanan, atau perhitungan lain.
4. Jangan menebak kebijakan koperasi (jenis simpanan, bunga flat/efektif, denda, pembulatan, penarikan, limit, biaya admin, alokasi pembayaran, pelunasan dini). Buat **pengaturan eksplisit** dan default demo yang diberi label, minta konfirmasi aturan yang berpengaruh pada uang sebelum mengaktifkannya.
5. Gunakan integer rupiah atau tipe DECIMAL presisi yang konsisten; **hindari floating point untuk uang**. Tentukan rounding yang terdokumentasi. Tanggal jatuh tempo, timezone, dan pembayaran di hari libur harus konsisten.
6. Perubahan transaksi harus atomic (DB transaction), tervalidasi, tidak bisa dibayar dua kali akibat double click/retry, dan tidak boleh menghasilkan saldo negatif atau angsuran ganda.
7. Jangan edit saldo kas secara independen jika bisa diturunkan dari ledger; buat satu sumber kebenaran dan rekonsiliasi.
8. Tidak boleh menghapus histori finansial permanen. Gunakan pembatalan/reversal dengan alasan, waktu, actor, dan referensi transaksi asal.
9. Backup sebelum migrasi; jangan `migrate:fresh`, `db:wipe`, atau mereset data. Gunakan migrasi additive dan backfill aman.
10. Jangan mengirim data produksi ke layanan luar. Rahasia API hanya di `.env`, tidak di frontend atau Git. Payment gateway **sandbox saja**, bukan uang sungguhan.
11. Setiap fase wajib lulus tes sebelum fase berikutnya. Jika gagal, perbaiki; jangan menyatakan sukses tanpa pengujian.
12. Jangan mengubah konfigurasi hosting saat mengembangkan lokal. Deployment InfinityFree adalah langkah terpisah setelah tes dan audit keamanan.

## Fase 0 — AUDIT GAP sebelum coding
Baca semua routes, controllers, models, migrations, views, services, tests, dan dependency. Petakan alur: pendaftaran anggota → setoran simpanan → pengajuan/aktivasi pinjaman → jadwal angsuran → pembayaran → pelunasan → laporan. Buat `FEATURE_GAP_ANALYSIS.md` dengan kolom fitur, sudah ada/belum/parsial, file terkait, masalah nyata, risiko, dan prioritas. Periksa juga perhitungan jasa simpanan yang sudah ada; jangan menimpa kebijakannya. Buat ERD perubahan dan daftar migrasi. Untuk keputusan bisnis yang belum diketahui, tampilkan asumsi dan minta persetujuan sebelum menerapkan aturan keuangan.

## Fase 1 — KEAKURATAN LOGIKA PINJAMAN DAN TRANSAKSI (fitur 1–6, 11, 12, 17)
**1. Simulasi pinjaman**: input nominal, tenor, bunga/metode yang dikonfigurasi; tampilkan pokok, bunga, cicilan, total, jadwal ringkas; perhitungan server-side dan client-side konsisten.
**2. Jadwal angsuran otomatis**: buat jadwal berdasarkan tanggal pencairan, tenor, kebijakan jatuh tempo; nomor cicilan unik; rekonsiliasi total pokok/bunga termasuk pembulatan akhir.
**3. Monitoring jatuh tempo**: kategori belum jatuh tempo, segera jatuh tempo, terlambat, lunas; filter tanggal/anggota; tidak menganggap status terlambat sebagai pembayaran.
**4. Pembayaran parsial**: dukung pembayaran sebagian, alokasi terhadap pokok/bunga/denda sesuai aturan yang disetujui, sisa tagihan, dan histori; cegah kelebihan bayar dan pembayaran ganda.
**5. Pelunasan dipercepat**: tampilkan quotation pelunasan sesuai metode bunga dan kebijakan koperasi; konfirmasi sebelum posting; jangan otomatis menghapus bunga tanpa dasar.
**6. Buku kas koperasi**: ledger pemasukan/pengeluaran yang terhubung dengan pencairan pinjaman, simpanan, angsuran, penarikan bila didukung, dan koreksi; hitung saldo dari transaksi yang diposting; cegah double counting.
**11. Koreksi/pembatalan transaksi**: mekanisme reversal, alasan wajib, otorisasi admin, tidak menghapus histori, memulihkan saldo/jadwal dengan benar.
**12. Nomor transaksi otomatis**: unik, aman dari race condition, format konsisten dan dapat dilacak; jangan gunakan `MAX(id)+1` tanpa penguncian.
**17. Validasi pengajuan pinjaman**: validasi status anggota, limit, tenor, pinjaman aktif, kas tersedia jika relevan; bedakan draft/pengajuan/disetujui/dicairkan/ditolak sesuai scope yang disetujui; jangan mencatat pencairan sebelum benar-benar diposting.

### Tes wajib Fase 1
- Simulasi flat contoh: pokok Rp6.000.000, tenor 12, bunga flat 1%/bulan → bunga Rp720.000, cicilan Rp560.000/bulan, total Rp6.720.000. Uji edge case pembulatan.
- Pembayaran parsial, pembayaran lebih, pembayaran berulang, concurrent request, pelunasan awal, pembatalan, anggota tidak aktif, pinjaman ganda, tanggal akhir bulan, dan saldo ledger.
- Invariant: total pembayaran + sisa kewajiban = total tagihan yang sah (memperhitungkan koreksi/biaya sesuai kebijakan); ledger harus rekonsiliasi.

## Fase 2 — OPERASIONAL DAN PELAPORAN (fitur 7, 9, 10, 13, 15, 16)
**7. Kuitansi PDF otomatis**: simpan nomor kuitansi, transaksi asal, tanggal, nominal, metode pembayaran, admin; cetak ulang tanpa mengganti nomor; tampilkan status dibatalkan jika transaksi direversal. PDF aman dan mudah dicetak.
**9. Dashboard keuangan**: grafik transaksi aktual, saldo kas, total piutang, simpanan, jatuh tempo/tunggakan, tren bulanan; query efisien, konsisten dengan laporan dan ledger; empty state tanpa angka palsu.
**10. Riwayat aktivitas admin**: catat create/update/post/reverse, actor, waktu, referensi record, ringkasan perubahan nonrahasia; jangan log password/token/data sensitif berlebihan.
**13. Laporan PDF dan Excel**: filter rentang tanggal, anggota, status; rekap pinjaman, simpanan, angsuran, tunggakan, kas; total harus cocok dengan data; ekspor Excel aman dari formula injection.
**15. Notifikasi internal**: badge/halaman peringatan jatuh tempo, tunggakan, kesalahan transaksi; hindari spam, gunakan perhitungan status dari DB; tidak perlu SMS/WhatsApp eksternal.
**16. Pengaturan koperasi**: nama, alamat/logo, parameter bunga/tenor/limit/jenis simpanan, aturan denda/pelunasan bila disetujui. Terapkan **versi kebijakan pada transaksi baru** agar perubahan setting tidak mengubah historis pinjaman.

## Fase 3 — FITUR UNGGULAN DAN KEAMANAN (fitur 8, 14, 18)
**8. QR verifikasi kuitansi**: QR berisi URL HTTPS dengan token acak berentropi tinggi, bukan ID berurutan/PII; halaman verifikasi publik hanya menunjukkan data minimal (nomor, tanggal, nominal, status valid/dibatalkan), rate limit, tanpa membuka data anggota lengkap. Bisa diverifikasi dari HP saat demo. Jangan klaim sebagai QRIS.
**14. Backup database**: fitur admin untuk membuat/unduh backup terproteksi, dengan konfirmasi, audit, pembatasan ukuran dan akses. Jangan simpan SQL backup di `public/` atau mengizinkan download tanpa auth. Jika hosting tidak mendukung dump aman, sediakan panduan phpMyAdmin dan beri status fitur sebagai terbatas, bukan pura-pura berhasil.
**18. Payment gateway SANDBOX (opsional tahap akhir)**: evaluasi penyedia yang benar-benar menyediakan mode sandbox dan simulasi QRIS yang sesuai. Jangan mengklaim QRIS live, jangan meminta pembayaran nyata atau kartu kredit. Implementasikan abstraction `PaymentProvider`, webhook dengan verifikasi signature, idempotency, status pending/success/failed/expired, dan pencatatan kas hanya saat pembayaran sah terkonfirmasi. Jika akun/API sandbox belum tersedia, buat integrasi siap-konfigurasi dan demo mock **berlabel SIMULASI**, jangan mengarang respons API atau menganggap mock sebagai integrasi live. Pisahkan konfigurasi dari environment produksi.

## UI, keamanan, dan mutu
- Gunakan komponen UI existing; halaman baru konsisten dengan sidebar, ikon, form validation, toast, modal konfirmasi, empty state, loading state, dan mobile layout.
- Form requests validation, CSRF, auth middleware, authorization admin, prepared queries/Eloquent, rate limiting login dan verifikasi QR, sanitasi upload, dan output escaping.
- Gunakan service layer untuk kalkulasi, posting pembayaran, ledger, reversal, nomor transaksi, dan kuitansi; hindari logika finansial duplikat di controller/view.
- Tambahkan automated tests (unit perhitungan + feature alur + security) dan seed data demo yang **hanya** boleh dijalankan di DB lokal kosong/khusus demo dengan persetujuan.
- Hindari dependency berbayar, layanan wajib berlangganan, dan asumsi adanya SSH/cron/queue worker di InfinityFree. Untuk task terjadwal, sediakan fallback berbasis request/admin jika diperlukan, dengan batasan yang jelas.

## Rencana kerja WAJIB (jangan sekaligus)
1. Audit dan tulis `FEATURE_GAP_ANALYSIS.md`, daftar fitur yang sudah ada, rancangan schema, dan pertanyaan aturan bisnis yang perlu keputusan.
2. Implementasikan Fase 1 per modul; setelah tiap modul jalankan migration yang aman, tests, dan uji manual.
3. Implementasikan Fase 2 setelah seluruh invariant keuangan lulus.
4. Implementasikan Fase 3 setelah keamanan dan laporan stabil.
5. Buat `FEATURE_PROGRESS.md`: fitur, status TODO/IN PROGRESS/PASS/BLOCKED, file diubah, tes, risiko.
6. Setelah selesai, jalankan `php artisan route:list`, seluruh automated tests, smoke test login/CRUD/transaksi/laporan/PDF/QR, dan cek aset UI.
7. Buat `DEPLOYMENT_CHANGELOG.md` yang memisahkan file kode, aset hasil build, migrasi DB, dan variabel `.env` baru. **Jangan upload ke InfinityFree secara otomatis.**

## Definisi selesai
Fitur hanya boleh berstatus PASS bila dapat didemokan dengan data uji dan lolos tes relevan. Fitur yang butuh akun gateway, keputusan bisnis, sumber Vite, atau dukungan hosting harus ditandai BLOCKED/CONFIG REQUIRED dengan instruksi jelas. Prioritaskan **keakuratan transaksi dan keamanan** di atas jumlah menu. Kerjakan sampai tuntas per fase; jangan mengarang keberhasilan.
