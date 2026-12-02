# Dokumentasi Arsitektur Route & URL Navigation Map — Smarsto

> **Nama Produk:** Smarsto (Smart Resto)  
> **Dokumen:** Route & URL Navigation Map
> **Status:** Rancangan implementasi  
> **Framework Backend:** Laravel  
> **Jenis Aplikasi:** Web Application  
> **Role:** `MEMBER` dan `KASIR`

---

## 1. Tujuan dan Ruang Lingkup

Dokumen ini menjelaskan struktur URL, pengelompokan route, hak akses pengguna, serta aturan navigasi dan redirect pada aplikasi Smarsto.

Smarsto memiliki dua role utama:

- **Member:** mencakup siswa, guru, dan staf sekolah.
- **Kasir:** petugas yang menangani transaksi POS dan operasional kantin, termasuk pemrosesan pesanan.

Dokumen ini menjadi acuan saat menyusun route Laravel, middleware autentikasi, middleware role, serta navigasi ant halaman.

### 1.1 Prinsip Navigasi

1. Halaman Beranda dapat diakses tanpa login.
2. Pengunjung dapat melihat katalog menu dan memasukkan menu ke keranjang sementara di browser.
3. Pengguna harus login sebagai Member untuk melakukan checkout dan mengakses data pesanan miliknya.
4. Halaman operasional hanya dapat diakses oleh pengguna dengan role Kasir.
5. Pengguna yang sudah login tidak perlu kembali ke halaman Login atau Register.
6. Setiap pengguna hanya boleh mengakses data sesuai role dan kewenangannya.
7. Setelah login, sistem mengarahkan pengguna ke halaman tujuan awal jika tujuan tersebut valid dan diizinkan; jika tidak, sistem mengarahkan ke Resto Tutup
 default sesuai role.

---

## 2. Struktur URL & Hak Akses (Route Map)

### 2.1 Zona Publik

Zona publik dapat diakses tanpa autentikasi.

| URL | Nama Route | Halaman | Akses |
|---|---|---|---|
| `/` | `home` | Beranda dan katalog menu publik | Semua pengunjung |
| `/login` | `login` | Form login Member dan Kasir | Pengunjung belum login |
| `/register` | `register` | Pendaftaran akun Member | Pengunjung belum login |
| `/forgot-password` | `password.request` | Form pemulihan kata sandi | Pengunjung belum login |

**Ketentuan:**

- Beranda menampilkan informasi Smarsto dan katalog menu yang boleh dilihat publik.
- Pengunjung dapat memilih menu dan menyimpannya sementara di keranjang browser.
- Pendaftaran mandiri hanya berlaku untuk Member. Akun Kasir dibuat oleh pihak yang berwenang.
- Jika pengguna yang sudah login membuka `/login` atau `/register`, sistem mengarahkannya ke halaman default sesuai role.
- Pemulihan kata sandi dirancang melalui prosedur di dalam aplikasi tanpa OTP atau email. Mekanisme verifikasi dan otorisasi perubahan kata sandi harus ditetapkan dengan aman sebelum fitur diaktifkan; jangan mengizinkan perubahan kata sandi hanya berdasarkan nomor identitas.

### 2.2 Zona Member

Semua route Member memerlukan autentikasi dan role `MEMBER`.

| URL | Nama Route | Halaman / Fungsi | Akses |
|---|---|---|---|
| `/cart` | `cart.index` | Keranjang belanja | Member; tampilan keranjang sementara dapat dibuka publik |
| `/checkout` | `checkout.index` | Konfirmasi pesanan, slot istirahat, dan metode pembayaran | Member |
| `/orders/active` | `orders.active` | Pesanan aktif, tiket antrean, dan status pesanan | Member |
| `/orders/history` | `orders.history` | Riwayat pesanan | Member |
| `/orders/{order}` | `orders.show` | Detail pesanan | Pemilik pesanan |
| `/account` | `account.show` | Informasi akun Member | Member |

**Catatan keranjang:**

