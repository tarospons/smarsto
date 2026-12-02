# Dokumentasi Aturan Struktur Folder, File, dan Penamaan — Smarsto

> **Nama Produk:** Smarsto (Smart Resto)  
> **Dokumen:** Folder Structure & Naming Convention  
> **Versi:** 1.0  
> **Status:** Pedoman implementasi  
> **Framework Backend:** Laravel  
> **Frontend:** Blade, HTML5, CSS, Bootstrap, JavaScript Vanilla  
> **Database:** MySQL  
> **Lingkungan Lokal:** Laragon  
> **Code Editor:** Visual Studio Code

---

## 1. Tujuan Dokumentasi

Dokumen ini menjadi pedoman dalam menyusun folder, file, dan penamaan kode pada project Smarsto. Tujuannya agar:

1. Struktur project mudah dipahami dan ditelusuri.
2. Kode backend, tampilan, stylesheet, JavaScript, dan gambar memiliki lokasi yang jelas.
3. Penamaan file dan komponen konsisten.
4. Fitur Member dan Kasir tidak tercampur tanpa alasan.
5. Pengembangan dan perbaikan aplikasi lebih mudah dilakukan.

Pedoman ini mengikuti teknologi yang telah ditetapkan untuk Smarsto. Tampilan menggunakan Laravel Blade, Bootstrap, CSS, dan JavaScript Vanilla. Tidak diperlukan framework frontend tambahan untuk struktur yang direncanakan saat ini.

---

## 2. Prinsip Struktur Project

Struktur project menggunakan pendekatan **feature-based pada bagian aplikasi**, dengan pemisahan tanggung jawab Laravel.

Prinsip utama:

- **Backend:** Controller menangani request dan menghubungkan proses aplikasi dengan Model.
- **Model:** mewakili data dan relasi database.
- **View:** menyimpan halaman Blade dan komponen antarmuka.
- **Public assets:** menyimpan file CSS, JavaScript, dan gambar yang dapat diakses browser.
- **Routes:** mendefinisikan URL dan mengarahkan request ke Controller.
- **Database:** menyimpan Migration, Seeder, dan Factory.
- **Shared components:** komponen yang digunakan bersama oleh Member dan Kasir ditempatkan pada folder bersama.

Hindari menempatkan seluruh kode dalam satu file besar. Satu file sebaiknya memiliki satu tanggung jawab utama.

---

## 3. Struktur Folder Utama Project

Berikut struktur folder yang direkomendasikan:

```text
smarsto/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Auth/
│   │   │   ├── Member/
│   │   │   ├── Cashier/
│   │   │   └── Controller.php
│   │   ├── Middleware/
│   │   └── Requests/
│   ├── Models/
│   └── Services/
│
├── bootstrap/
├── config/
├── database/
│   ├── migrations/
│   ├── seeders/
│   └── factories/
│
├── public/
│   ├── assets/
│   │   ├── css/
│   │   ├── js/
│   │   ├── img/
│   │   │   ├── logo/
│   │   │   ├── menu/
│   │   │   ├── icons/
│   │   │   └── illustrations/
│   │   └── fonts/
│   └── favicon.ico
│
├── resources/
│   └── views/
│       ├── layouts/
│       ├── components/
│       ├── partials/
│       ├── pages/
│       │   ├── public/
│       │   ├── auth/
│       │   ├── member/
│       │   └── cashier/
│       └── errors/
│
├── routes/
│   ├── web.php
│   └── console.php
│
├── storage/
├── tests/
├── .env
├── artisan
└── composer.json
```

**Catatan:** Struktur di atas adalah struktur target yang disarankan. Beberapa folder seperti `Services`, `Requests`, atau subfolder aset dapat dibuat ketika memang mulai digunakan. Jangan membuat banyak folder kosong tanpa kebutuhan.

---

## 4. Aturan Struktur Backend

Backend utama berada di dalam folder `app/`.

### 4.1 Controllers

Lokasi:

```text
app/Http/Controllers/
```

Controller dikelompokkan berdasarkan area fitur:

```text
Controllers/
├── Auth/
│   └── AuthController.php
├── Member/
│   ├── HomeController.php
│   ├── CartController.php
│   ├── CheckoutController.php
│   └── OrderController.php
└── Cashier/
    ├── DashboardController.php
    ├── PosController.php
    ├── KitchenController.php
    ├── MenuController.php
    ├── StockController.php
    ├── ShiftController.php
    ├── SalesController.php
    └── ReportController.php
```

