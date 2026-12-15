> Catatan status: dokumen berikut adalah baseline audit sebelum implementasi. Persetujuan aturan dan target DB sudah diterima, migrasi/implementasi sudah berjalan. Status terkini dan hasil tes terdapat pada FEATURE_PROGRESS.md; bagian PENDING di baseline dipertahankan sebagai temuan awal.

# FEATURE_GAP_ANALYSIS — KoperasiKu

Audit 16 Oktober 2026. Fase 0 selesai. Basis audit: salinan restore-local, schema MySQL lokal koperasiku, seluruh route/controller/model/migrasi, Blade, JasaSimpanan, config auth/session/cache/database, Composer dan sumber frontend yang dipulihkan. Tidak menjalankan transaksi finansial pada data lama. Tidak ada layanan luar menerima data anggota.

## Kesimpulan prioritas
Restore berjalan. Belum aman menganggap CRUD lama sebagai operasional keuangan lengkap. Risiko tertinggi adalah pembayaran bersamaan/berulang, uang dari input cicilan manual, tidak ada ledger, dan tidak ada audit/reversal. Tidak ada migrasi upgrade yang dijalankan. Aturan demo belum disetujui; jangan aktifkan bunga, pembulatan, denda, alokasi atau saldo pembukaan berdasarkan dugaan.

## Inventaris dan alur aktual
- AuthController: login session dan logout; anggota bukan User. Semua User saat ini diperlakukan sebagai admin, tidak ada registrasi publik. POST login belum throttle.
- AnggotaController + empat views anggota: list/search/filter, create/update/detail/delete. Penghapusan diblokir jika punya transaksi; tidak aktif adalah alternatif. Perlu locking konsisten terhadap transaksi baru dan audit perubahan.
- SimpananController: setoran positif dan penarikan sukarela sebagai baris negatif; DECIMAL(15,2), BigDecimal untuk penarikan; lock anggota dalam DB transaction sudah ada. Tidak ada idempotency, ledger, nomor/kuitansi/actor. Dropdown anggota aktif tidak sama dengan validasi status di server.
- PinjamanController: store langsung menghasilkan Berjalan; sisa awal sama dengan pokok; batas Rp10 juta, tenor min 1 tanpa max; cicilan per bulan dipercayai dari request. Tidak ada status pengajuan/persetujuan/pencairan, bunga, jadwal, cek pinjaman aktif atau kas.
- AngsuranController: pembayaran boleh sebagian; hanya mengurangi pokok. Cek kelebihan bayar dilakukan sebelum transaction tanpa lock; count()+1 rawan concurrency; pengurangan memakai operator PHP pada string DECIMAL sehingga menjadi float. Tidak ada bunga/denda/jadwal/idempotency/unique nomor angsuran.
- Pinjaman/angsuran index sengaja redirect ke /simpanan?tab=...; ini perilaku normal, bukan route hilang.
- transaksi/simpanan.blade.php: tiga tab dan modal existing. Query pinjaman/angsuran/dropdown masih di Blade; pindahkan ke controller tanpa mengubah design. Tidak ada simulator tersendiri untuk diduplikasi. Link tambah angsuran di detail memakai #angsuran sedangkan tab memakai query tab; perbaiki saat modul UI terkait diimplementasikan.
- DashboardController: agregasi nyata dari DB; transaksi terbaru hanya simpanan + pinjaman, angsuran belum dimasukkan. Piutang berjalan dipakai untuk menghitung bagian lunas sehingga pembayaran parsial dapat tampil seolah proporsi pinjaman lunas. Belum ada saldo kas/umur tunggakan/tren bulanan.
- LaporanController: laporan 4 jenis sudah ada; index memiliki filter sebagian, tetapi print() mengambil ulang semua data tanpa filter. HTML window.print bukan generator PDF. Identitas/alamat cetak masih contoh hardcoded.
- JasaSimpanan: rata-rata saldo harian positif sukarela, tarif bulanan/100, dibagi hari kalender dalam bulan, BigDecimal 2 desimal HALF_UP; zona Asia/Jakarta; periode berurutan ditutup setelah akhir bulan; termasuk jasa periode lampau sebagai saldo. Kelas memakai lock pengaturan dan unique anggota/periode pada rancangan migrasi. Kebijakan ini harus dipertahankan dan diuji secara khusus.
- Migrasi jasa 2026_10_09_135101 ada di source tetapi BELUM applied. pengaturan_koperasi dan kolom jasa tidak ada pada DB aktual. Simpanan fillable belum memuat periode_jasa/tarif_jasa; Pinjaman dan Angsuran belum fillable/cast seluruh kolom jasa. Kelas belum direferensikan routes/controllers. Jangan mengklaim jasa sudah berjalan atau menyalin defaultnya ke transaksi lama.
- Tests/phpunit/Collision tidak tersedia di ekspor. composer test gagal karena command test tidak ada. Gerbang HTTP ditambahkan terpisah; ini belum pengganti tes invariant keuangan.
- Frontend: Blade, Tailwind CDN, Alpine CDN, Inter, Material Symbols, teal #0F766E. Pertahankan layout/sidebar/tab/modal/empty state/toast dan responsiveness. Sumber package/Vite pulih dari pembanding dengan hash lock/CSS/JS yang identik. Tidak perlu redesign atau framework baru.