- Keranjang pengunjung yang belum login disimpan sementara pada browser.
- Ketika pengunjung menekan tombol Checkout, sistem meminta login.
- Setelah login berhasil, isi keranjang sementara dipulihkan atau digabungkan ke keranjang pengguna sebelum checkout.
- Endpoint untuk membuat pesanan tetap dilindungi autentikasi dan validasi backend.
- Route `/account` merupakan halaman informasi akun, bukan menu wajib pada navigasi utama. Route ini dapat dihilangkan apabila fitur akun tidak termasuk ruang lingkup implementasi.

### 2.3 Zona Kasir & Operasional Kantin

Semua route operasional memerlukan autentikasi dan role `KASIR`.

| URL | Nama Route | Halaman / Fungsi | Akses |
|---|---|---|---|
| `/dashboard` | `cashier.dashboard` | Ringkasan transaksi dan performa penjualan | Kasir |
| `/pos` | `pos.index` | Terminal POS untuk transaksi Walk-in dan Member | Kasir |
| `/kitchen` | `kitchen.index` | Tampilan antrean pesanan / Kitchen Display System | Kasir |
| `/manage/menu` | `manage.menu.index` | Daftar dan pengelolaan menu | Kasir |
| `/manage/menu/create` | `manage.menu.create` | Form tambah menu | Kasir |
| `/manage/menu/{menu}/edit` | `manage.menu.edit` | Form ubah menu | Kasir |
| `/manage/stock` | `manage.stock.index` | Pengelolaan jumlah dan ketersediaan stok | Kasir |
| `/pos/shifts` | `pos.shifts.index` | Daftar dan pengelolaan shift kasir | Kasir |
| `/pos/shifts/open` | `pos.shifts.open` | Membuka shift dan mencatat modal awal | Kasir |
| `/pos/shifts/{shift}` | `pos.shifts.show` | Detail shift | Kasir |
| `/pos/shifts/{shift}/close` | `pos.shifts.close` | Menutup shift dan rekonsiliasi kas | Kasir |
| `/sales` | `sales.index` | Riwayat penjualan | Kasir |
| `/reports/sales` | `reports.sales` | Laporan penjualan | Kasir |

**Ketentuan:**

- Kasir dapat membuka POS, mengelola menu dan stok, memantau pesanan, serta melihat laporan sesuai kewenangannya.
- Halaman `/kitchen` merupakan tampilan operasional untuk memproses antrean. Pada rancangan role saat ini, aksesnya menggunakan role `KASIR`, bukan role terpisah.
- Operasi tambah, ubah, hapus, pembayaran, perubahan stok, dan perubahan status pesanan harus divalidasi kembali di backend.
- Route detail harus memastikan data yang diminta memang tersedia dan dapat diakses oleh pengguna.

---

## 3. Aturan Autentikasi dan Hak Akses (Auth Guard)

### 3.1 Middleware Autentikasi

Middleware `auth` memastikan pengguna sudah login sebelum mengakses route yang dilindungi.

- Pengunjung yang belum login dan membuka route Member akan diarahkan ke `/login`.
- Pengunjung yang belum login dan membuka route Kasir akan diarahkan ke `/login`.
- URL tujuan awal dapat disimpan sebagai parameter redirect agar pengguna dapat kembali setelah login.
- Sistem tidak boleh mempercayai parameter redirect secara langsung. Tujuan redirect harus divalidasi agar hanya mengarah ke route internal yang aman.

### 3.2 Middleware Role

Middleware role memeriksa jenis akun setelah autentikasi.

| Kondisi | Perilaku Sistem |
|---|---|
| Member membuka route Member | Diizinkan |
| Kasir membuka route Kasir | Diizinkan |
| Member membuka route Kasir | Ditolak; arahkan ke halaman Member atau tampilkan 403 |
| Kasir membuka route Member | Ditolak; arahkan ke dashboard Kasir atau tampilkan 403 |
| Pengunjung belum login membuka route terlindungi | Arahkan ke Login |

### 3.3 Aturan Identifier Login

- Member menggunakan NISN untuk siswa atau NIP untuk guru/staf, sesuai data yang terdaftar.
- Kasir menggunakan identifier akun petugas yang telah dibuat oleh pihak berwenang.
- Kata sandi disimpan dalam bentuk hash, bukan teks biasa.
- Nilai role yang digunakan adalah `MEMBER` dan `KASIR`.

