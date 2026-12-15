# Review sandbox pembayaran — belum diaktifkan

Riset sumber resmi 16 Oktober 2026, tanpa mengirim data anggota atau membuat pembayaran:

| Kandidat | Bukti resmi | Implikasi implementasi |
| --- | --- | --- |
| Midtrans | [Testing Payment on Sandbox](https://docs.midtrans.com/docs/testing-payment-on-sandbox), [QRIS](https://docs.midtrans.com/reference/qris), [HTTP notifications](https://docs.midtrans.com/docs/https-notification-webhooks) | Menyediakan alur sandbox/simulator QRIS dan notifikasi. Integrasi harus memverifikasi signature/status server serta nominal/order. Gunakan simulator resmi; tidak melakukan pembayaran bank nyata untuk menguji QR sandbox |
| Xendit | [Test mode dashboard](https://docs.xendit.co/docs/your-dashboard), [QR API](https://developers.xendit.co/api-reference/qr-codes/), [Simulate payment test mode](https://docs.xendit.co/apidocs/simulate-payment-test-mode) | Mode test dan API simulasi tersedia. Ketersediaan channel/versi QR yang sesuai akun harus diperiksa saat akun sandbox dipilih; tidak menganggap semua akun/channel identik |

Belum ada pilihan akun/provider atau kredensial yang diberikan. Karena opsional dan tahap akhir, status fitur adalah BLOCKED / CONFIG REQUIRED. Tidak memasukkan secret ke frontend, tidak menebak respons provider, dan tidak mengklaim QRIS live.

Kode saat ini:
- PaymentProvider memisahkan kontrak create/verify.
- SimulationProvider mengembalikan status pending dengan label SIMULASI, tanpa network, tanpa ledger atau pelunasan.
- Halaman sandbox hanya untuk admin; simulasi hanya environment local.
- Endpoint webhook menolak posting dan tidak menerima status sukses palsu. Ini bukan webhook provider yang sudah terintegrasi.

Pekerjaan yang masih diperlukan jika fitur opsional dilanjutkan: adapter sandbox terpilih, secret server di env, payment_attempts dan event id unik, status pending/success/failed/expired, verifikasi signature dan status provider, pencocokan nominal/order/loan, idempotency event dan posting, serta tes signed webhook/duplicate/expired/overpay. Pencatatan ke Finance::pay hanya sesudah konfirmasi sandbox yang sah dan lingkungan demo terkontrol. Tidak memproses uang sungguhan.