# MotoStock - Sistem Informasi Persediaan Sparepart Motor

## Deskripsi

MotoStock adalah aplikasi berbasis web yang dirancang untuk membantu pengelolaan persediaan sparepart motor pada gudang atau toko sparepart. Sistem ini memungkinkan administrator untuk mengelola data barang, mencatat transaksi barang masuk dan barang keluar, memantau stok, menghasilkan laporan, serta melakukan ekspor data dalam format Excel dan PDF.

Aplikasi dikembangkan menggunakan framework Laravel dan database MariaDB dengan antarmuka yang responsif menggunakan Tailwind CSS.

---

## Fitur Utama

### Dashboard

* Menampilkan ringkasan data inventaris.
* Total barang.
* Total kategori.
* Total stok masuk.
* Total stok keluar.
* Total transaksi.
* Grafik arus stok bulanan.
* Top 5 produk berdasarkan stok.
* Aktivitas sistem terbaru.
* Peringatan stok menipis.
* Tombol restock langsung dari dashboard.

### Master Data

#### Kategori Barang

* Tambah kategori.
* Edit kategori.
* Hapus kategori (Soft Delete).
* Restore kategori dari Trash.

#### Daftar Barang

* Tambah barang.
* Edit barang.
* Hapus barang (Soft Delete).
* Restore barang.
* Status tersedia / tidak tersedia.
* Manajemen stok minimum.

### Transaksi

#### Barang Masuk

* Pencatatan barang masuk.
* Update stok otomatis.
* Riwayat transaksi barang masuk.

#### Barang Keluar

* Pencatatan barang keluar.
* Validasi stok tersedia.
* Pengurangan stok otomatis.
* Riwayat transaksi barang keluar.

### Laporan

#### Laporan Barang Masuk

* Filter berdasarkan tanggal.
* Export Excel.
* Export PDF.
* Cetak laporan.

#### Laporan Barang Keluar

* Filter berdasarkan tanggal.
* Export Excel.
* Export PDF.
* Cetak laporan.

### Activity Log

Mencatat seluruh aktivitas penting administrator:

* Login sistem.
* Tambah barang.
* Edit barang.
* Hapus barang.
* Barang masuk.
* Barang keluar.
* Aktivitas lainnya.

### Profil Admin

* Ubah nama administrator.
* Ubah email administrator.
* Ubah password administrator.

---

## Teknologi yang Digunakan

| Komponen           | Teknologi               |
| ------------------ | ----------------------- |
| Bahasa Pemrograman | PHP 8.3                 |
| Framework          | Laravel                 |
| Frontend           | HTML5, CSS3, JavaScript |
| Styling            | Tailwind CSS            |
| Database           | MariaDB                 |
| Web Server         | XAMPP                   |
| Export Excel       | Laravel Excel           |
| Export PDF         | DomPDF                  |
| Perancangan        | Draw.io                 |
| Browser            | Google Chrome           |

---

## Struktur Menu

### Admin

* Dashboard
* Pengelolaan Barang

  * Daftar Barang
  * Barang Masuk
  * Barang Keluar
* Master Data

  * Kategori Barang
  * Profil Admin
* Laporan

  * Laporan Barang Masuk
  * Laporan Barang Keluar
* Sistem

  * Activity Log
* Logout

---

## Database

Database menggunakan 1 basis data:

```sql
motostock
```

### Tabel Utama

1. users
2. categories
3. products
4. stock_ins
5. stock_outs
6. stock_adjustments
7. stock_opnames
8. activity_logs

---

## Instalasi

Clone repository:

```bash
git clone https://github.com/username/motostock.git
```

Masuk ke folder project:

```bash
cd motostock
```

Install dependency:

```bash
composer install
npm install
```

Salin file environment:

```bash
cp .env.example .env
```

Generate application key:

```bash
php artisan key:generate
```

Konfigurasi database pada file `.env`.

Jalankan migrasi:

```bash
php artisan migrate
```

Jalankan server:

```bash
php artisan serve
```

Jalankan Vite:

```bash
npm run dev
```

---

## Akun Default

```txt
Email    : admin@example.com
Password : password
```

(Sesuaikan dengan data administrator yang digunakan.)

---

## Tujuan Pengembangan

MotoStock dikembangkan sebagai proyek Sistem Informasi Persediaan Barang untuk membantu proses pengelolaan stok sparepart motor secara lebih efektif, terstruktur, dan terdokumentasi.

---

## Lisensi

Project ini dikembangkan untuk kebutuhan akademik dan pembelajaran pengembangan aplikasi web menggunakan Laravel.