---

## 4. Alur Redirect & Interaksi (User Navigation Flow)

### 4.1 Pengunjung Membuka Beranda

```text
[Pengunjung membuka /]
          |
          v
[Beranda Publik]
          |
          v
[Lihat Katalog Menu]
          |
          v
[Pilih Menu]
          |
          v
[Masukkan ke Keranjang Sementara]
          |
          v
[Pengunjung dapat lanjut melihat menu]
```

Pengunjung tidak harus login hanya untuk melihat Beranda, katalog, atau menyiapkan keranjang sementara.

### 4.2 Pengunjung Checkout Tanpa Login

```text
[Pengunjung berada di Keranjang]
          |
          v
[Klik Checkout]
          |
          v
{Sudah Login?}
     |           |
   Tidak         Ya
     |           |
     v           v
[Redirect ke] [Validasi Keranjang]
[/login?redirect=/cart] |
     |                  v
     v              [Checkout]
[Login Berhasil]
     |
     v
[Pulihkan Keranjang]
     |
     v
[Kembali ke Keranjang]
     |
     v
[Klik Checkout]
```

**Aturan redirect:**

- Contoh URL login: `/login?redirect=%2Fcart`.
- Setelah login berhasil, sistem memvalidasi tujuan redirect.
- Jika tujuan valid dan dapat diakses oleh role pengguna, sistem mengarahkan pengguna ke tujuan tersebut.
- Jika tujuan tidak valid, sistem menggunakan halaman default sesuai role.
- Isi keranjang tidak boleh hilang hanya karena pengguna harus login. Keranjang lokal perlu dipulihkan atau digabungkan dengan keranjang akun.

### 4.3 Member Melakukan Pemesanan

```text
[Login Member]
      |
      v
[Beranda / Katalog]
      |
      v
[Keranjang]
      |
      v
[Checkout]
      |
      v
[Pilih Slot Istirahat]
(Istirahat 1 / Istirahat 2)
      |
      v
[Pilih Pembayaran]
(Tunai / QRIS)
      |
      v
[Konfirmasi Pesanan]
      |
      v
[Pesanan Berhasil Dibuat]
      |
      v
[/orders/active?order_id=...]
      |
      v
[Tampilkan Nomor Antrean dan Status]
```

**Ketentuan:**

- Sistem memeriksa ulang harga, ketersediaan, dan stok di server saat checkout.
- Total transaksi dihitung ulang di backend; nilai total dari browser tidak boleh menjadi sumber kebenaran.
- Nomor antrean diberikan berdasarkan aturan penomoran yang ditetapkan sistem.
- Status pembayaran dan status pemenuhan pesanan dikelola secara terpisah.
- Parameter `order_id` hanya berfungsi sebagai penunjuk data. Backend tetap harus memeriksa kepemilikan pesanan oleh Member yang sedang login.

### 4.4 Kasir Login

```text
[Kasir membuka /login]
          |
          v
[Masukkan Identifier dan Password]
          |
          v
[Validasi Akun]
          |
          v
{Role = KASIR?}
      |          |
     Tidak       Ya
      |          |
      v          v
[Tolak Akses] [Periksa Tujuan Redirect]
                     |
                     v
             [Tujuan Valid dan Diizinkan?]
                  |             |
                 Ya            Tidak
                  |             |
                  v             v
          [Buka Tujuan]    [Buka /dashboard]
```

Kasir dapat berpindah ke `/pos`, `/kitchen`, `/manage/menu`, `/manage/stock`, `/pos/shifts`, `/sales`, dan `/reports/sales` melalui navigasi operasional.

### 4.5 Member atau Kasir Membuka Route Role Lain

```text
[Pengguna sudah login]
          |
          v
[Membuka URL]
          |
          v
[Periksa Middleware Role]
          |
          v
{Role sesuai route?}
       |          |
      Ya         Tidak
       |          |
       v          v
 [Tampilkan]  [Tolak akses]
 [Halaman]         |
                   v
          [403 atau redirect
           ke halaman role]
```

---

## 5. Konvensi Penamaan Route dan Parameter

