# SIPA - Sistem Pengendalian Anggaran

**SIPA** (Sistem Pengendalian Anggaran) adalah aplikasi web berbasis **Laravel** dan **MySQL** yang dirancang untuk membantu instansi pemerintahan dalam memantau dan mengendalikan pelaksanaan anggaran daerah secara akurat, transparan, dan real-time.

---

## Tech Stack

- **Backend**: Laravel 12 (PHP 8.2)
- **Database**: MySQL
- **Frontend**: Blade Template + Vanilla JavaScript
- **Grafik**: Chart.js / ApexCharts

---

## Fitur Utama

- 🔐 **Manajemen Pengguna** - 3 Level Akses: Superadmin, Operator, Viewer
- 📄 **Dokumen DPA** - Unggah & Arsip DPA Murni dan DPA Perubahan (PDF)
- 🏗️ **Data Master Anggaran** - Hierarki Program > Kegiatan > Sub Kegiatan > Rekening
- 💰 **Anggaran Kas** - Rencana Pencairan Dana Bulanan (Januari - Desember)
- 📊 **Realisasi Keuangan** - Pencatatan SPJ dan Transaksi Pengeluaran
- 📈 **Realisasi Fisik & Capaian Kinerja** - Monitoring Progres Fisik dan Output/Outcome
- 📉 **Laporan & Kurva S** - Grafik deviasi Rencana vs. Realisasi
- 🔍 **Audit Trail** - Rekam Jejak Aktivitas Seluruh Pengguna

---

## Instalasi

### Persyaratan
- PHP >= 8.2
- Composer
- MySQL (via XAMPP / Laragon)
- Node.js (opsional, untuk asset bundling)

### Langkah Instalasi

```bash
# 1. Clone / salin folder proyek
# 2. Install dependensi PHP
composer install

# 3. Salin file environment
cp .env.example .env

# 4. Generate Application Key
php artisan key:generate

# 5. Konfigurasi database di .env (DB_DATABASE, DB_USERNAME, DB_PASSWORD)
# 6. Buat database 'sipa_anggaran' di MySQL / phpMyAdmin
# 7. Jalankan migrasi tabel
php artisan migrate

# 8. (Opsional) Isi data awal (Seeder)
php artisan db:seed

# 9. Jalankan server lokal
php artisan serve
```

Akses aplikasi di: **http://localhost:8000**

---

## Struktur Peran Pengguna

| Peran | Hak Akses |
|-------|-----------|
| **Superadmin** | Kendali penuh: kelola pengguna, unggah DPA, input semua data, lihat semua laporan |
| **Operator** | Input data operasional: realisasi keuangan, realisasi fisik, capaian kinerja |
| **Viewer** | Hanya melihat: dashboard, laporan, dokumen DPA, grafik Kurva S |

---

## Lisensi

Proyek ini dikembangkan untuk keperluan magang / internal instansi pemerintah.
