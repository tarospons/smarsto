# Product Requirement Document (PRD) --- Smarsto Canteen

------------------------------------------------------------------------

## 1. Ikhtisar Produk (Product Overview)

**Nama Produk:** Smarsto\
**Kategori:** Web Application --- Smart School Canteen & Point of Sale
(POS) Ecosystem\
**Target Pengguna:**

1.  **Member Sekolah:** Siswa, Guru, dan Staf/Tenaga Kependidikan.
2.  **Petugas Kantin:** Kasir, Pengelola Stok, dan Tim Dapur
    (*Kitchen/Food Preparation*).

### 1.1 Latar Belakang & Masalah

-   **Antrean Menumpuk:** Waktu istirahat sekolah sangat terbatas
    (30--45 menit). Antrean pembayaran dan pemesanan manual di kantin
    sering memakan sebagian besar waktu istirahat.
-   **Pencatatan Manual:** Pembukuan kasir tradisional rentan selisih
    kas fisik (*cash discrepancy*) dan kehabisan stok mendadak saat
    antrean ramai.
-   **Keterbatasan Perangkat:** Tidak semua kantin sekolah memiliki
    *scanner* barcode otomatis mahal di meja pengambilan makanan.

### 1.2 Solusi Smarsto

-   **Pre-order Istirahat Terjadwal:** Member dapat memesan makanan
    terlebih dahulu dan memilih slot waktu pengambilan (Istirahat 1 atau
    Istirahat 2).
-   **Tiket Antrean & Panggilan Konter:** Sistem tiket antrean digital
    (cth: `A-024`) menggantikan pemindai kode klaim, langsung dipanggil
    melalui audio konter dapur sentral.
-   **POS Kasir Cepat & Interaktif:** Mendukung transaksi langsung
    (*Walk-in*) maupun pencarian Member berbasis NISN/NIP, lengkap
    dengan hitung kembalian cepat dan modal pencarian siswa/guru.
-   **Metode Pembayaran Efisien:** Disederhanakan menjadi 2 metode
    terpercaya: **Bayar Tunai di Kasir** dan **QRIS Dinamis**.

------------------------------------------------------------------------

## 2. Sasaran Produk (Product Goals & KPIs)

1.  **Efisiensi Waktu Transaksi:** Mengurangi waktu tunggu antrean kasir
    hingga di bawah 45 detik per transaksi.
2.  **Kesesuaian Stok Real-Time:** 100% sinkronisasi ketersediaan menu
    antara web pelanggan dan POS kasir guna menghindari pemesanan menu
    yang habis (*out-of-stock*).
3.  **Rekonsiliasi Kas Shift Akurat:** Laporan pergantian shift kasir
    dapat mencatat kas awal, transaksi tunai, dan transaksi QRIS tanpa
    selisih manual.

------------------------------------------------------------------------

## 3. Persona Pengguna & Peran (User Roles)

  ------------------------------------------------------------------------
  Peran (Role)  Kredensial    Kebutuhan Utama
                Login         
  ------------- ------------- --------------------------------------------
  **Member      NISN (Siswa)  Pre-order menu istirahat, lacak kupon
  (Siswa / Guru / NIP         antrean, riwayat transaksi, bayar
  / Staf)**     (Guru) +      QRIS/Tunai.
                Sandi         

  **Kasir**     ID Petugas /  Input pesanan walk-in, cari member cepat,
                Username +    kelola antrean dapur, kontrol stok
                Sandi         real-time, kelola shift kasir.
  ------------------------------------------------------------------------

------------------------------------------------------------------------

## 4. Alur Pengguna (User Flows)

### 4.1 Alur Pemesanan Online Member (Pre-Order)

    [Masuk via NISN/NIP] ──► [Pilih Menu di Beranda] ──► [Keranjang Belanja] 
                               │                               │
                               ▼                               ▼
                   [Catatan Khusus Hidangan]      [Pilih Waktu: Istirahat 1/2]
                                                               │
                                                               ▼
                                                   [Metode: QRIS / Tunai]
                                                               │
                                                               ▼
                                                    [Kupon Antrean Dapur]
                                                (Tunggu Panggilan Konter)