### 5.1 Nama Route

Gunakan nama route yang konsisten dan mudah dikenali. Nama route dipakai pada Blade atau controller melalui helper `route()` agar URL tidak perlu ditulis berulang kali.

Contoh:

| URL | Nama Route |
|---|---|
| `/` | `home` |
| `/login` | `login` |
| `/register` | `register` |
| `/cart` | `cart.index` |
| `/checkout` | `checkout.index` |
| `/orders/active` | `orders.active` |
| `/orders/history` | `orders.history` |
| `/dashboard` | `cashier.dashboard` |
| `/pos` | `pos.index` |
| `/kitchen` | `kitchen.index` |
| `/manage/menu` | `manage.menu.index` |
| `/manage/stock` | `manage.stock.index` |
| `/pos/shifts` | `pos.shifts.index` |

### 5.2 Parameter URL

| Parameter | Contoh | Keterangan |
|---|---|---|
| `{menu}` | `/manage/menu/12/edit` | ID menu yang akan diedit |
| `{order}` | `/orders/SM-8492` | Identitas pesanan |
| `{shift}` | `/pos/shifts/3` | ID shift kasir |
| `order_id` | `/orders/active?order_id=123` | Filter atau penunjuk pesanan aktif |
| `redirect` | `/login?redirect=%2Fcart` | Tujuan setelah login |

Parameter URL bukan pengganti pemeriksaan hak akses. Setiap data tetap harus divalidasi di backend.

---

## 6. Rekomendasi Implementasi Route Laravel

Berikut contoh rancangan route pada file `routes/web.php`. Controller dan middleware perlu dibuat sesuai struktur project.

```php
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Member\CartController;
use App\Http\Controllers\Member\OrderController;
use App\Http\Controllers\Member\CheckoutController;
use App\Http\Controllers\Cashier\DashboardController;
use App\Http\Controllers\Cashier\PosController;
use App\Http\Controllers\Cashier\KitchenController;
use App\Http\Controllers\Cashier\MenuController;
use App\Http\Controllers\Cashier\StockController;
use App\Http\Controllers\Cashier\ShiftController;
use App\Http\Controllers\Cashier\SalesController;
use App\Http\Controllers\Cashier\ReportController;

// Public routes
Route::get('/', [HomeController::class, 'index'])->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);

    Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])
        ->name('password.request');
    Route::post('/forgot-password', [AuthController::class, 'resetPassword'])
        ->name('password.update');
});

// Cart page can display a temporary guest cart.
// Checkout actions must be protected.
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');

// Member routes
Route::middleware(['auth', 'role:MEMBER'])->group(function () {
    Route::get('/checkout', [CheckoutController::class, 'index'])
        ->name('checkout.index');
    Route::post('/checkout', [CheckoutController::class, 'store'])
        ->name('checkout.store');

    Route::get('/orders/active', [OrderController::class, 'active'])
        ->name('orders.active');
    Route::get('/orders/history', [OrderController::class, 'history'])
        ->name('orders.history');
    Route::get('/orders/{order}', [OrderController::class, 'show'])
        ->name('orders.show');
});

// Cashier routes
Route::middleware(['auth', 'role:KASIR'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('cashier.dashboard');

    Route::get('/pos', [PosController::class, 'index'])->name('pos.index');
    Route::post('/pos', [PosController::class, 'store'])->name('pos.store');

    Route::get('/kitchen', [KitchenController::class, 'index'])
        ->name('kitchen.index');

    Route::get('/manage/menu', [MenuController::class, 'index'])
        ->name('manage.menu.index');
    Route::get('/manage/menu/create', [MenuController::class, 'create'])
        ->name('manage.menu.create');
    Route::post('/manage/menu', [MenuController::class, 'store'])
        ->name('manage.menu.store');
    Route::get('/manage/menu/{menu}/edit', [MenuController::class, 'edit'])
        ->name('manage.menu.edit');
    Route::put('/manage/menu/{menu}', [MenuController::class, 'update'])
        ->name('manage.menu.update');
    Route::delete('/manage/menu/{menu}', [MenuController::class, 'destroy'])
        ->name('manage.menu.destroy');

    Route::get('/manage/stock', [StockController::class, 'index'])
        ->name('manage.stock.index');
    Route::patch('/manage/stock/{menu}', [StockController::class, 'update'])
        ->name('manage.stock.update');

    Route::get('/pos/shifts', [ShiftController::class, 'index'])
        ->name('pos.shifts.index');
    Route::post('/pos/shifts/open', [ShiftController::class, 'open'])
        ->name('pos.shifts.open');
    Route::get('/pos/shifts/{shift}', [ShiftController::class, 'show'])
        ->name('pos.shifts.show');
    Route::post('/pos/shifts/{shift}/close', [ShiftController::class, 'close'])
        ->name('pos.shifts.close');

    Route::get('/sales', [SalesController::class, 'index'])
        ->name('sales.index');
    Route::get('/reports/sales', [ReportController::class, 'sales'])
        ->name('reports.sales');
});
```