**Aturan Controller:**

- Nama file menggunakan `PascalCase` dan diakhiri `Controller`.
- Satu Controller menangani satu kelompok tanggung jawab yang saling berkaitan.
- Controller tidak digunakan untuk menampung seluruh logika aplikasi.
- Validasi sederhana dapat menggunakan `$request->validate()`.
- Validasi yang digunakan berulang atau kompleks dapat dipindahkan ke Form Request.
- Proses bisnis yang kompleks dan digunakan di beberapa tempat dapat dipisahkan ke Service.

Contoh nama yang benar:

```text
AuthController.php
CheckoutController.php
OrderController.php
StockController.php
```

Hindari nama yang terlalu umum seperti:

```text
DataController.php
MainController.php
AllController.php
```

### 4.2 Models

Lokasi:

```text
app/Models/
```

Model mewakili tabel database dan relasinya.

```text
Models/
├── User.php
├── Member.php
├── Category.php
├── Menu.php
├── Order.php
├── OrderItem.php
├── Payment.php
└── CashierShift.php
```

**Aturan Model:**

- Nama class menggunakan `PascalCase` dan bentuk tunggal.
- Nama file sama dengan nama class.
- Model menangani relasi, pengaturan atribut, dan interaksi data melalui Eloquent.
- Hindari menaruh kode tampilan HTML di dalam Model.
- Gunakan nama tabel sesuai rancangan database apabila tidak mengikuti konvensi plural Laravel.

Contoh:

```php
class Order extends Model
{
    protected $table = 'orders';
}
```

### 4.3 Middleware

Lokasi:

```text
app/Http/Middleware/
```

Middleware digunakan untuk memeriksa akses sebelum request diteruskan ke Controller.

Contoh file:

```text
Middleware/
└── EnsureUserHasRole.php
```

Tanggung jawab middleware role:

- Memastikan pengguna sudah terautentikasi.
- Memeriksa role `MEMBER` atau `KASIR`.
- Menolak atau mengarahkan pengguna yang tidak memiliki hak akses.
- Tidak menggantikan validasi kepemilikan data di Controller atau policy.

### 4.4 Form Requests

Lokasi:

```text
app/Http/Requests/
```

Gunakan Form Request untuk validasi input yang cukup kompleks atau digunakan berulang.

Contoh:

```text
Requests/
├── Auth/
│   └── LoginRequest.php
├── Member/
│   └── CheckoutRequest.php
└── Cashier/
    ├── StoreMenuRequest.php
    └── UpdateStockRequest.php
```

Nama file mengikuti pola tindakan dan objek, misalnya `StoreMenuRequest.php` atau `UpdateStockRequest.php`.

### 4.5 Services

Lokasi:

```text
app/Services/
```

Service bersifat opsional. Gunakan jika suatu proses bisnis cukup kompleks atau dipakai oleh beberapa Controller.

Contoh:

```text
Services/
├── OrderService.php
├── PaymentService.php
└── StockService.php
```

Contoh tanggung jawab:

- `OrderService`: proses pembuatan pesanan dan detail item.
- `PaymentService`: proses pencatatan pembayaran dan perhitungan kembalian.
- `StockService`: pemeriksaan dan perubahan stok.

Jangan membuat Service hanya untuk memindahkan satu baris kode sederhana.

---

## 5. Aturan Struktur View (Blade)

Lokasi:

```text
resources/views/
```

Semua file tampilan Laravel menggunakan ekstensi `.blade.php`.

### 5.1 Struktur Folder View