## Gap 18 fitur
| # / fitur | Keadaan | File/bukti terkait | Masalah nyata / risiko | Prioritas |
| --- | --- | --- | --- | --- |
| 1 Simulasi | Belum | PinjamanController::store; transaksi/simpanan modal | Cicilan input manual, tidak ada kalkulasi server, bunga tidak diterapkan | P0 |
| 2 Jadwal otomatis | Belum | migrations pinjaman/angsuran | Hanya histori pembayaran, tidak ada tagihan/tanggal jatuh tempo/unique cicilan | P0 |
| 3 Monitoring | Belum | dashboard/detail pinjaman | Status hanya Berjalan/Lunas, tak bisa membedakan tunggakan | P1 |
| 4 Pembayaran parsial | Parsial | AngsuranController::store | Partial pokok ada; float, cek sebelum lock, count+1, tidak ada allocation/idempotency | P0 |
| 5 Pelunasan dini | Belum | AngsuranController | Membayar seluruh sisa pokok bisa menutup status, tetapi tidak ada quote/kebijakan bunga/konfirmasi | P0 |
| 6 Buku kas | Belum | schema aktual | Belum ada ledger/kas; tidak boleh menganggap simpanan sama dengan kas tersedia | P0 |
| 7 Kuitansi PDF | Belum | routes/views | Tidak ada transaksi/kuitansi/nomor tetap/renderer PDF/actor | P1 |
| 8 QR verifikasi | Belum | routes/web.php | Tidak ada token publik, HTTPS demo, rate limit, QR lokal | P2 |
| 9 Dashboard keuangan | Parsial | DashboardController, dashboard/index | Data nyata ada; status proporsi tidak tepat; kas/tren/tunggakan belum ada | P1 |
| 10 Aktivitas admin | Belum | schema/controller | Tidak ada audit trail; aktor transaksi tidak tersimpan | P1 |
| 11 Reversal | Belum | semua transaksi | Tidak ada pembatalan referensial atau alasan/waktu/actor; data lama tetap harus utuh | P0 |
| 12 Nomor otomatis | Belum | model/migrations | PK numeric bukan nomor transaksi; ordinal pembayaran count+1 rawan race | P0 |
| 13 PDF/Excel laporan | Parsial | LaporanController, laporan/index/print | Print HTML ada; filter cetak hilang; XLSX/PDF belum ada, formula injection perlu diuji | P1 |
| 14 Backup admin | Belum | routes/schema | Tidak ada endpoint/admin confirmation/audit/storage privat; kemampuan dump hosting belum diketahui | P2 |
| 15 Notifikasi | Belum | layouts/app, dashboard | Tidak ada reminder hasil perhitungan jadwal/status, badge/dedup | P1 |
| 16 Pengaturan | Parsial source saja | JasaSimpanan, migrasi jasa | Table/kolom belum di DB; UI/routing/version snapshot belum ada; default source bukan persetujuan | P0/P1 |
| 17 Validasi pinjaman | Parsial | PinjamanController + modal | Hanya exists/min/max; status aktif hanya filter UI; tidak ada limit tenor/active-loan/cash/lifecycle | P0 |
| 18 Gateway sandbox | Belum | tidak ada SDK/provider/webhook | API/account belum ada; opsional setelah fase 1–3; mock harus SIMULASI, tanpa uang nyata | P3/CONFIG REQUIRED |

## Bukti schema aktual (tanpa PII)
users 1, anggota 11, simpanan 9, pinjaman 5, angsuran 18; 7 migrasi applied. pengaturan_koperasi tidak ada. Semua nominal domain DECIMAL(15,2). pinjaman.status enum Berjalan/Lunas. Belum ada jadwal, allocations, transaksi, ledger, audit, receipt, policy version. Tidak ditemukan kelompok nomor angsuran ganda atau sisa pinjaman negatif pada data saat audit; itu bukan jaminan keamanan request bersamaan.

## ERD usulan, BELUM diterapkan
```mermaid
erDiagram
    USERS ||--o{ TRANSAKSI : posts
    USERS ||--o{ AUDIT_LOG : acts
    ANGGOTA ||--o{ SIMPANAN : owns
    ANGGOTA ||--o{ PINJAMAN : borrows
    POLICY_VERSIONS ||--o{ PINJAMAN : snapshots
    PINJAMAN ||--o{ JADWAL_ANGSURAN : schedules
    PINJAMAN ||--o{ ANGSURAN : receives
    ANGSURAN ||--o{ PAYMENT_ALLOCATIONS : allocates
    JADWAL_ANGSURAN ||--o{ PAYMENT_ALLOCATIONS : settles
    TRANSAKSI ||--o| SIMPANAN : references
    TRANSAKSI ||--o| ANGSURAN : references
    TRANSAKSI ||--o{ LEDGER_ENTRIES : moves_cash
    TRANSAKSI ||--o| KUITANSI : receipts
    TRANSAKSI ||--o| TRANSAKSI : reverses
    TRANSAKSI ||--o{ PAYMENT_ATTEMPTS : sandbox
```
Pengaturan koperasi existing tetap menjadi sumber kebijakan jasa simpanan, tidak membuat versi pengaturan paralel yang menyimpang. policy_versions menyimpan snapshot aturan yang disetujui untuk kontrak baru. Jasa yang dikapitalisasi adalah transaksi nonkas; tidak boleh masuk sebagai kas masuk palsu.