**Catatan implementasi:**

- Contoh di atas merupakan rancangan awal, bukan kode siap jalan sebelum Controller dan middleware tersedia.
- Pastikan route dinamis tidak menutupi route statis. Letakkan route seperti `/manage/menu/create` sebelum route dengan parameter.
- Gunakan metode HTTP sesuai tindakan: `GET` untuk membaca, `POST` untuk membuat, `PUT/PATCH` untuk memperbarui, dan `DELETE` untuk menghapus.
- Gunakan proteksi CSRF untuk form yang mengubah data.
- Tambahkan validasi kepemilikan pesanan pada `OrderController`.
- Jika menggunakan Laravel session authentication, gunakan middleware `auth` dan `guest`; tidak perlu membuat token autentikasi sendiri hanya untuk aplikasi web berbasis session.

---

## 7. Ringkasan Hak Akses Route

| Kelompok Route | Belum Login | Member | Kasir |
|---|---:|---:|---:|
| Beranda `/` | Ya | Ya | Ya |
| Login dan Register | Ya | Redirect sesuai role | Redirect sesuai role |
| Keranjang sementara `/cart` | Ya | Ya | Tidak diperlukan |
| Checkout `/checkout` | Tidak | Ya | Tidak |
| Pesanan Member `/orders/*` | Tidak | Ya, hanya data sendiri | Tidak |
| Dashboard `/dashboard` | Tidak | Tidak | Ya |
| POS `/pos` | Tidak | Tidak | Ya |
| Kitchen `/kitchen` | Tidak | Tidak | Ya |
| Kelola Menu `/manage/menu/*` | Tidak | Tidak | Ya |
| Kelola Stok `/manage/stock` | Tidak | Tidak | Ya |
| Shift `/pos/shifts/*` | Tidak | Tidak | Ya |
| Penjualan dan Laporan | Tidak | Tidak | Ya |

---

## 8. Hal yang Perlu Dikonfirmasi Sebelum Implementasi

1. **Hak akses Kitchen:** rancangan saat ini memasukkan halaman Kitchen ke role `KASIR`. Jika nantinya petugas dapur memiliki akun dan hak akses berbeda, perlu ditambahkan role baru atau permission khusus.
2. **Pemulihan kata sandi:** prosedur tanpa OTP/email perlu memiliki verifikasi identitas yang aman dan persetujuan pihak sekolah. Jangan menggunakan NISN/NIP saja sebagai bukti yang cukup untuk mengganti kata sandi.
3. **Keranjang pengunjung:** tentukan apakah keranjang lokal disimpan menggunakan `localStorage` atau session browser, serta aturan penggabungan dengan keranjang setelah login.
4. **QRIS:** tentukan apakah konfirmasi pembayaran dilakukan melalui integrasi penyedia pembayaran atau verifikasi manual oleh Kasir.
5. **Nomor antrean:** tentukan format, periode reset, dan aturan agar nomor antrean tidak ganda.
6. **Akun Kasir:** tentukan pihak yang berwenang membuat, mengubah, dan menonaktifkan akun Kasir.
7. **Halaman akun:** route `/account` bersifat opsional dan dapat dihilangkan jika tidak dibutuhkan dalam ruang lingkup awal.

---