```text
views/
├── layouts/
│   ├── app.blade.php
│   ├── public.blade.php
│   ├── member.blade.php
│   └── cashier.blade.php
│
├── components/
│   ├── buttons/
│   ├── forms/
│   ├── cards/
│   ├── modals/
│   └── badges/
│
├── partials/
│   ├── navbar.blade.php
│   ├── footer.blade.php
│   ├── sidebar-member.blade.php
│   ├── sidebar-cashier.blade.php
│   └── flash-message.blade.php
│
├── pages/
│   ├── public/
│   │   └── home.blade.php
│   │
│   ├── auth/
│   │   ├── login.blade.php
│   │   ├── register.blade.php
│   │   └── forgot-password.blade.php
│   │
│   ├── member/
│   │   ├── dashboard.blade.php
│   │   ├── catalog/
│   │   │   ├── index.blade.php
│   │   │   └── show.blade.php
│   │   ├── cart/
│   │   │   └── index.blade.php
│   │   └── orders/
│   │       ├── active.blade.php
│   │       ├── history.blade.php
│   │       └── show.blade.php
│   │
│   └── cashier/
│       ├── dashboard.blade.php
│       ├── pos/
│       │   └── index.blade.php
│       ├── kitchen/
│       │   └── index.blade.php
│       ├── menus/
│       │   ├── index.blade.php
│       │   ├── create.blade.php
│       │   └── edit.blade.php
│       ├── stock/
│       │   └── index.blade.php
│       ├── shifts/
│       │   ├── index.blade.php
│       │   └── show.blade.php
│       ├── sales/
│       │   └── index.blade.php
│       └── reports/
│           └── sales.blade.php
│
└── errors/
    ├── 403.blade.php
    ├── 404.blade.php
    └── 500.blade.php
```

### 5.2 Aturan Layout

Layout merupakan kerangka utama halaman yang dapat digunakan ulang.

| File | Fungsi |
|---|---|
| `public.blade.php` | Layout halaman publik |
| `app.blade.php` | Layout dasar bersama jika diperlukan |
| `member.blade.php` | Layout halaman Member |
| `cashier.blade.php` | Layout halaman Kasir |

Layout dapat berisi struktur HTML utama, pemanggilan CSS/JavaScript, area konten, dan komponen navigasi.

Contoh penggunaan:

```blade
@extends('layouts.member')

@section('title', 'Katalog Menu')

@section('content')
    <h1>Katalog Menu</h1>
@endsection
```

### 5.3 Aturan Components dan Partials

- `components/` digunakan untuk komponen antarmuka yang dapat digunakan ulang dan memiliki fungsi yang jelas.
- `partials/` digunakan untuk potongan layout seperti navbar, footer, sidebar, dan pesan notifikasi.
- Komponen tidak boleh dibuat berulang dengan isi yang sama pada banyak halaman.
- Komponen khusus Member atau Kasir dapat dikelompokkan dalam subfolder jika jumlahnya berkembang.

Contoh pemanggilan partial:

```blade
@include('partials.flash-message')
```

Contoh pemanggilan Blade component:

```blade
<x-buttons.primary>Pesan Sekarang</x-buttons.primary>
```

---

## 6. Aturan Struktur Asset: CSS, JavaScript, dan Image

File yang perlu diakses langsung oleh browser diletakkan di dalam folder `public/assets/`.

### 6.1 Struktur Asset

```text
public/
└── assets/
    ├── css/
    │   ├── app.css
    │   ├── public.css
    │   ├── auth.css
    │   ├── member.css
    │   └── cashier.css
    │
    ├── js/
    │   ├── app.js
    │   ├── auth.js
    │   ├── member/
    │   │   ├── catalog.js
    │   │   ├── cart.js
    │   │   └── orders.js
    │   └── cashier/
    │       ├── pos.js
    │       ├── kitchen.js
    │       ├── menu.js
    │       ├── stock.js
    │       └── shifts.js
    │
    ├── img/
    │   ├── logo/
    │   ├── menu/
    │   ├── icons/
    │   └── illustrations/
    │
    └── fonts/
```

### 6.2 Aturan CSS

- Nama file menggunakan `kebab-case`.
- `app.css` berisi aturan global yang memang digunakan lintas halaman.
- CSS khusus halaman diletakkan pada file sesuai area fitur.
- Hindari menumpuk semua aturan halaman ke dalam satu file CSS.
- Gunakan Bootstrap untuk komponen dan layout umum; CSS tambahan hanya untuk kebutuhan desain khusus.
- Hindari menulis style inline berulang pada banyak elemen.

Contoh nama:

```text
app.css
public.css
auth.css
member.css
cashier.css
```

### 6.3 Aturan JavaScript

