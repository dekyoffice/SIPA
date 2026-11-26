# DOKUMENTASI REKONSTRUKSI ATURAN BISNIS & RUMUS SISTEM SIPA
**Sistem Pengendalian Anggaran (SIPA) — Bidang Aplikasi Informatika (Aptika)**  
**Dinas Komunikasi dan Informatika Provinsi Kalimantan Barat**  
*Dokumen Rekonstruksi Logika Bisnis, Alur Data, Kamus Rumus, dan Audit Teknis (Fase 1 - Read Only)*  
*Tanggal: 7 Oktober 2026 | Versi Dokumen: 1.0-RC*

---

## RINGKASAN EKSEKUTIF (10 BARIS)
1. SIPA adalah aplikasi web pengendalian anggaran berbasis Laravel 12 & MySQL 8, hasil migrasi dari sistem awal Google Apps Script & React/Node (*SIGAP-Anggaran*).
2. Struktur anggaran menganut hierarki APBD 5 tingkat: Tahun Anggaran &rarr; Program (1) &rarr; Kegiatan (2) &rarr; Sub Kegiatan (6) &rarr; Rincian Rekening Belanja (42).
3. Total Pagu DPA resmi TA 2026 konsisten 100% di semua level entitas sebesar **Rp 7.577.194.702**.
4. Terjadi ketidaksinkronan alokasi triwulan antara Dasbor (TW III 25%, TW IV 20%) dan Anggaran Kas (TW III 30%, TW IV 15%) akibat pemanggilan kolom non-existent di `DashboardController.php`.
5. Progres fisik agregat (82,33%) dihitung memakai rata-rata sederhana (*simple average*), bukan rata-rata tertimbang pagu (*weighted average* = 84,90%).
6. Deviasi fisik vs keuangan (+82,33%) saat ini dilabeli positif ("Fisik Lebih Cepat"), padahal ketiadaan SPJ selama 9 bulan merupakan anomali administrasi penagihan.
7. Ambang Kesehatan Rekening (Optimal &ge;75%, Sedang 40-74%, Rendah <40%) bersifat statis terhadap pagu setahun, membuat semua akun berstatus "Rendah" di awal/tengah tahun.
8. Fitur *Restore JSON* di modul Backup saat ini berupa *stub* (tidak melakukan mutasi database riil).
9. Seluruh relasi database menggunakan `cascadeOnDelete()`, sehingga penghapusan sub kegiatan atau rekening akan menghapus data riil SPJ secara permanen tanpa pencegahan.
10. Autentikasi menyediakan 3 peran (`SUPERADMIN`, `OPERATOR`, `VIEWER`), namun route view `/realisasi-keuangan` saat ini terkunci dari akun `VIEWER` (Kepala Dinas).

---

## 1. KERANGKA TEKNIS & ARSITEKTUR SISTEM

