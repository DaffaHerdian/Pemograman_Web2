> Catatan terbaru: server latihan 8002 sudah dihentikan atas permintaan pengguna. Untuk aplikasi aktif gunakan http://127.0.0.1:8001 dan ikuti FLOW_GUIDE.md. Nama menu dalam panduan latihan lama di bawah dapat berbeda.

# Belajar alur KoperasiKu dengan data dummy

**Buka latihan: http://127.0.0.1:8002**

Login: **admin@koperasiku.id** / **@Admin001**.

Mode latihan menggunakan database SQLite `restore-local/database/demo-flow.sqlite` dengan data fiktif. Aplikasi utama di port 8001 tetap memakai MySQL koperasiku. Nama anggota latihan diawali DEMO; identitas pada kuitansi/laporan juga bertuliskan LATIHAN DATA FIKTIF.

## Alur besarnya

```mermaid
flowchart LR
 A[Kas pembukaan] --> B[Data anggota]
 B --> C[Setoran simpanan]
 B --> D[Pengajuan pinjaman]
 D --> E[Disetujui admin]
 E --> F[Pencairan dana]
 F --> G[Jadwal cicilan otomatis]
 G --> H[Bayar angsuran]
 H --> I[Lunas]
 H --> J[Kuitansi dan laporan]
```

Simpanan dan pinjaman punya alur berbeda. Anggota bisa menyimpan tanpa meminjam. Mengajukan atau menyetujui pinjaman belum berarti uang keluar; kas baru berkurang saat pencairan dikonfirmasi.

| Kegiatan | Apa yang berubah? |
| --- | --- |
| Kas pembukaan | Menetapkan dana awal yang benar-benar tersedia; pada latihan diisi dana fiktif Rp20 juta |
| Setoran simpanan | Kas koperasi bertambah dan saldo simpanan anggota bertambah |
| Penarikan Sukarela | Kas dan saldo sukarela berkurang; keduanya harus cukup |
| Pengajuan / persetujuan | Status administrasi berubah, belum ada kas keluar |
| Pencairan | Kas berkurang, piutang tercatat, jadwal cicilan dibuat |
| Bayar angsuran | Kas bertambah, kewajiban pinjaman berkurang; bunga lalu pokok pada jadwal tertua |
| Pembatalan / reversal | Dibuat transaksi pembalik dengan alasan; transaksi asal dan kuitansinya tetap tersimpan |

## Data yang sudah tersedia

| Anggota | Contoh kondisi | Lihat di menu |
| --- | --- | --- |
| DEMO Budi | Pinjaman Rp6 juta/12 bulan; sudah bayar Rp560 ribu dan parsial Rp100 ribu. Sisa pokok + bunga Rp6.060.000; ada cicilan terlambat | Pengajuan, Transaksi → Angsuran, Jatuh Tempo → Terlambat |
| DEMO Siti | Pinjaman Rp3 juta/6 bulan sudah lunas; ada penarikan Sukarela Rp100 ribu | Pengajuan, Transaksi, Buku Kas |
| DEMO Rina | Pinjaman Rp2 juta/6 bulan, jatuh tempo pertama dalam tujuh hari sesudah dataset dibuat | Jatuh Tempo → Segera |
| DEMO Dewi | Pinjaman Rp1 juta/4 bulan, baru dicairkan; belum jatuh tempo | Jatuh Tempo → Belum jatuh tempo |
| DEMO Adi | Pengajuan Rp1 juta/6 bulan menunggu keputusan; cocok untuk latihan selanjutnya | Pengajuan |
| DEMO Mira | Pengajuan Rp1,5 juta/6 bulan sudah disetujui, belum dicairkan | Pengajuan |
| DEMO Eko | Pengajuan ditolak; setoran Rp50 ribu salah input sudah direversal | Pengajuan, Buku Kas, kuitansi dibatalkan |
| DEMO Agus | Anggota tidak aktif, tidak bisa mengajukan pinjaman | Anggota |