- Gunakan JavaScript Vanilla sesuai teknologi project.
- Nama file menggunakan `kebab-case`.
- Script khusus fitur ditempatkan dalam folder sesuai area fitur.
- Hindari membuat satu file JavaScript besar yang menangani seluruh halaman.
- Pastikan script hanya dijalankan pada halaman yang membutuhkan elemen terkait.
- Validasi dan perhitungan penting seperti harga, stok, dan pembayaran tetap harus dilakukan ulang di backend.

Contoh nama:

```text
cart.js
catalog.js
orders.js
pos.js
kitchen.js
stock.js
```

### 6.4 Aturan Folder dan Nama Gambar

Folder gambar:

| Folder | Isi |
|---|---|
| `img/logo/` | Logo Smarsto dan variasi logo |
| `img/menu/` | Foto makanan dan minuman |
| `img/icons/` | Ikon gambar khusus jika tidak menggunakan icon library |
| `img/illustrations/` | Ilustrasi halaman kosong, error, atau informasi |

Aturan penamaan gambar:

- Gunakan huruf kecil.
- Pisahkan kata menggunakan tanda hubung (`kebab-case`).
- Hindari spasi dan karakter khusus.
- Gunakan nama yang menjelaskan isi gambar.
- Gunakan ekstensi sesuai format file sebenarnya, seperti `.png`, `.jpg`, `.webp`, atau `.svg`.
- Untuk foto menu, gunakan nama yang konsisten dan mudah dikaitkan dengan data menu.

Contoh:

```text
logo/
├── smarsto-logo.svg
└── smarsto-icon.png

menu/
├── nasi-ayam-katsu.webp
├── mie-goreng-spesial.webp
└── es-teh-lemon.webp

icons/
├── empty-cart.svg
└── empty-orders.svg

illustrations/
├── empty-state.svg
└── page-not-found.svg
```

Hindari nama seperti:

```text
IMG_001.jpg
gambar baru final 2.png
Untitled.png
```

**Catatan penyimpanan foto menu:** file gambar yang diunggah melalui aplikasi sebaiknya disimpan pada storage Laravel, bukan langsung dicampur dengan asset statis bawaan. Gunakan mekanisme Laravel Storage dan symbolic link `public/storage` jika file perlu ditampilkan browser. Folder `public/assets/img/menu/` digunakan untuk gambar menu bawaan atau gambar statis project.

---

## 7. Aturan Penamaan (Naming Convention)

Gunakan konvensi berikut secara konsisten.

| Bagian | Konvensi | Contoh |
|---|---|---|
| Folder | `kebab-case` atau nama folder standar Laravel | `cashier`, `order-items` |
| Controller | `PascalCase` + `Controller` | `OrderController.php` |
| Model | `PascalCase`, tunggal | `OrderItem.php` |
| Middleware | `PascalCase` | `EnsureUserHasRole.php` |
| Form Request | `PascalCase` + `Request` | `CheckoutRequest.php` |
| Service | `PascalCase` + `Service` | `OrderService.php` |
| Blade view | `kebab-case.blade.php` atau nama view sederhana yang konsisten | `forgot-password.blade.php` |
| CSS | `kebab-case.css` | `cashier-dashboard.css` |
| JavaScript | `kebab-case.js` | `order-history.js` |
| Gambar | `kebab-case` | `nasi-ayam-katsu.webp` |
| Route name | dot notation | `orders.history` |
| Database table | `snake_case`, plural | `order_items` |
| Database column | `snake_case` | `created_at` |
| Variabel PHP | `camelCase` | `$orderItems` |
| Method PHP | `camelCase` | `calculateTotal()` |
| Class PHP | `PascalCase` | `OrderService` |
| Konstanta | `UPPER_SNAKE_CASE` | `MAX_ORDER_QUANTITY` |

### 7.1 Aturan Penamaan View

Nama view mengikuti kelompok halaman dan fungsi.

Contoh pemanggilan:

```php
return view('pages.member.orders.history');
```

File yang dituju:

```text
resources/views/pages/member/orders/history.blade.php
```

Contoh lain:

```php
return view('pages.cashier.pos.index');
```

File yang dituju:

```text
resources/views/pages/cashier/pos/index.blade.php
```

### 7.2 Aturan Penamaan Route

Gunakan nama route yang menjelaskan area dan tindakan.

