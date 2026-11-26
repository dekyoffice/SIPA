-- ====================================================================
-- CONTOH TEMPLATE DUMP SQL: TABEL TRANSAKSI_REALISASI (SPJ TA 2026)
-- DISKOMINFO PROVINSI KALIMANTAN BARAT (6 SUB KEGIATAN RESMI)
-- ====================================================================

INSERT INTO `transaksi_realisasi` (`tahun_anggaran_id`, `program_id`, `kegiatan_id`, `sub_kegiatan_id`, `rekening_belanja_id`, `nomor_spj`, `tanggal`, `uraian`, `jumlah`, `penerima_atau_vendor`, `catatan`, `dibuat_oleh`, `created_at`, `updated_at`) VALUES
(1, 7, 9, 22, 71, 'SPJ/APTIKA/DOMAIN/001/2026', '2026-02-10 00:00:00', 'Pembayaran Sewa Lisensi Domain & SSL Cloudflare Pemprov Kalbar', 50000000.00, 'PT. Cloudflare Indonesia Tech', 'Termin I Sewa Lisensi Domain', 1, NOW(), NOW()),
(1, 7, 10, 23, 77, 'SPJ/APTIKA/INET/002/2026', '2026-02-25 00:00:00', 'Pembayaran Langganan Bandwidth Internet Seluruh OPD Pemprov Kalbar', 800000000.00, 'PT. Telkom Indonesia (Persero) Tbk', 'Tagihan Rutin Internet TW I', 1, NOW(), NOW()),
(1, 7, 10, 24, 85, 'SPJ/APTIKA/APLIKASI/003/2026', '2026-03-05 00:00:00', 'Pembayaran Sewa Lisensi Server Development Aplikasi Khusus SPBE', 35000000.00, 'PT. Oracle Indonesia Solusindo', 'Lisensi Pengembangan Aplikasi', 1, NOW(), NOW()),
(1, 7, 10, 25, 92, 'SPJ/APTIKA/SPBE/004/2026', '2026-03-18 00:00:00', 'Pembayaran Termin 1 Konsultansi Penyusunan Arsitektur SPBE', 50000000.00, 'PT. Konsultan Transformasi Digital Nusantara', 'Termin 1 (Progress 30%)', 1, NOW(), NOW()),
(1, 7, 10, 26, 99, 'SPJ/APTIKA/LITERASI/005/2026', '2026-04-12 00:00:00', 'Pembayaran Termin 1 Modal Software Aplikasi Govirtual Kalbar', 150000000.00, 'PT. Kreasi Digital Utama', 'Termin 1 Pengembangan Aplikasi', 1, NOW(), NOW()),
(1, 7, 10, 27, 105, 'SPJ/APTIKA/DATACENTER/006/2026', '2026-05-20 00:00:00', 'Pembayaran Sewa Lisensi Server & Firewall Pusat Kendali Data Center', 65000000.00, 'PT. Solusi Jaringan Mandiri', 'Lisensi Keamanan Data Center', 1, NOW(), NOW());