## Daftar migrasi usulan dan strategi backfill
1. Audit/backup DB privat dahulu; verifikasi dump dapat dibaca/restore pada DB terpisah. Tidak mengganti atau memodifikasi migrasi applied.
2. Migrasi jasa existing hanya setelah kebijakan/kompatibilitas diverifikasi. Default source 0.25% dan 1% tidak otomatis disetujui. Perbaiki fillable/cast dan panggilan service sebelum aktivasi. Tidak backfill jasa kontrak lama dari tarif baru.
3. Tambah policy_versions (snapshot JSON, nomor versi unik, approved_by, approved_at); field nullable policy_version_id dan lifecycle_status terpisah di pinjaman untuk tidak merusak enum legacy. Kontrak lama ditandai legacy, tidak dibebani bunga/jadwal hasil tebakan.
4. Tambah transaksi (UUID/ULID unik, nomor tetap unik, jenis, actor, tanggal efektif, nominal DECIMAL, idempotency_key unik, request_hash, status, reversal_of unik nullable, alasan/waktu). Duplikasi key dengan payload sama mengembalikan transaksi semula; payload berbeda ditolak.
5. Tambah jadwal_angsuran unik (id_pinjaman, nomor), due_date dan komponen pokok/bunga/denda DECIMAL; payment_allocations FK angsuran/jadwal/komponen. Tidak memakai nomor histori pembayaran sebagai nomor jadwal.
6. Tambah ledger_entries (transaction_id, arah, amount nonnegatif, account, unique source/ref), cash_locks singleton untuk serialisasi kas; saldo dihitung dari ledger, bukan kolom saldo manual. Dana awal demo melalui transaksi sumber jelas; kas historis harus direkonsiliasi dan disetujui sebelum pembukaan.
7. Tambah FK transaksi nullable pada baris domain lama, readonly legacy bila belum direkonsiliasi. Jangan memasukkan histori dua kali atau menganggap seluruh simpanan adalah saldo kas pembukaan.
8. Tambah audit_log (actor/action/reference/nonsecret summary), kuitansi (nomor unik, token acak hash unik, transaksi asal), payment_attempts (provider_ref unik, status, signature-verified event). Backup metadata disimpan terpisah dari file privat.
Setiap migrasi additive harus diuji pada schema awal kosong dan salinan legacy. Rollback tidak boleh dipakai untuk menghapus histori finansial berisi data. SQL konkret belum dibuat/dijalankan karena scope DB dan kebijakan menunggu keputusan.

## Strategi presisi, transaksi, dan tes
- Pertahankan DECIMAL(15,2) legacy dan gunakan BigDecimal dengan skala eksplisit. Jika rupiah bulat demo disetujui, skala 0 diterapkan pada perhitungan kontrak BARU; jangan bulatkan saldo lama diam-diam.
- Satu calculator server sebagai sumber simulasi/jadwal; UI mengambil hasil server, tidak membuat rumus float kedua. Total pokok/bunga harus direkonsiliasi, sisa pembulatan di cicilan terakhir hanya setelah disetujui.
- Urutan lock konsisten: kas, anggota, pinjaman, jadwal; semua posting dan reversal atomic termasuk ledger, audit dan kuitansi. Unique DB constraint melengkapi locking dan penanganan retry deadlock.
- Transaksi dibalik lewat transaksi baru, bukan delete. Cegah reversal jika menghasilkan kas/saldo negatif atau bergantung pada transaksi lain yang belum dibalik; definisikan pembatalan pencairan sesudah pembayaran sebagai proses koreksi terpisah.
- Wajib tes: contoh flat 6 juta/12/1%; angka tidak habis dibagi, akhir bulan/leap year, timezone, inactive member, pinjaman aktif ganda, kas kurang, partial/overpay/retry/concurrent, early settlement, reversal dan rekonsiliasi.
- Gunakan MySQL DB demo untuk concurrency nyata, bukan mengklaim lock MySQL lulus dari SQLite. Pisahkan akun/data dummy; uji security guest/CSRF/escaping/throttle/QR minimal/backup auth/formula injection.
- Fase 2 menunggu seluruh invariant fase 1; fase 3 menunggu laporan dan security stabil. Tidak ada menu dummy yang dianggap PASS.

## Keputusan wajib sebelum fase 1
Lihat BUSINESS_RULES_REVIEW.md. Dua pertanyaan telah diajukan di chat: persetujuan paket kebijakan demo dan izin database/data demo terpisah. Belum ada jawaban untuk keduanya saat laporan dibuat. Izin akun uji restore tidak dianggap izin bunga atau seed finansial.