```php
Route::get('/orders/history', ...)
    ->name('orders.history');

Route::get('/manage/menu', ...)
    ->name('manage.menu.index');
```

Hindari nama route yang terlalu umum seperti `data`, `page`, atau `route1`.

---

## 8. Aturan Pemisahan Tanggung Jawab File

| Jenis File | Tanggung Jawab | Tidak Seharusnya Berisi |
|---|---|---|
| Route | URL, HTTP method, middleware, tujuan Controller | Logika bisnis panjang |
| Controller | Mengelola request dan response | Query dan proses kompleks yang berulang |
| Model | Data, relasi, dan interaksi Eloquent | HTML dan kode tampilan |
| Service | Proses bisnis kompleks yang dapat digunakan ulang | Markup halaman |
| Form Request | Validasi input | Tampilan halaman |
| Blade View | Struktur tampilan dan penyajian data | Query database langsung |
| CSS | Aturan visual | Logika transaksi |
| JavaScript | Interaksi antarmuka browser | Menjadi satu-satunya validasi keamanan |
| Image | Aset visual | Data transaksi atau informasi yang seharusnya berasal dari database |

---

## 9. Contoh Struktur Project Setelah Fitur Utama Dikembangkan

Berikut gambaran ringkas hubungan file untuk fitur checkout Member:

```text
routes/
└── web.php

app/
├── Http/
│   ├── Controllers/
│   │   └── Member/
│   │       └── CheckoutController.php
│   └── Requests/
│       └── Member/
│           └── CheckoutRequest.php
├── Models/
│   ├── Order.php
│   ├── OrderItem.php
│   └── Payment.php
└── Services/
    └── OrderService.php

resources/
└── views/
    └── pages/
        └── member/
            └── checkout/
                └── index.blade.php

public/
└── assets/
    ├── css/
    │   └── member.css
    └── js/
        └── member/
            └── checkout.js
```

Alur kerjanya:

1. Pengguna membuka URL checkout.
2. Route memeriksa middleware autentikasi dan role.
3. Route meneruskan request ke `CheckoutController`.
4. Controller memvalidasi input menggunakan `CheckoutRequest`.
5. Controller memanggil `OrderService` untuk proses bisnis checkout.
6. Model menyimpan data pesanan, item, dan pembayaran ke database.
7. Controller mengembalikan halaman atau redirect.
8. Blade menampilkan halaman checkout.
9. JavaScript menangani interaksi antarmuka, sedangkan backend tetap menjadi sumber validasi utama.

---

## 10. Aturan Umum Pengembangan dan Pemeliharaan

1. Ikuti struktur folder yang telah ditetapkan sebelum membuat file baru.
2. Gunakan nama file yang menjelaskan fungsi dan area fiturnya.
3. Jangan mencampur file backend, Blade, CSS, JavaScript, dan gambar dalam satu folder.
4. Gunakan komponen Blade untuk elemen antarmuka yang berulang.
5. Gunakan layout berbeda untuk halaman publik, Member, dan Kasir jika struktur navigasinya berbeda.
6. Hindari duplikasi kode dan duplikasi aturan CSS.
7. Jangan menyimpan password, credential, atau konfigurasi rahasia di dalam file publik.
8. File `.env` tidak boleh dimasukkan ke repository publik.
9. Jangan menyimpan foto unggahan pengguna sebagai asset statis project.
10. Buat folder baru ketika memang diperlukan oleh fitur, bukan hanya untuk memenuhi struktur contoh.
11. Hapus file atau kode yang tidak digunakan setelah memastikan tidak ada bagian aplikasi yang bergantung padanya.
12. Pertahankan konsistensi nama route, Controller, Model, dan view agar mudah ditelusuri.

---

## 11. Checklist Sebelum Menambahkan File Baru

- [ ] Apakah lokasi file sudah sesuai tanggung jawabnya?
- [ ] Apakah nama file mengikuti konvensi?
- [ ] Apakah file tersebut memang diperlukan?
- [ ] Apakah fungsi serupa sudah tersedia?
- [ ] Apakah file hanya menangani satu tanggung jawab utama?
- [ ] Apakah akses halaman dan data sudah dilindungi?
- [ ] Apakah asset dapat dipanggil dengan path yang benar?
- [ ] Apakah perubahan sudah diuji?

---