### 4.2 Alur Transaksi Kasir POS (Walk-in & Member)

    [Pilih Item Menu di POS] ──► [Pilih Tipe: Walk-in / Member]
                                         │
                     ┌───────────────────┴───────────────────┐
                     ▼                                       ▼
               [Walk-in]                    [Member: Tekan Tombol "Cari"]
                     │                                       │
                     │                        [Modal Popup Siswa/Guru via NISN/NIP]
                     │                                       │
                     └───────────────────┬───────────────────┘
                                         │
                                         ▼
                            [Pilih Metode: Tunai / QRIS]
                                         │
                              ┌──────────┴──────────┐
                              ▼                     ▼
                      [Kalkulator Tunai      [QRIS Dinamis]
                      & Kembalian Otomatis]         │
                              │                     │
                              └──────────┬──────────┘
                                         ▼
                            [Cetak Struk & Selesaikan]
                                         │
                                         ▼
                        [Pesanan Masuk ke Antrean Dapur]

------------------------------------------------------------------------

## 5. Rincian Fitur & Kebutuhan Fungsional (Feature Specifications)

### 5.1 Modul Member (Siswa, Guru, Staf)

1.  **Autentikasi Terpadu:**
    -   Login menggunakan nomor identitas resmi (**NISN** untuk siswa,
        **NIP** untuk guru/staf) dan kata sandi.
    -   Pemulihan kata sandi (*Lupa Sandi*) langsung dari dalam aplikasi
        tanpa bergantung pada SMS OTP atau email.
2.  **Beranda & Katalog Menu:**
    -   Filter kategori instan: *Semua*, *Makanan Berat*, *Snack /
        Camilan*, *Minuman Dingin*.
    -   Informasi status stok real-time (badge stok sisa / stok habis).
    -   Edukasi alur: *Pilih Menu*, *Pilih Waktu Istirahat*, *Ambil saat
        Nomor Antrean Dipanggil di Konter Utama*.
