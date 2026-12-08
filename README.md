
# Volume Studio
### Dashboard Manajemen dan Keuangan 3D Printing

Volume Studio adalah aplikasi berbasis web yang dirancang untuk mendukung pengelolaan operasional dan keuangan studio layanan 3D Printing.

Aplikasi ini mengintegrasikan berbagai aktivitas bisnis dalam satu platform, mulai dari estimasi biaya cetak, manajemen pesanan, pencatatan pemasukan, pemantauan pengeluaran, hingga analisis kinerja bisnis.

Volume Studio dikembangkan untuk menyederhanakan proses operasional dan membantu pemilik studio dalam memantau aktivitas bisnis secara lebih terorganisir.

---

## Fitur Utama

### Kalkulator Biaya Cetak
- Menghitung estimasi biaya layanan 3D Printing berdasarkan kebutuhan pencetakan.
- Mendukung impor file slicer, termasuk format `.gcode` dan `.3mf`.
- Mengekstrak informasi pencetakan seperti penggunaan filamen dan estimasi waktu cetak secara otomatis.
- Menampilkan pratinjau model 3D apabila tersedia.
- Menghasilkan ringkasan perhitungan yang dapat diunduh.
- Membuat nomor referensi pesanan secara otomatis.

### Manajemen Pesanan
- Mengelola dan memantau pesanan pelanggan.
- Memantau status konfirmasi dan pembatalan pesanan.
- Melakukan pencarian pesanan berdasarkan nomor referensi.
- Menyimpan riwayat pesanan secara terorganisir.

### Manajemen Keuangan

**Pencatatan Pemasukan**
- Mencatat transaksi secara manual.
- Mengimpor laporan penghasilan dari Shopee.
- Mengelola transaksi marketplace maupun non-marketplace.
- Memantau perkembangan pemasukan bulanan.

**Pencatatan Pengeluaran**
- Mencatat dan mengelompokkan pengeluaran berdasarkan kategori.
- Mengelola pengeluaran berdasarkan periode pelaporan.
- Melakukan pencarian dan penyaringan data transaksi.
- Menampilkan ringkasan pengeluaran bulanan secara otomatis.

### Dashboard Analitik
- Menampilkan ringkasan aktivitas operasional studio.
- Memantau jumlah pesanan terkonfirmasi dan total pendapatan.
- Memantau antrean pencetakan.
- Menampilkan daftar pesanan terbaru.

### Autentikasi Pengguna
- Sistem autentikasi berbasis sesi.
- Pengelolaan akses berdasarkan peran pengguna.
- Hak akses khusus untuk administrator dan pengguna umum.

---

## Teknologi yang Digunakan

| Kategori | Teknologi |
|---|---|
| Backend | Laravel 13 |
| Bahasa Pemrograman | PHP 8.3+ |
| Database | SQLite, MySQL, PostgreSQL |
| Frontend | Blade Templates |
| CSS Framework | Tailwind CSS v4 |
| Build Tool | Vite |
| JavaScript | JavaScript, JSZip |
| Pengolahan Data Excel | PhpSpreadsheet |
| Code Quality | Laravel Pint, Prettier |

---

## Persyaratan Sistem

Sebelum melakukan instalasi, pastikan lingkungan pengembangan telah memenuhi persyaratan berikut:

- PHP versi 8.3 atau lebih baru.
- Composer versi 2.x.
- Node.js versi 18 atau lebih baru.
- npm.
- Sistem database yang didukung.

---

## Lisensi

Proyek ini menggunakan [MIT License](LICENSE).
