# Menjalankan dan mendemokan KoperasiKu

Aplikasi yang dikembangkan berada di C:\laragon\www\koperasikuu\restore-local.

```powershell
cd C:\laragon\www\koperasikuu\restore-local
php artisan serve --host=127.0.0.1 --port=8001
```

Buka http://127.0.0.1:8001 dan gunakan akun admin lokal yang sudah dimiliki. Server port ini sudah dinyalakan saat pengerjaan. Port 8000 digunakan proyek lain; jangan memakainya untuk posting ke database yang sama dengan kode lama.

1. Buka **Buku Kas**, masukkan hasil hitung kas pembukaan sebenarnya beserta tanggal, sumber/alasan dan konfirmasi. Bila kas memang nol, masukkan nol. Developer tidak menebak nilainya.
2. Gunakan **Simulasi**: Rp6.000.000, 12 bulan, 1% flat → bunga Rp720.000, cicilan Rp560.000, total Rp6.720.000.
3. Buat pengajuan di tab **Transaksi → Pinjaman** untuk anggota aktif yang tidak memiliki pengajuan/pinjaman aktif. Cicilan dihitung server.
4. Tinjau pada **Pengajuan**, catat keputusan, lalu konfirmasi pencairan setelah kas cukup. Jadwal baru muncul setelah pencairan.
5. Catat pembayaran sebagian dari tab **Angsuran**; pelunasan menggunakan quotation pada menu Pengajuan. Kelebihan bayar dan retry duplikat dicegah.
6. Di **Buku Kas**, unduh kuitansi PDF atau lakukan pembatalan dengan alasan. Histori tetap tersimpan.
7. Gunakan **Jatuh Tempo**, badge pengingat, dashboard, laporan PDF/XLSX, Pengaturan, Aktivitas Admin dan Backup sesuai kebutuhan. Ekspor laporan memakai filter yang sama dengan layar.

Pinjaman legacy tetap memakai sisa historis, tanpa bunga/jadwal hasil tebakan. Jasa simpanan belum diaktifkan. QR ponsel membutuhkan RECEIPT_PUBLIC_URL HTTPS publik; instruksi server pada DEPLOYMENT_CHANGELOG.md. Sandbox pembayaran masih mock berlabel SIMULASI, bukan pembayaran nyata.

Tes otomatis aman dari data MySQL karena phpunit.xml memaksa SQLite :memory::
```powershell
php artisan test --compact
```

Verifikasi HTTP membuat akun QA sementara dan menghapusnya; gunakan hanya lokal setelah izin pengujian:
```powershell
php tools/verify-restore.php --allow-temp-user
```

tools/verify-mysql-finance.php --rollback-only memeriksa integrasi dengan fixture transaksi MySQL yang di-rollback; ini dapat meninggalkan gap auto-increment. Tidak memakai migrate:fresh, reset, atau seed pada database pengguna.