3.  **Keranjang Belanja & Checkout:**
    -   Kontrol kuantitas porsi (+/-) dan catatan khusus (misal: "Sambal
        dipisah", "Sedikit es").
    -   Pemilihan slot waktu pengambilan wajib: *Istirahat Pertama
        (10:00--10:30)* atau *Istirahat Kedua (12:30--13:15)*.
    -   Ringkasan tagihan bersih: hanya menampilkan rincian total
        pembayaran tanpa biaya layanan tambahan.
    -   Pilihan metode: **Bayar Tunai di Kasir** atau **QRIS / E-Wallet
        Instan** (modal pop-up QRIS dinamis).
4.  **Pelacak Pesanan (Pesanan Saya):**
    -   Kartu kupon antrean digital besar dengan nomor antrean (cth:
        `A-024`).
    -   *Status Tracker* tahap pengerjaan makanan (*Menunggu
        Pembayaran*, *Sedang Disiapkan*, *Siap Diambil*, *Selesai*).
    -   Lokasi pengambilan tunggal: **Konter Utama Smarsto**.
5.  **Riwayat Pesanan:**
    -   Daftar transaksi terdahulu lengkap dengan tanggal, status
        pembayaran (*Lunas via QRIS / Tunai di Kasir*), rincian menu,
        dan cetak ulang e-struk.

------------------------------------------------------------------------

### 5.2 Modul Kasir & Operasional Kantin (POS & Kitchen)

1.  **POS & Transaksi Kasir:**
    -   Mode Cepat: input pesanan instan, pencarian nama menu atau
        barcode scanner.
    -   Pemilih tipe pelanggan: **Walk-in** atau **Member**.
    -   Integrasi tombol **Cari Member**: membuka modal interaktif
        pencarian siswa/guru berdasarkan nama, NISN/NIP, dan filter
        jenjang kelas (*Kelas X, XI, XII, Guru*).
    -   Kalkulator nominal cepat (Rp 50.000, Rp 100.000, Uang Pas)
        dengan perhitungan kembalian otomatis.
2.  **Kelola Pesanan & Antrean Dapur (Kitchen Display System):**
    -   Tampilan kartu antrean berdasarkan urutan masuk dan slot waktu
        istirahat.
    -   Pembaruan tahapan satu klik: *Mulai Masak*, *Siap Diambil*,
        *Selesai*.
    -   Fitur panggil nomor antrean audio konter dapur.
3.  **Manajemen Stok Real-Time:**
    -   Kontrol cepat ketersediaan menu (*Toggle switch* Tersedia /
        Habis).
    -   Tombol cepat penambahan/pengurangan kuota porsi harian.
4.  **Data Menu Kantin:**
    -   Kelola harga hidangan, deskripsi, kategori, dan foto menu.
5.  **Riwayat Penjualan & Shift Kasir:**
    -   Rekapitulasi omzet harian berdasarkan metode pembayaran (Tunai
        vs QRIS).
    -   Manajemen buka/tutup shift kasir dan pencatatan modal awal kas.

------------------------------------------------------------------------

## 6. Arsitektur Data & Skema Database

    [ users ] (Login identifier: NISN / NIP / ID Kasir)
        │ 1
        │ 
        ├─── 1 : 1 ───────── [ members ] (Siswa / Guru / Staf)
        │                         │ 1
        │                         │
        ├─── 1 : N (sebagai kasir) │
        │    │                    │ 0..N (sebagai pemesan)
        │    ▼                    ▼
        │ [ orders ] ◄────────────┘
        │    │ 1
        │    ├─── 1 : N ─── [ order_items ] ─── N : 1 ─── [ menus ] ─── N : 1 ─── [ categories ]
        │    │
        │    └─── 1 : 1 ─── [ payments ] (Tunai / QRIS)
        │
        └─── 1 : N ──────── [ cashier_shifts ]

### Tabel Inti:

1.  `users`: Autentikasi (`identifier` \[NISN/NIP\], `password_hash`,
    `role` \[KASIR/MEMBER\]).
2.  `members`: Profil (`user_id`, `member_type`, `identity_number`,
    `full_name`, `department_or_class`). Field `phone_number` dan
    `points_balance` tidak digunakan.
3.  `categories`: Kategori hidangan (`name`, `display_order`).
4.  `menus`: Katalog menu (`name`, `price`, `current_stock`,
    `is_available`).
5.  `orders`: Transaksi (`order_number`, `queue_number`, `pickup_time`,
    `fulfillment_status`, `total_amount`).
6.  `order_items`: Rincian item (`order_id`, `menu_id`, `quantity`,
    `price`, `item_notes`).
7.  `payments`: Pembayaran (`order_id`, `payment_method` \[TUNAI/QRIS\],
    `payment_status`, `amount_due`, `cash_received`, `cash_change`).
8.  `cashier_shifts`: Shift kasir (`cashier_user_id`, `start_time`,
    `end_time`, `initial_cash`, `total_cash_sales`, `total_qris_sales`).

------------------------------------------------------------------------

## 7. Kebutuhan Non-Fungsional (Non-Functional Requirements)

1.  **Performa & Latensi:** Waktu muat halaman katalog menu dan POS di
    bawah 1,5 detik. Pencarian member respon di bawah 200 ms.
2.  **Kesesuaian Desain & Aksesibilitas:**
    -   Mengikuti design token **Fresh Canteen Minimal** (Warna Utama:
        Emerald Green `#10b981`, Tipografi: Plus Jakarta Sans).
    -   Kontras teks memenuhi standar WCAG AA untuk kenyamanan pemakaian
        di layar tablet/laptop kasir.
3.  **Keamanan Data:**
    -   Password di-hash menggunakan algoritma modern (Bcrypt/Argon2).
    -   Validasi otorisasi berbasis peran (Role-Based Access Control)
        antara Member dan Kasir.
4.  **Keandalan Offline-Resilient:** POS Kasir tetap dapat menerima
    transaksi dasar ketika koneksi internet sekolah mengalami fluktuasi
    sesaat.

------------------------------------------------------------------------

## 8. Rencana Rilis & Roadmap Pengembangan

### Fase 1 --- MVP (Core POS & Pre-order Kantin)

-   Autentikasi NISN/NIP untuk Member dan login Kasir.
-   Katalog Menu, Keranjang Belanja, dan Checkout dengan slot waktu
    Istirahat 1 & 2.
-   Metode pembayaran Tunai & QRIS.
-   POS Kasir dengan fitur cari data Member dan kalkulator kembalian.
-   Modul Antrean Dapur & Kupon Digital.

### Fase 2 --- Stabilisasi & Analitik

-   Buka/tutup shift kasir dan rekonsiliasi kas harian.
-   Notifikasi suara web audio untuk pemanggilan nomor antrean di konter
    kantin.
-   Ekspor laporan rekapitulasi penjualan ke format Excel/CSV.

### Fase 3 --- Ekosistem Reward

-   Pemanfaatan poin loyalitas member untuk diskon kupon makanan sehat.
-   Integrasi otomatisasi saldo e-wallet sekolah/kartu pelajar berbasis
    RFID/NFC.