Tanggal dibuat relatif terhadap hari seeder dijalankan. Jika latihan dibuka beberapa hari kemudian, status jatuh tempo mengikuti tanggal sebenarnya. Saldo kas **tepat setelah seed Rp16.790.000**; angka akan berubah ketika kamu berlatih menambah transaksi.

## Coba sendiri: lanjutkan pengajuan Adi

1. Masuk **Pengajuan**. Cari **DEMO Adi**, status `submitted` (menunggu keputusan).
2. Pilih **Setujui**, tulis alasan misalnya `Pengajuan latihan disetujui`, centang konfirmasi, lalu simpan. Status menjadi `approved`; kas belum berubah.
3. Pada Adi, isi tanggal hari ini, centang bahwa dana benar-benar dicairkan, lalu klik **Catat pencairan**. Pada latihan, ini mensimulasikan dana keluar Rp1 juta. Status menjadi `disbursed`.
4. Buka **Jatuh Tempo** untuk melihat enam jadwal Adi. Total tagihan kontraknya Rp1.060.000: pokok Rp1 juta + bunga flat Rp60 ribu. Pembulatan terakhir ditangani server.
5. Buka **Transaksi → Angsuran → Tambah Angsuran**. Pilih Adi, tanggal hari ini, bayar **Rp100.000**. Ini pembayaran sebagian, tidak harus satu cicilan penuh.
6. Buka **Buku Kas**. Ada kas keluar pencairan Rp1 juta dan kas masuk pembayaran Rp100 ribu. Unduh **kuitansi PDF** pada pembayaran.
7. Kembali ke **Pengajuan → Adi → Tinjau pelunasan**. Sisa tagihan menjadi **Rp960.000**, jika belum ada pembayaran atau koreksi lain. Bunga kontrak tidak otomatis dihapus saat pelunasan dini.
8. Bila ingin mencoba melunasi, periksa quotation, centang dana diterima dan konfirmasi. Status menjadi `closed`/Lunas. Cek kembali laporan dan kas.

Untuk mempelajari reversal, buka transaksi pembayaran di **Buku Kas → Koreksi/pembatalan**, isi alasan dan konfirmasi. Kewajiban kembali naik dan kas berkurang. Kuitansi asal menjadi dibatalkan. Histori tidak dihapus.

## Cara menyiapkan dan menyalakan ulang

Dari PowerShell:

```powershell
cd C:\laragon\www\koperasikuu\restore-local
php artisan koperasi:demo
php artisan serve --env=demo --host=127.0.0.1 --port=8002 --tries=1 --no-reload
```

Atau jalankan `RUN_DEMO.ps1` dari folder utama. Server latihan sudah dinyalakan saat pengerjaan; perintah serve digunakan kembali setelah server berhenti. Gunakan `--no-reload` seperti contoh agar seluruh konfigurasi latihan diteruskan ke server PHP.

Command `koperasi:demo` memakai `database/seeders/DemoFlowSeeder.php`. Seeder memanggil service Finance untuk membuat ledger, jadwal, alokasi, kuitansi dan audit yang konsisten. Menjalankan ulang command tidak menggandakan atau mereset data latihan yang sudah ada. Seeder menolak database MySQL utama dan database non-demo yang berisi data.

File `.env.demo` menyimpan key khusus latihan dan dikecualikan dari Git. Pertahankan key agar kuitansi latihan dapat dicetak ulang. File SQLite latihan juga dikecualikan dari paket deploy. QR publik dan gateway tetap mengikuti batas konfigurasi pada FEATURE_PROGRESS.md.

## Hasil pemeriksaan

42 tes otomatis / 502 assertions lulus, termasuk rekonsiliasi dataset, empat kategori jatuh tempo, guard data existing dan seed ulang tanpa duplikasi. Login latihan, halaman, saldo Rp16.790.000, pembacaan token kuitansi dan PDF telah diuji melalui localhost port 8002. Hash data historis MySQL utama tetap sama.