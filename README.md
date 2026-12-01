# Volume Studio — 3D Printing Management & Finance Dashboard

Aplikasi manajemen operasional dan keuangan untuk studio layanan **3D Printing**. Dilengkapi dengan kalkulator harga otomatis (mendukung ekstraksi file slicer `.gcode` dan `.3mf` langsung di browser), manajemen pesanan, serta pencatatan keuangan (pemasukan manual, import mutasi penghasilan Shopee, dan tracking pengeluaran).

---

## 🚀 Fitur Utama

- **Kalkulator Harga Otomatis & Slicer Parser:**
  - Ekstraksi otomatis berat filamen, estimasi waktu cetak, dan pratinjau thumbnail 3D langsung dari file `.gcode` atau `.3mf` (menggunakan JSZip di sisi klien).
  - Algoritma harga dinamis:
    - Rasio waktu terhadap berat: $\text{Rasio} = \frac{\text{Total Menit}}{\text{Berat (gram)}}$
    - **Metode Berat:** Jika rasio $< 2.5$, tarif dihitung $\text{Rp } 600\text{/gram}$.
    - **Metode Waktu:** Jika rasio $\ge 2.5$, tarif dihitung $\text{Rp } 25.000\text{/jam}$.
    - Biaya tambahan platform: $8.25\%$ + biaya tetap (fixed cost) $\text{Rp } 3.750$.
  - Generate nomor referensi otomatis berformat `ORD-YYYYMMDD-XXXX`.
  - Ekspor/unduh rincian kalkulasi menjadi gambar (via `html-to-image`).

- **Manajemen Pesanan (Orders):**
  - Pelacakan status pesanan: `Pending`, `Fixed` (dikonfirmasi), dan `Cancelled`.
  - Pencarian cepat pesanan berdasarkan nomor referensi.

- **Manajemen Keuangan (Finance):**
  - **Pemasukan (Incomes):**
    - Input manual transaksi pesanan non-marketplace.
    - **Import Excel Shopee:** Membaca laporan "Penghasilan" Shopee (`.xlsx`/`.xls`), deteksi duplikasi pesanan otomatis via cache token, dan konfirmasi impor data mutasi bersih/bruto.
    - Metrik bulanan: Total pemasukan, pemasukan dari Shopee, dan pemasukan manual.
  - **Pengeluaran (Expenses):**
    - Kategori pengeluaran: Material, Packaging, Marketing, Refund, Peralatan, Finishing, Operasional, Lainnya.
    - Filter berdasarkan kategori, rentang bulan, dan pencarian teks.
    - Ringkasan otomatis total pengeluaran per bulan.

- **Dashboard Analitik:**
  - Ringkasan total pesanan terkonfirmasi, total pendapatan (*revenue*), serta antrean cetak.
  - Daftar 5 pesanan terbaru yang telah difiksasi.

- **Manajemen Pengguna & Autentikasi:**
  - Login berbasis sesi dan peran pengguna (`admin` dan user umum).

---

## 🛠️ Tech Stack

- **Backend Framework:** Laravel 13 (PHP 8.3)
- **Database:** SQLite (default) / MySQL / PostgreSQL
- **Frontend & Styling:** Blade Templates, Tailwind CSS v4, Vite 8
- **Client-Side Libraries:**
  - `jszip`: Parsing dan pembacaan arsip file slicer 3D `.gcode` & `.3mf`.
  - `html-to-image`: Snapshot elemen DOM menjadi format gambar.
- **Excel Processor:** `phpoffice/phpspreadsheet` untuk memproses file mutasi pesanan.
- **Code Quality & Formatting:** Laravel Pint (PHP) & Prettier (Blade & JS).

---

## 📋 Prasyarat

Pastikan lingkungan lokal Anda memenuhi persyaratan berikut:
- **PHP** $\ge 8.3$ dengan ekstensi: `pdo`, `mbstring`, `openssl`, `zip`, `gd`/`imagick`, `fileinfo`.
- **Composer** $\ge 2.x$
- **Node.js** $\ge 18.x$ & **npm**

---

## ⚙️ Panduan Instalasi

1. **Clone repositori:**
   ```bash
   git clone https://github.com/username/volume-studio.git
   cd volume-studio
   ```

2. **Instal dependensi PHP & Node.js:**
   ```bash
   composer install
   npm install
   ```

3. **Konfigurasi Lingkungan (`.env`):**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Siapkan Database & Jalankan Migrasi + Seeder:**
   ```bash
   touch database/database.sqlite
   php artisan migrate --seed
   ```

5. **Build Aset Frontend:**
   ```bash
   npm run build
   ```

---

## 🧑‍💻 Menjalankan Server Pengembangan

Jalankan perintah berikut untuk memulai server lokal:

```bash
composer run dev
```
*Perintah ini akan menjalankan server PHP artisan dan Vite bundler secara bersamaan.*

Atau jalankan secara terpisah di dua terminal:
```bash
# Terminal 1: Backend
php artisan serve

# Terminal 2: Vite Dev Server
npm run dev
```

Buka peramban di `http://127.0.0.1:8000`.

---

## 🔑 Akun Default (Seeder)

Setelah menjalankan `php artisan migrate --seed`, akun bawaan berikut siap digunakan:

| Email | Password | Role |
|---|---|---|
| `admin@volumestudio.com` | `password` | `admin` |
| `test@example.com` | `password` | User |

---

## 📁 Struktur Direktori Proyek

```text
app/
├── Http/Controllers/
│   ├── AuthController.php          # Otentikasi & login/logout
│   ├── CalculatorController.php    # Formulasi harga & parsing kalkulasi
│   ├── DashboardController.php     # Ringkasan analitik & metrik
│   ├── ExpenseController.php       # Manajemen data pengeluaran
│   ├── IncomeController.php        # Pemasukan & parser Excel Shopee
│   └── OrderController.php         # Manajemen status order pesanan
└── Models/
    ├── Calculation.php             # Data kalkulasi & order
    ├── Expense.php                 # Data pengeluaran
    ├── Income.php                  # Data pemasukan (Shopee & Manual)
    └── User.php                    # Data user dan role admin

resources/
├── css/app.css                     # Tailwind CSS v4 setup
├── js/app.js                       # Entry point (JSZip & html-to-image)
└── views/
    ├── auth/                       # Halaman login
    ├── calculator/                 # Form kalkulator cetak & riwayat
    ├── dashboard/                  # Tampilan ringkasan dashboard
    ├── finance/                    # View Pemasukan & Pengeluaran
    ├── layouts/                    # Layout dashboard dan auth
    └── orders/                     # Manajemen list order

routes/
└── web.php                         # Daftar rute aplikasi
```

---

## 🧪 Pengujian & Kode Standar

- **Menjalankan Unit/Feature Tests:**
  ```bash
  php artisan test
  ```

- **Format Kode PHP (Laravel Pint):**
  ```bash
  npm run format:php
  ```

- **Format Template & Aset (Prettier):**
  ```bash
  npm run format
  ```

- **Cek & Perbaiki Seluruh Kode:**
  ```bash
  npm run fix
  ```

---

## 📄 Lisensi

Proyek ini dilisensikan di bawah lisensi [MIT](LICENSE).