### 1.1 Stack Teknologi
- **Bahasa & Framework Backend**: PHP ^8.2 | Laravel Framework 12.0.1 (berdasarkan [`composer.json:9-10`](file:///d:/PROJECT%20MAGANG/sigap-anggaran%20%28Sourch%20Code%29/sigap-anggaran-laravel/composer.json#L9-L10)).
- **Database Engine**: MySQL 8.x / MariaDB (Driver `mysql`, database: `sipa_anggaran`).
- **Frontend Core & CSS**: Blade Templates, Bootstrap 5.3.3 (CDN), Tailwind CSS v4.0.0 (via `@tailwindcss/vite` di [`package.json:10-14`](file:///d:/PROJECT%20MAGANG/sigap-anggaran%20%28Sourch%20Code%29/sigap-anggaran-laravel/package.json#L10-L14)), Google Font *Plus Jakarta Sans*.
- **Ikonografi**: Lucide Icons CDN (v0.x latest) dengan fallback Bootstrap Icons 1.11.3 CDN.
- **Visualisasi & Grafik**: Chart.js v4.4.3 (Kurva S) & ApexCharts (Donut Kas Triwulan & Grouped Bar Sub Kegiatan).
- **Bundler / Asset Pipeline**: Vite 7.0.7 & `laravel-vite-plugin` 2.0.0.

### 1.2 Struktur Folder & Komponen Utama
```text
sigap-anggaran-laravel/
├── app/
│   ├── Http/
│   │   ├── Controllers/          # 15 Controller (Dashboard, DrillDown, Realisasi, DPA, Laporan, dll.)
│   │   └── Middleware/           # CekRole (otorisasi RBAC), CekAktif (cek status aktif user)
│   └── Models/                   # 15 Model Eloquent (Year, Department, Program, Activity, SubActivity, Account, dll.)
├── database/
│   ├── migrations/               # 17 Migrasi Skema Tabel MySQL
│   └── seeders/                  # OfficialDpaSeeder, InitialDataSeeder, SuperadminSeeder, dll.
├── resources/
│   └── views/                    # 18 Halaman Blade View + Layouts + Komponen Modal
├── routes/
│   └── web.php                   # Definisi Route Web & Middleware Group
└── storage/app/public/           # Folder berkas fisik bukti SPJ & Dokumen DPA PDF
```

### 1.3 Jejak Arkeologi Aplikasi Lama (*Legacy Traces*)
1. **Asal-Usul Proyek (*SIGAP-Anggaran*)**:
   - Direktori root induk bernama `sigap-anggaran (Sourch Code)`.
   - Ditemukan file artefak lama: `Code.gs` (Google Apps Script), `apps_script_config.json`, `firebase-applet-config.json`, dan `DATABASE_SIGAP_ANGGARAN_DISKOMINFO_KALBAR_TA_undefined.csv`.
   - Seeder `InitialDataSeeder.php` baris 27 memuat data dari file migrasi `../database_state.json`.
2. **Kolom / Fitur Tidak Terpakai (*Dead Schema & Stubs*)**:
   - `anggaran_kas.bulan_terkunci` (tipe `longtext`) & `anggaran_kas.is_terkunci` (tipe `tinyint(1)`): dibuat di migrasi [`create_cash_budgets_table.php`](file:///d:/PROJECT%20MAGANG/sigap-anggaran%20%28Sourch%20Code%29/sigap-anggaran-laravel/database/migrations/2026_09_10_005830_create_cash_budgets_table.php), namun tidak memiliki logika bisnis maupun input UI untuk mengunci bulan tertentu secara parsial.
   - `realisasi_fisik.waktu`: diisi string statis `'TW I - IV'` atau `'Januari - Desember'` tanpa ada fungsi perhitungan durasi/jadwal.
   - `BackupController::imporJson`: hanya membaca file JSON tanpa mengeksekusi insert/update ke tabel database.
   - `rekening_belanja.januari` s/d `rekening_belanja.desember`: kolom bulanan di tabel rekening tidak pernah diisi/digunakan karena input RAK dialokasikan pada level `anggaran_kas` (sub kegiatan).

---

## 2. DIAGRAM RELASI DATA (ERD)

### 2.1 Diagram Relasi Entitas (Mermaid)

```mermaid
erDiagram
    tahun_anggaran ||--o{ dinas : "memiliki"
    tahun_anggaran ||--o{ program : "memiliki"
    tahun_anggaran ||--o{ kegiatan : "memiliki"
    tahun_anggaran ||--o{ sub_kegiatan : "memiliki"
    tahun_anggaran ||--o{ rekening_belanja : "memiliki"
    tahun_anggaran ||--o{ anggaran_kas : "memiliki"
    tahun_anggaran ||--o{ target_bulanan : "memiliki"
    tahun_anggaran ||--o{ transaksi_realisasi : "memiliki"
    tahun_anggaran ||--o{ realisasi_fisik : "memiliki"
    tahun_anggaran ||--o{ dokumen_dpa : "memiliki"

    dinas ||--o{ program : "menaungi"
    program ||--o{ kegiatan : "membawahi"
    kegiatan ||--o{ sub_kegiatan : "membawahi"
    sub_kegiatan ||--o{ rekening_belanja : "memiliki rincian"
    sub_kegiatan ||--o{ anggaran_kas : "distribusi kas"
    sub_kegiatan ||--o{ realisasi_fisik : "tahapan fisik"
    sub_kegiatan ||--o{ indikator_kinerja : "tolok ukur"
    sub_kegiatan ||--o{ transaksi_realisasi : "beban belanja"

    rekening_belanja ||--o{ transaksi_realisasi : "pos anggaran SPJ"
    pengguna ||--o{ transaksi_realisasi : "diinput oleh"
    pengguna ||--o{ jejak_audit : "pelaku aksi"

    tahun_anggaran {
        bigint id PK
        int tahun
        varchar nama
        boolean is_aktif
        boolean is_terkunci
        enum status_anggaran
    }

    dinas {
        bigint id PK
        bigint tahun_anggaran_id FK
        varchar kode
        varchar nama
        decimal total_anggaran
        varchar nama_kepala
        varchar nip_kepala
        varchar nama_pejabat
        varchar nip_pejabat
    }

    program {
        bigint id PK
        bigint tahun_anggaran_id FK
        bigint dinas_id FK
        varchar kode
        varchar nama
        decimal pagu
    }

    kegiatan {
        bigint id PK
        bigint tahun_anggaran_id FK
        bigint program_id FK
        varchar kode
        varchar nama
        decimal pagu
    }

    sub_kegiatan {
        bigint id PK
        bigint tahun_anggaran_id FK
        bigint kegiatan_id FK
        varchar kode
        varchar nama
        decimal pagu
        enum status
    }

    rekening_belanja {
        bigint id PK
        bigint tahun_anggaran_id FK
        bigint sub_kegiatan_id FK
        varchar kode
        varchar nama
        decimal pagu
        varchar jenis_belanja
    }

    anggaran_kas {
        bigint id PK
        bigint tahun_anggaran_id FK
        bigint sub_kegiatan_id FK
        decimal januari
        decimal februari
        decimal maret
        decimal april
        decimal mei
        decimal juni
        decimal juli
        decimal agustus
        decimal september
        decimal oktober
        decimal november
        decimal desember
        decimal total
        enum status
    }

    target_bulanan {
        bigint id PK
        bigint tahun_anggaran_id FK
        tinyint bulan
        varchar nama_bulan
        decimal target_persentase
    }

    transaksi_realisasi {
        bigint id PK
        bigint tahun_anggaran_id FK
        bigint program_id FK
        bigint kegiatan_id FK
        bigint sub_kegiatan_id FK
        bigint rekening_belanja_id FK
        date tanggal
        varchar nomor_spj
        text uraian
        decimal jumlah
        varchar penerima_atau_vendor
        varchar nama_dokumen
        varchar path_dokumen
        bigint dibuat_oleh FK
    }

    realisasi_fisik {
        bigint id PK
        bigint tahun_anggaran_id FK
        bigint sub_kegiatan_id FK
        varchar tahapan_pelaksanaan
        decimal bobot_tahapan
        decimal januari
        decimal februari
        decimal maret
        decimal april
        decimal mei
        decimal juni
        decimal juli
        decimal agustus
        decimal september
        decimal oktober
        decimal november
        decimal desember
    }

    indikator_kinerja {
        bigint id PK
        bigint tahun_anggaran_id FK
        bigint sub_kegiatan_id FK
        enum jenis
        text tolok_ukur
        varchar target_teks
        decimal target_nilai
        varchar satuan
    }

    dokumen_dpa {
        bigint id PK
        bigint tahun_anggaran_id FK
        varchar tahun
        enum kategori
        varchar judul
        varchar nomor_dpa
        varchar nama_berkas
        varchar path_berkas
        bigint ukuran_berkas
    }

    pengguna {
        bigint id PK
        varchar username
        varchar nama_lengkap
        varchar email
        varchar password
        enum role
        boolean is_aktif
    }

    jejak_audit {
        bigint id PK
        bigint tahun_anggaran_id FK
        bigint pengguna_id FK
        varchar nama_pengguna
        varchar role_pengguna
        varchar aksi
        varchar jenis_entitas
        varchar nama_entitas
        text detail
        varchar alamat_ip
        datetime terjadi_pada
    }
```

### 2.2 Aturan Hapus Data (*Delete Cascade vs Restrict*)
- Seluruh Foreign Key pada tabel anak (`program`, `kegiatan`, `sub_kegiatan`, `rekening_belanja`, `anggaran_kas`, `transaksi_realisasi`, `realisasi_fisik`) dikonfigurasi menggunakan **`cascadeOnDelete()`** di level skema migrasi.
- **Fakta Risiko**: Jika entitas induk (misal 1 sub kegiatan) dihapus, database MySQL akan langsung menghapus seluruh baris rekening belanja, rencana anggaran kas, matriks fisik, dan **seluruh transaksi kuitansi SPJ** yang terikat tanpa pengecekan.

---

## 3. ALUR DATA END-TO-END SISTEM

### 3.1 Diagram Alur Siklus Anggaran (Mermaid)

```mermaid
flowchart TD
    A([1. Tahun Anggaran Aktif]) --> B[2. Input/Koreksi Profil SKPD]
    B --> C[3. Penetapan DPA Master Data]
    C -->|Input Manual / CSV| C1[Program Pagu]
    C1 --> C2[Kegiatan Pagu]
    C2 --> C3[Sub Kegiatan Pagu]
    C3 --> C4[42 Rincian Rekening Belanja Pagu]
    
    C4 --> D[4. Penyusunan RAK Anggaran Kas]
    D -->|Distribusi 12 Bulan per Sub| D1[(Tabel: anggaran_kas)]
    
    C4 --> E[5. Penetapan Target Bulanan]
    E -->|Input Bobot % Jan-Des = 100%| E1[(Tabel: target_bulanan)]
    
    D1 -.-> F[6. Kurva S Baseline]
    E1 -.-> F
    
    C4 --> G[7. Transaksi Realisasi SPJ]
    G -->|Input SPJ / Impor Excel| G1[(Tabel: transaksi_realisasi)]
    G1 -->|Validasi Anti-Jebol Pagu| G2{Jumlah SPJ <= Sisa Pagu Rekening?}
    G2 -- Ya --> G3[SPJ Tersimpan & Mengurangi Sisa Pagu]
    G2 -- Tidak --> G4[Transaksi Ditolak Server]
    
    C3 --> H[8. Input Realisasi Fisik]
    H -->|Input Matriks / Impor CSV| H1[(Tabel: realisasi_fisik)]
    
    G3 --> I[9. Mesin Analitik & Laporan]
    H1 --> I
    D1 --> I
    E1 --> I
    
    I --> J1[Dasbor Eksekutif]
    I --> J2[Drill-Down 5 Level]
    I --> J3[Grafik Kurva S 4 Garis]
    I --> J4[Laporan Realisasi Berjenjang]
    I --> J5[Monitoring Kesehatan Rekening]
    I --> J6[Cetak PDF Resmi / Kop & Lembar Pengesahan]
```

### 3.2 Matriks Alur Input vs Perhitungan Otomatis

| Tahapan | Entitas / Fitur | Metode Pengisian Data | Tabel Yang Ditulis | Tabel / Halaman Yang Membaca |
| :--- | :--- | :--- | :--- | :--- |
| **1** | Tahun Anggaran | Manual Form | `tahun_anggaran` | Seluruh Modul & Filter Global |
| **2** | Profil SKPD | Manual Form | `dinas` | Drill-Down, Kop Surat Cetak, Lembar Pengesahan |
| **3** | Program, Kegiatan, Sub Kegiatan | Manual Form / Impor CSV | `program`, `kegiatan`, `sub_kegiatan` | Seluruh Modul Master, Dasbor, Laporan |
| **4** | Rekening Belanja | Manual Form / Impor CSV | `rekening_belanja` | Form SPJ, Monitoring Rekening, Laporan Realisasi |
| **5** | Dokumen DPA PDF | Unggah Berkas PDF | `dokumen_dpa` & Storage `dpa/` | Interactive PDF Viewer (`/dpa`) |
| **6** | Anggaran Kas (RAK) | Manual Form per Sub Kegiatan | `anggaran_kas` | Laporan Angkas, Garis Target Keuangan Kurva S |
| **7** | Target Bulanan | Manual Slider / Bagi Rata | `target_bulanan` | Garis Target Fisik Kurva S Dasbor & Laporan |
| **8** | Realisasi SPJ | Manual Form / Excel Studio | `transaksi_realisasi` | Realisasi Keuangan, Realisasi Kurva S, Sisa Pagu |
| **9** | Realisasi Fisik | Manual Matriks / Impor CSV | `realisasi_fisik` | Progres Fisik Dasbor, Garis Realisasi Fisik Kurva S |
| **10** | Indikator Kinerja | Manual Form Output/Outcome | `indikator_kinerja` | Capaian Sub Kegiatan (`/laporan/sub-kegiatan`) |

---

## 4. KAMUS RUMUS & LOGIKA MATEMATIKA

Berikut adalah daftar rumus yang diimplementasikan di dalam kode aplikasi:

| Nama Metrik | Rumus Matematis & Penjelasan | File Sumber & Baris Kode | Cek Pembagi Nol (`/0`) | Pembulatan | Satuan |
| :--- | :--- | :--- | :--- | :--- | :--- |
| **Total Pagu DPA** | $\sum \text{pagu sub kegiatan}$ | [`DashboardController.php:30-32`](file:///d:/PROJECT%20MAGANG/sigap-anggaran%20%28Sourch%20Code%29/sigap-anggaran-laravel/app/Http/Controllers/DashboardController.php#L30-L32) | Tidak Ada Pembagian | 0 desimal | Rupiah (Rp) |
| **Total Realisasi SPJ** | $\sum \text{jumlah transaksi SPJ}$ | [`DashboardController.php:34-36`](file:///d:/PROJECT%20MAGANG/sigap-anggaran%20%28Sourch%20Code%29/sigap-anggaran-laravel/app/Http/Controllers/DashboardController.php#L34-L36) | Tidak Ada Pembagian | 0 desimal | Rupiah (Rp) |
| **Sisa Pagu Anggaran** | $\max(0, \text{Total Pagu} - \text{Total Realisasi})$ | [`DashboardController.php:38`](file:///d:/PROJECT%20MAGANG/sigap-anggaran%20%28Sourch%20Code%29/sigap-anggaran-laravel/app/Http/Controllers/DashboardController.php#L38) | Tidak Ada Pembagian | 0 desimal | Rupiah (Rp) |
| **Persentase Serapan Keuangan** | $\frac{\text{Total Realisasi}}{\text{Total Pagu}} \times 100$ | [`DashboardController.php:39`](file:///d:/PROJECT%20MAGANG/sigap-anggaran%20%28Sourch%20Code%29/sigap-anggaran-laravel/app/Http/Controllers/DashboardController.php#L39) | `totalPagu > 0 ? ... : 0` | 2 desimal | Persen (%) |
| **Capaian Fisik per Sub Kegiatan** | $\sum \left( \text{Nilai Bulan} \times \frac{\text{Bobot Tahapan}}{\sum \text{Bobot Tahapan}} \right)$ | [`DashboardController.php:61-67`](file:///d:/PROJECT%20MAGANG/sigap-anggaran%20%28Sourch%20Code%29/sigap-anggaran-laravel/app/Http/Controllers/DashboardController.php#L61-L67) | `totalBobot ?: 100` | 2 desimal | Persen (%) |
| **Rata-rata Fisik Dasbor (Sederhana)** | $\frac{\sum \text{Capaian Fisik Sub Kegiatan}}{\text{Jumlah Sub Kegiatan}}$ | [`DashboardController.php:78-80`](file:///d:/PROJECT%20MAGANG/sigap-anggaran%20%28Sourch%20Code%29/sigap-anggaran-laravel/app/Http/Controllers/DashboardController.php#L78-L80) | `count > 0 ? ... : 0` | 2 desimal | Persen (%) |
| **Rata-rata Fisik Tertimbang Pagu** *(Usulan APBD)* | $\frac{\sum (\text{Capaian Fisik Sub} \times \text{Pagu Sub})}{\text{Total Pagu DPA}}$ | *Belum diimplementasikan (saat ini memakai rumus sederhana)* | - | 2 desimal | Persen (%) |
| **Deviasi Fisik vs Keuangan** | $\text{Persen Fisik} - \text{Persen Keuangan}$ | [`DashboardController.php:68, 82`](file:///d:/PROJECT%20MAGANG/sigap-anggaran%20%28Sourch%20Code%29/sigap-anggaran-laravel/app/Http/Controllers/DashboardController.php#L68) | Tidak Ada Pembagian | 2 desimal | Poin Persen (% poin) |
| **Deviasi Kurva S per Bulan** | $\text{Realisasi Kumulatif Bulan}_i - \text{Target Rencana Bulan}_i$ | [`LaporanController.php:93-94`](file:///d:/PROJECT%20MAGANG/sigap-anggaran%20%28Sourch%20Code%29/sigap-anggaran-laravel/app/Http/Controllers/LaporanController.php#L93-L94) | Tidak Ada Pembagian | 2 desimal | Poin Persen (% poin) |
| **Target Kumulatif Kurva S** | $\sum_{k=1}^{i} \text{Target Persentase Bulan}_k$ | [`DashboardController.php:94-97`](file:///d:/PROJECT%20MAGANG/sigap-anggaran%20%28Sourch%20Code%29/sigap-anggaran-laravel/app/Http/Controllers/DashboardController.php#L94-L97) | Tidak Ada Pembagian | 2 desimal | Persen (%) |
| **Target Fisik Kumulatif (Linear)** | $\min\left(100, i \times \frac{100}{12}\right)$ | [`DashboardController.php:102-106`](file:///d:/PROJECT%20MAGANG/sigap-anggaran%20%28Sourch%20Code%29/sigap-anggaran-laravel/app/Http/Controllers/DashboardController.php#L102-L106) | Pembagi 12 konstan | 1 desimal | Persen (%) |
| **Alokasi Kas Triwulan (Angkas)** | $\text{TW}_1 = \text{Jan} + \text{Feb} + \text{Mar}$, dst. | [`AnggaranKasController.php:27-31`](file:///d:/PROJECT%20MAGANG/sigap-anggaran%20%28Sourch%20Code%29/sigap-anggaran-laravel/app/Http/Controllers/AnggaranKasController.php#L27-L31) | Tidak Ada Pembagian | 0 desimal | Rupiah (Rp) |
| **Status Keseimbangan Kas (Balance)** | $|\text{Pagu Sub Kegiatan} - \text{Total Kas Sub}| < 0.01$ | [`AnggaranKasController.php:38-39`](file:///d:/PROJECT%20MAGANG/sigap-anggaran%20%28Sourch%20Code%29/sigap-anggaran-laravel/app/Http/Controllers/AnggaranKasController.php#L38-L39) | Toleransi Float Epsilon | Boolean | Status (`BALANCE` / `SELISIH`) |
| **Validasi Anti-Jebol Pagu SPJ** | $\text{Sisa Pagu Rekening} = \text{Pagu Rekening} - \sum \text{SPJ Terkait}$ | [`RealisasiKeuanganController.php:573-580`](file:///d:/PROJECT%20MAGANG/sigap-anggaran%20%28Sourch%20Code%29/sigap-anggaran-laravel/app/Http/Controllers/RealisasiKeuanganController.php#L573-L580) | Blokir simpan jika `Input > Sisa` | 0 desimal | Rupiah (Rp) |

---

## 5. KAMUS AMBANG & ATURAN TERSEMBUNYI (*HARDCODED RULES*)

| Parameter / Logika | Nilai / Ambang Batas Terpasang | Lokasi Kode | Kategori (Resmi / Pilihan Pembuat) | Penjelasan Konsekuensi |
| :--- | :--- | :--- | :--- | :--- |
| **Fallback Triwulan Dasbor** | TW1: 20%, TW2: 35%, TW3: 25%, TW4: 20% | [`DashboardController.php:164-167`](file:///d:/PROJECT%20MAGANG/sigap-anggaran%20%28Sourch%20Code%29/sigap-anggaran-laravel/app/Http/Controllers/DashboardController.php#L164-L167) | **Pilihan Pembuat (Bug Fallback)** | Dipakai saat query `triwulan_1` bernilai 0. Menyebabkan selisih dengan Anggaran Kas resmi. |
| **Kesehatan Rekening Belanja** | &ge;75%: `Optimal`<br>40% - 74.9%: `Sedang`<br><40%: `Rendah`<br>>100%: `Kritis / Over` | [`LaporanController.php:290-302`](file:///d:/PROJECT%20MAGANG/sigap-anggaran%20%28Sourch%20Code%29/sigap-anggaran-laravel/app/Http/Controllers/LaporanController.php#L290-L302) | **Pilihan Pembuat** | Bersifat statis tahunan. Pada triwulan I–III rekening normal akan dicap "Rendah" karena belum akhir tahun. |
| **Peringatan Dini Deviasi Sub Kegiatan** | `deviasi < -5%` ATAU `keterangan != null` | [`DashboardController.php:208`](file:///d:/PROJECT%20MAGANG/sigap-anggaran%20%28Sourch%20Code%29/sigap-anggaran-laravel/app/Http/Controllers/DashboardController.php#L208) | **Pilihan Pembuat (Ad-hoc)** | Sub kegiatan masuk daftar peringatan dini jika capaian fisik tertinggal lebih dari 5 poin persen. |
| **Status Progres Sub Kegiatan** | `Belum Dimulai`, `Dalam Proses`, `Selesai`, `Ditunda` | [`create_sub_activities_table.php:20`](file:///d:/PROJECT%20MAGANG/sigap-anggaran%20%28Sourch%20Code%29/sigap-anggaran-laravel/database/migrations/2026_09_10_005829_create_sub_activities_table.php#L20) | **Pilihan Pembuat (Manual Input)** | Status tidak berubah otomatis berdasarkan SPJ/fisik, melainkan diubah manual melalui form master sub kegiatan. |
| **Toleransi Nominal Spreadsheet Grid** | `jumlah <= (sisaPaguRekening + 100)` | [`RealisasiKeuanganController.php:348`](file:///d:/PROJECT%20MAGANG/sigap-anggaran%20%28Sourch%20Code%29/sigap-anggaran-laravel/app/Http/Controllers/RealisasiKeuanganController.php#L348) | **Pilihan Pembuat (Buffer)** | Diberikan toleransi kelebihan Rp 100 saat simpan massal spreadsheet untuk mengatasi isu pembulatan desimal. |
| **Penentuan Bulan Berjalan** | `(int) date('n')` | [`DashboardController.php:42`](file:///d:/PROJECT%20MAGANG/sigap-anggaran%20%28Sourch%20Code%29/sigap-anggaran-laravel/app/Http/Controllers/DashboardController.php#L42) | **Pilihan Pembuat** | Mengambil bulan kalender server saat ini (mis. Oktober = bulan 10). Bukan berdasarkan bulan data SPJ terakhir. |

---

## 6. ATURAN HAK AKSES & OTORISASI (RBAC)

Aplikasi menerapkan Role-Based Access Control (RBAC) melalui middleware `CekRole` ([`app/Http/Middleware/CekRole.php`](file:///d:/PROJECT%20MAGANG/sigap-anggaran%20%28Sourch%20Code%29/sigap-anggaran-laravel/app/Http/Middleware/CekRole.php)):

| Modul / Halaman | URL / Route | `SUPERADMIN` | `OPERATOR` | `VIEWER` (Kadis/Pimpinan) | Keterangan & Catatan Otorisasi |
| :--- | :--- | :---: | :---: | :---: | :--- |
| **Dasbor Utama** | `/dasbor` | Lihat & Cetak | Lihat & Cetak | Lihat & Cetak | Terbuka untuk semua user yang login |
| **Drill-Down 5 Level** | `/drill-down` | Lihat & Cetak | Lihat & Cetak | Lihat & Cetak | Terbuka untuk semua user |
| **Dokumen DPA (View/Unduh)** | `/dpa`, `/dpa/{id}/pratinjau` | Penuh | Penuh | Penuh | Seluruh role bisa pratinjau PDF |
| **Dokumen DPA (Upload/Hapus)** | `/dpa/unggah`, `/dpa/{id}` (DELETE) | **Ya** | Ditolak (403) | Ditolak (403) | Diproteksi `cek.role:SUPERADMIN` |
| **Laporan & Analisis (6 Hal)** | `/laporan/*` | Lihat & Ekspor | Lihat & Ekspor | Lihat & Ekspor | Terbuka untuk seluruh role |
| **Anggaran Kas (Input RAK)** | `/anggaran-kas/*` | Lihat & Simpan | Lihat & Simpan | Ditolak (403) | Diproteksi `cek.role:SUPERADMIN,OPERATOR` |
| **Target Bulanan** | `/target-bulanan/*` | Lihat & Simpan | Lihat & Simpan | Ditolak (403) | Diproteksi `cek.role:SUPERADMIN,OPERATOR` |
| **Realisasi SPJ (View)** | `/realisasi-keuangan` | **Ya** | **Ya** | **Ditolak (403)** | **Temuan**: Viewer seharusnya bisa melihat buku kas |
| **Realisasi SPJ (Input/Edit/Hapus)** | `/realisasi-keuangan/tambah`, `/simpan` | **Ya** | **Ya** | Ditolak (403) | Diproteksi `cek.role:SUPERADMIN,OPERATOR` |
| **Realisasi Fisik (Matriks)** | `/realisasi-fisik/*` | Lihat & Simpan | Lihat & Simpan | Ditolak (403) | Diproteksi `cek.role:SUPERADMIN,OPERATOR` |
| **Master Data (Dinas/Prog/Keg/Sub/Rek)**| `/dinas`, `/program`, `/sub-kegiatan`, dll. | **Penuh (CRUD)** | Ditolak (403) | Ditolak (403) | Diproteksi `cek.role:SUPERADMIN` |
| **Kelola Pengguna** | `/pengguna/*` | **Penuh (CRUD)** | Ditolak (403) | Ditolak (403) | Diproteksi `cek.role:SUPERADMIN` |
| **Tahun Anggaran** | `/tahun-anggaran/*` | **Penuh (CRUD)** | Ditolak (403) | Ditolak (403) | Diproteksi `cek.role:SUPERADMIN` |
| **Jejak Audit** | `/audit-trail/*` | Lihat & Ekspor | Ditolak (403) | Ditolak (403) | Diproteksi `cek.role:SUPERADMIN` |
| **Backup Basis Data** | `/backup/*` | Ekspor & Impor | Ditolak (403) | Ditolak (403) | Diproteksi `cek.role:SUPERADMIN` |

---

## 7. INVENTARIS FITUR & STATUS KESIAPAN

| No | Fitur / Sub-Sistem | Status Kesiapan | Bukti Kode & Verifikasi Lapangan |
| :--- | :--- | :--- | :--- |
| 1 | **Dashboard Analytics** | **Berfungsi Penuh** | KPI Cards, Kurva S Chart.js, ApexCharts Donut, Grouped Bar Sub Kegiatan. |
| 2 | **Drill-Down 5 Level Tree** | **Berfungsi Penuh** | Hierarki Program &rarr; Kegiatan &rarr; Sub Kegiatan &rarr; Rekening &rarr; Kuitansi SPJ. |
| 3 | **PDF Viewer DPA In-App** | **Berfungsi Penuh** | Custom Toolbar, stream inline PDF tanpa toolbar browser (`#toolbar=0`). |
| 4 | **Input Anggaran Kas (RAK)** | **Berfungsi Penuh** | Matriks input 12 bulan per sub kegiatan dengan validasi epsilon balance. |
| 5 | **Target Bulanan Kurva S** | **Berfungsi Sebagian** | Slider & tombol bagi rata berfungsi, namun belum ada validasi server total = 100%. |
| 6 | **Input & Edit SPJ Satuan** | **Berfungsi Penuh** | Form input dengan validasi sisa pagu rekening belanja & upload bukti PDF/Gambar. |
| 7 | **Excel Studio / Grid Input** | **Berfungsi Penuh** | Spreadsheet grid interaktif dengan validasi kode rekening & simpan massal. |
| 8 | **Impor/Ekspor CSV & Excel** | **Berfungsi Penuh** | Ekspor StreamedResponse CSV dengan BOM UTF-8 pada 6 halaman laporan & master. |
| 9 | **Cetak Dokumen Resmi** | **Berfungsi Penuh** | CSS `@media print` dengan Kop Surat Pemprov Kalbar & Lembar Pengesahan Kadis/PPTK. |
| 10 | **Jejak Audit (Audit Trail)** | **Berfungsi Penuh** | Pencatatan otomatis ke tabel `jejak_audit` pada aksi Tambah, Ubah, Hapus, Impor, Ekspor. |
| 11 | **Backup JSON & CSV** | **Berfungsi Sebagian** | Unduh JSON & CSV berfungsi, namun **Impor Pemulihan JSON berstatus STUB/Palsu**. |
| 12 | **Kloning Tahun Anggaran** | **Belum Ada** | Pembuatan tahun baru belum memiliki fungsi salin struktur hierarki dari tahun aktif. |

---

## 8. DAFTAR KETIDAKJELASAN & PERTANYAAN BISNIS

1. **Metode Agregasi Fisik Tingkat Bidang**:
   - *Fakta Kode*: Menggunakan rata-rata aritmatika sederhana $82{,}33\%$.
   - *Pertanyaan*: Apakah pimpinan menyetujui migrasi ke formula Rata-rata Tertimbang Pagu $84{,}90\%$ agar sub kegiatan beranggaran besar (Akses Internet Rp 5,1 M) memiliki bobot proporsional?
2. **Interpretasi Deviasi Fisik Tinggi vs Keuangan Nol**:
   - *Fakta Kode*: Selisih $+82{,}33\%$ diberi badge hijau "Fisik Lebih Cepat".
   - *Pertanyaan*: Apakah selisih fisik ekstrem tanpa SPJ selama >2 triwulan harus diubah statusnya menjadi "Peringatan / Tagihan SPJ Tertunda" (warna amber)?
3. **Kesehatan Rekening Dinamis**:
   - *Fakta Kode*: Rekening dinilai Rendah jika serapan $<40\%$ dari pagu setahun.
   - *Pertanyaan*: Apakah ambang kesehatan perlu dikoreksi dengan membandingkan serapan terhadap target triwulan berjalan?
4. **Pagu Induk SKPD**:
   - *Fakta Kode*: Tabel `dinas` memiliki pagu `0` (atau `48.500.000.000` di teks statis lama), sedangkan pagu DPA Bidang Aptika adalah `7.577.194.702`.
   - *Pertanyaan*: Berapa pagu total DPA Dinas Kominfo keseluruhan yang resmi untuk ditampilkan pada profil instansi?

---

## 9. REFERENSI REGULASI & STANDAR KODIFIKASI

Berdasarkan pemeriksaan kode sumber dan dataset resmi di database:
1. **Kodifikasi Program & Kegiatan**: Mengacu pada Nomenklatur **Permendagri No. 90 Tahun 2019 / Kepmendagri 050-5889**:
   - Kode Urusan / Bidang: `2.16` (Komunikasi dan Informatika).
   - Kode Program: `2.16.03` (Program Pengelolaan Aplikasi Informatika).
   - Kode Kegiatan: `2.16.03.1.01` (Pengelolaan Nama Domain) & `2.16.03.1.02` (Pengelolaan E-Government).
2. **Struktur Akun Belanja (BAS - Bagan Akun Standar)**:
   - Kelompok `5.1.02`: Belanja Barang dan Jasa (Operasional, Langganan Internet, Jasa Konsultansi SPBE).
   - Kelompok `5.2.02`: Belanja Modal Peralatan dan Mesin (Pengadaan Server & Command Center).
3. **Format Dokumen Anggaran**:
   - Struktur formulir mengadopsi format **DPA-SKPD Murni** Provinsi Kalimantan Barat TA 2026.
   - Lembar Pengesahan mencantumkan nomenklatur jabatan resmi: Kepala Dinas (Pengguna Anggaran) & Pejabat Pelaksana Teknis Kegiatan (PPTK) Bidang Aplikasi Informatika.

---

*(Dokumen ini dibuat otomatis sebagai dasar acuan teknis sebelum pelaksanaan perbaikan sistem di Fase 2).*
