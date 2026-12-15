# FEATURE_PROGRESS

16 Oktober 2026. Implementasi berada di **restore-local**, memakai MySQL **koperasiku** yang dipilih pengguna. Restore dan audit selesai; aturan demo disetujui. Backup privat dibuat sebelum migrasi. Tidak ada upload hosting.

## Validasi
- **42 automated tests PASS, 502 assertions**: unit, feature, financial invariants, PDF/XLSX, QR, auth, CSRF, throttle, upload, rollback. Bukti: audit/phpunit-results.xml.
- Alur MySQL nyata PASS dalam transaksi rollback: pengajuan, persetujuan, pencairan, 12 jadwal, partial payment, retry tanpa duplikasi, pelunasan, reversal, ledger dan kuitansi. Semua jumlah baris kembali sama. Bukti: audit/mysql-flow-results.json.
- Dua koneksi MySQL mengonfirmasi SELECT FOR UPDATE pada cash_book menahan penulis kedua (lock timeout 1205); keduanya rollback. Uji ini membuktikan serialisasi writer, bukan load test HTTP berskala besar.
- Smoke HTTP login, seluruh halaman existing/baru, laporan dan aset PASS. Bukti: audit/restore-http-results.json. Font CSS dan delapan file font lokal HTTP 200.
- Edge headless desktop 1440×1000 dan mobile 390×844 PASS tanpa horizontal overflow; browser menghitung Rp6.720.000 untuk Rp6 juta/12 bulan/1%. Screenshot dan hasil: audit/browser-results.json, dashboard-desktop.png, simulator-desktop.png, cash-mobile.png.
- composer check-platform-reqs, route:list, migration status, view:cache berhasil. Backup service diuji membuat dump sungguhan di storage privat, tanpa data QA persisten.
- Hash kolom historis users, anggota, simpanan, pinjaman, angsuran tetap cocok dengan baseline pra-migrasi.

## Status per fitur
| # | Fitur | Status | Implementasi / batas |
| --- | --- | --- | --- |
| 1 | Simulasi | PASS | LoanCalculator, FinanceController, simulator Blade; UI mengambil rumus server yang sama |
| 2 | Jadwal otomatis | PASS | Dibuat saat pencairan, nomor unik, rekonsiliasi pokok/bunga dan akhir bulan |
| 3 | Monitoring | PASS | Belum/segera/terlambat/lunas; filter as-of/anggota/status; legacy tidak diberi jadwal tebakan |
| 4 | Partial payment | PASS | Finance::pay, allocation bunga/pokok, lock, overpay guard, idempotency dan payload-conflict guard |
| 5 | Pelunasan dini | PASS | Quotation, konfirmasi, pemeriksaan ulang sisa dan bunga kontrak |
| 6 | Buku kas | PASS / pembukaan perlu diisi admin | Ledger sumber saldo, posting atomic dan larangan kas negatif; angka pembukaan belum diketahui sehingga belum diisi |
| 7 | Kuitansi PDF | PASS | ReceiptService, Documents; nomor tetap, actor, nominal, metode, status dibatalkan |
| 8 | QR verifikasi | CONFIG REQUIRED untuk demo ponsel | Generator SVG/PDF, token acak 256-bit, hash lookup, privasi dan rate limit PASS. RECEIPT_PUBLIC_URL HTTPS publik belum tersedia; belum diuji scan ponsel |
| 9 | Dashboard | PASS | Saldo ledger, piutang, distribusi jumlah kontrak, tren kas 6 bulan, jadwal/reminder; tanpa angka dummy |
| 10 | Aktivitas admin | PASS | Posting/reversal/keputusan, perubahan anggota/settings dan ekspor; ringkasan tanpa password/token/PII |
| 11 | Reversal | PASS untuk transaksi baru | Histori tidak dihapus, koreksi saldo/alokasi, alasan/actor/waktu/referensi. Transaksi legacy tanpa ledger tidak dikoreksi dengan tebakan; pencairan yang sudah punya histori bayar diblokir dari reversal langsung |
| 12 | Nomor transaksi | PASS | ULID + tanggal, unique DB; ordinal pembayaran di bawah lock writer, jadwal punya constraint unik terpisah |
| 13 | PDF / Excel | PASS | Enam laporan: anggota, simpanan, pinjaman, angsuran efektif, tunggakan, kas. Satu filter/query untuk layar/cetak/PDF/XLSX; formula injection ditangani; maksimal 5.000 baris |
| 14 | Backup admin | PASS lokal / LIMITED hosting | Auth + password ulang + konfirmasi, batas 50 MB/120 detik, dua per jam, audit, storage privat; download menghapus file sementara. Hosting tanpa mysqldump/proc_open menampilkan panduan phpMyAdmin |
| 15 | Notifikasi internal | PASS | Badge dan monitoring dari jadwal DB; tidak membuat spam notifikasi duplikat atau mengirim pesan keluar |
| 16 | Pengaturan | PASS untuk scope disetujui | Identitas, logo PNG/JPG di-reencode, bunga flat/limit/tenor dan snapshot versi. Jenis simpanan existing dipertahankan; jasa simpanan tetap nonaktif menunggu persetujuan terpisah |
| 17 | Validasi pengajuan | PASS | Anggota aktif, limit, tenor, pinjaman aktif ganda, lifecycle submitted/approved/disbursed/rejected, kas cukup saat cair |
| 18 | Gateway sandbox opsional | BLOCKED / CONFIG REQUIRED | Interface PaymentProvider dan mock lokal pending berlabel SIMULASI tersedia. Mock tidak mengubah kas; webhook fail-closed. Adapter provider, attempt/event workflow, signature sah dan uji sandbox provider belum diimplementasikan tanpa akun/API sandbox. Bukan integrasi live |

## Batas operasional
Gunakan **http://127.0.0.1:8001** dan kode restore-local untuk semua penulisan baru. Port 8000 milik proyek lain dibiarkan berjalan; writer dari kode lama/SQL langsung tidak mengikuti lock, ledger dan invariant kode baru. Jangan menjalankan dua versi aplikasi untuk posting pada database yang sama.

APP_KEY lokal perlu dipertahankan setelah kuitansi digunakan, karena token QR terenkripsi untuk cetak ulang. Autoincrement dapat memiliki gap akibat fixture QA/rollback; tidak ada perubahan/hapus data historis.

Sisa kebutuhan eksternal: kas pembukaan terverifikasi dari admin, URL HTTPS publik untuk scan QR melalui ponsel, akun/kredensial sandbox bila fitur opsional 18 ingin diteruskan, dan audit kemampuan hosting sebelum deployment. Tidak ada permintaan unggah atau pembayaran nyata.
## Tambahan latihan data dummy
DemoFlowSeeder dan command koperasi:demo menyiapkan delapan anggota/skenario pada SQLite terpisah. Sudah dijalankan dan server latihan aktif di port 8002. Aplikasi utama/MySQL tidak diganti. Panduan langkah demi langkah: DEMO_FLOW_GUIDE.md. Seeder menolak MySQL dan tidak menggandakan data saat diulang.
