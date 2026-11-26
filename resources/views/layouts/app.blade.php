<!DOCTYPE html>
<html lang="id" class="h-full">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ html_entity_decode(strip_tags(View::yieldContent('judul') ?: View::yieldContent('title', 'Dasbor'))) }} - SIPA ANGGARAN</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo_icon1.png') }}">

    <!-- Google Fonts: Plus Jakarta Sans (Primary UI) & JetBrains Mono (Tabular/Data/Numbers) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,400;1,500;1,600;1,700&family=JetBrains+Mono:ital,wght@0,400;0,500;0,600;0,700;1,400;1,500&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 CSS & Icons untuk Kompatibilitas Modul Fitur -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', '-apple-system', 'BlinkMacSystemFont', '"Segoe UI"', 'Roboto', 'sans-serif'],
                        mono: ['"Plus Jakarta Sans"', 'sans-serif'],
                    },
                    colors: {
                        brand: {
                            50: '#eff6ff',
                            100: '#dbeafe',
                            200: '#bfdbfe',
                            300: '#93c5fd',
                            400: '#60a5fa',
                            500: '#3b82f6',
                            600: '#1d4ed8',
                            700: '#1e40af',
                            800: '#1e3a8a',
                            900: '#172554',
                        }
                    }
                }
            }
        }
    </script>

    <!-- Lucide Icons & Chart.js -->
    <script src="https://unpkg.com/lucide@latest"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        /* ========================================================================= */
        /* GLOBAL TYPOGRAPHY UNIFICATION (100% PLUS JAKARTA SANS UNTUK TEKS & ANGKA) */
        /* Menyeragamkan seluruh elemen HTML, Bootstrap, dan Tailwind tanpa celah   */
        /* ========================================================================= */
        :root,
        [data-bs-theme=light] {
            --bs-font-sans-serif: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif !important;
            --bs-body-font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif !important;
            --bs-font-monospace: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif !important;
            --bs-btn-font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif !important;
        }

        *,
        *::before,
        *::after,
        html,
        body {
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif !important;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
            text-rendering: optimizeLegibility;
        }

        html {
            font-size: 14px;
            height: 100%;
            overflow: hidden;
        }

        /* Fix konflik Bootstrap Collapse vs Tailwind CSS (.collapse { visibility: collapse; }) */
        .collapse {
            visibility: visible !important;
        }
        .collapse:not(.show) {
            display: none !important;
        }
        .collapse.show {
            display: block !important;
        }
        .collapsing {
            visibility: visible !important;
        }

        @media (min-width: 992px) {
            html {
                zoom: 0.9;
            }
        }

        #kop-surat-cetak,
        #lembar-pengesahan-cetak {
            display: none;
        }

        @media print {
            html,
            body {
                zoom: 1 !important;
                width: 100% !important;
                max-width: 100% !important;
                height: auto !important;
                min-height: 0 !important;
                overflow: visible !important;
                background: #ffffff !important;
                color: #000000 !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }

            /* Reset semua wrapper layout flex & overflow agar tidak terpotong atau menimbulkan scroll horizontal saat cetak */
            body > div,
            body > div > div,
            .h-screen,
            .min-h-screen,
            .h-full,
            .min-h-0,
            .overflow-hidden,
            .overflow-y-auto,
            .overflow-x-auto {
                height: auto !important;
                min-height: 0 !important;
                max-height: none !important;
                overflow: visible !important;
                width: 100% !important;
                max-width: 100% !important;
            }

            #sidebarNav,
            header,
            #sidebarOverlay,
            .no-print,
            .btn,
            button,
            select,
            form,
            input {
                display: none !important;
            }

            main {
                overflow: visible !important;
                padding: 0 !important;
                margin: 0 !important;
                background: #ffffff !important;
                width: 100% !important;
                max-width: 100% !important;
                display: block !important;
            }

            .card,
            .kartu {
                box-shadow: none !important;
                border: none !important;
                border-radius: 0 !important;
                break-inside: avoid;
            }

            #kop-surat-cetak,
            #lembar-pengesahan-cetak {
                display: block !important;
            }

            #lembar-pengesahan-cetak {
                page-break-inside: avoid !important;
                break-inside: avoid !important;
            }
        }

        body {
            height: 100%;
            margin: 0;
            padding: 0;
            overflow: hidden;
            background-color: #f8fafc;
            color: #1e293b;
            letter-spacing: -0.01em;
            font-size: 0.925rem;
        }

        .custom-scrollbar::-webkit-scrollbar {
            width: 5px;
            height: 5px;
        }

        .custom-scrollbar::-webkit-scrollbar-track {
            background: transparent;
        }

        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: rgba(148, 163, 184, 0.25);
            border-radius: 9999px;
        }

        .custom-scrollbar::-webkit-scrollbar-thumb:hover {
            background: rgba(148, 163, 184, 0.45);
        }

        a {
            text-decoration: none;
        }

        /* Penjajaran teks dan ikon di sidebar */
        #sidebarNav nav a, #sidebarNav nav button {
            display: flex !important;
            align-items: center !important;
            min-height: 2.35rem !important;
            padding-top: 0.35rem !important;
            padding-bottom: 0.35rem !important;
        }

        .truncate,
        .text-truncate {
            padding-bottom: 2px;
            line-height: 1.35;
        }

        /* Typography & Page Headings */
        h1, h2, h3, h4, h5, h6 {
            letter-spacing: -0.02em;
            color: #0f172a;
        }

        h4.fw-bold,
        h4.font-bold {
            font-size: 1.32rem !important;
            font-weight: 800 !important;
            color: #0f172a !important;
            letter-spacing: -0.025em !important;
            line-height: 1.25 !important;
            margin-bottom: 0.2rem !important;
        }

        p.text-muted.small {
            font-size: 0.82rem !important;
            color: #64748b !important;
            font-weight: 500 !important;
            line-height: 1.4 !important;
        }

        /* Modern Card Styling */
        .card,
        .kartu {
            background: #ffffff !important;
            border-radius: 18px !important;
            border: 1px solid #e2e8f0 !important;
            box-shadow: 0 1px 3px 0 rgba(15, 23, 42, 0.03), 0 4px 14px -2px rgba(15, 23, 42, 0.04) !important;
            transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1) !important;
            overflow: hidden;
        }

        .card:hover,
        .kartu:hover {
            border-color: #cbd5e1 !important;
        }

        /* Accent Indicator on Summary / Stat Cards */
        .card.border-start {
            position: relative !important;
            border-left: 1px solid #e2e8f0 !important;
        }

        .card.border-start::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            bottom: 0;
            width: 4.5px;
            z-index: 10;
        }

        .card.border-primary::before { background-color: #1d4ed8 !important; }
        .card.border-success::before { background-color: #16a34a !important; }
        .card.border-info::before    { background-color: #0284c7 !important; }
        .card.border-warning::before { background-color: #f59e0b !important; }
        .card.border-danger::before  { background-color: #e11d48 !important; }
        .card.border-secondary::before { background-color: #64748b !important; }

        .card-header {
            background-color: #ffffff !important;
            border-bottom: 1px solid #f1f5f9 !important;
            padding: 1rem 1.25rem !important;
            border-top-left-radius: 18px !important;
            border-top-right-radius: 18px !important;
            font-weight: 700;
            color: #1e293b !important;
            font-size: 0.88rem !important;
        }

        .card-body {
            padding: 1.25rem !important;
        }

        .card-footer {
            background-color: #fafbfc !important;
            border-top: 1px solid #f1f5f9 !important;
            padding: 0.85rem 1.25rem !important;
            border-bottom-left-radius: 18px !important;
            border-bottom-right-radius: 18px !important;
        }

        /* Buttons (Harmonisasi Royal Blue Enterprise SIPA) */
        .btn {
            border-radius: 11px !important;
            font-weight: 600 !important;
            font-size: 0.82rem !important;
            padding: 0.46rem 0.95rem !important;
            transition: all 0.18s cubic-bezier(0.16, 1, 0.3, 1) !important;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.42rem;
            box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.04);
            cursor: pointer;
        }

        .btn-sm {
            border-radius: 9px !important;
            font-size: 0.775rem !important;
            padding: 0.38rem 0.78rem !important;
            gap: 0.35rem;
        }

        .btn-primary {
            background-color: #1d4ed8 !important;
            border-color: #1d4ed8 !important;
            color: #ffffff !important;
            box-shadow: 0 1px 3px 0 rgba(29, 78, 216, 0.25), 0 1px 2px -1px rgba(29, 78, 216, 0.2) !important;
        }

        .btn-primary:hover,
        .btn-primary:focus {
            background-color: #1e40af !important;
            border-color: #1e40af !important;
            box-shadow: 0 4px 12px 0 rgba(29, 78, 216, 0.35) !important;
            transform: translateY(-1px);
            color: #ffffff !important;
        }

        .btn-success {
            background-color: #15803d !important;
            border-color: #15803d !important;
            color: #ffffff !important;
            box-shadow: 0 1px 3px 0 rgba(21, 128, 61, 0.25) !important;
        }

        .btn-success:hover,
        .btn-success:focus {
            background-color: #166534 !important;
            border-color: #166534 !important;
            box-shadow: 0 4px 12px 0 rgba(21, 128, 61, 0.3) !important;
            transform: translateY(-1px);
            color: #ffffff !important;
        }

        .btn-outline-primary {
            border: 1.5px solid #1d4ed8 !important;
            color: #1d4ed8 !important;
            background: #ffffff !important;
        }

        .btn-outline-primary:hover {
            background: #eff6ff !important;
            color: #1d4ed8 !important;
            border-color: #1d4ed8 !important;
            transform: translateY(-1px);
        }

        .btn-outline-secondary {
            border: 1.5px solid #cbd5e1 !important;
            color: #475569 !important;
            background: #ffffff !important;
        }

        .btn-outline-secondary:hover {
            background: #f8fafc !important;
            border-color: #94a3b8 !important;
            color: #1e293b !important;
            transform: translateY(-1px);
        }

        .btn-outline-success {
            border: 1.5px solid #86efac !important;
            color: #16a34a !important;
            background: #ffffff !important;
        }

        .btn-outline-success:hover {
            background: #f0fdf4 !important;
            border-color: #16a34a !important;
            color: #15803d !important;
            transform: translateY(-1px);
        }

        .btn-outline-danger {
            border: 1.5px solid #fca5a5 !important;
            color: #dc2626 !important;
            background: #ffffff !important;
        }

        .btn-outline-danger:hover {
            background: #fef2f2 !important;
            border-color: #dc2626 !important;
            color: #b91c1c !important;
            transform: translateY(-1px);
        }

        /* Form Controls */
        .form-control,
        .form-select {
            border-radius: 11px !important;
            border: 1.5px solid #e2e8f0 !important;
            font-size: 0.84rem !important;
            padding: 0.48rem 0.85rem !important;
            color: #1e293b !important;
            background-color: #ffffff !important;
            transition: border-color 0.15s ease, box-shadow 0.15s ease !important;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #1d4ed8 !important;
            box-shadow: 0 0 0 3px rgba(29, 78, 216, 0.12) !important;
            outline: none !important;
            background-color: #ffffff !important;
        }

        .form-control-sm,
        .form-select-sm {
            padding: 0.38rem 0.75rem !important;
            font-size: 0.8rem !important;
            border-radius: 9px !important;
        }

        /* File Input Unification (Fix Choose Files Button Alignment & Full Height) */
        input[type="file"],
        input[type="file"].form-control,
        input[type="file"].form-control-sm {
            padding: 0 !important;
            overflow: hidden !important;
            cursor: pointer !important;
            background-color: #ffffff !important;
            line-height: normal !important;
            display: block !important;
        }

        input[type="file"]::file-selector-button,
        input[type="file"]::-webkit-file-upload-button {
            height: 100% !important;
            padding: 0.52rem 1rem !important;
            margin: 0 !important;
            margin-inline-end: 0.85rem !important;
            background-color: #f1f5f9 !important;
            color: #334155 !important;
            font-weight: 700 !important;
            font-size: 0.82rem !important;
            font-family: inherit !important;
            border: none !important;
            border-inline-end: 1.5px solid #e2e8f0 !important;
            border-top-left-radius: inherit !important;
            border-bottom-left-radius: inherit !important;
            border-top-right-radius: 0 !important;
            border-bottom-right-radius: 0 !important;
            cursor: pointer !important;
            transition: all 0.2s ease !important;
        }

        input[type="file"].form-control-sm::file-selector-button,
        input[type="file"].form-control-sm::-webkit-file-upload-button {
            padding: 0.42rem 0.85rem !important;
            font-size: 0.78rem !important;
        }

        input[type="file"]:hover::file-selector-button,
        input[type="file"]::-webkit-file-upload-button:hover {
            background-color: #e2e8f0 !important;
            color: #0f172a !important;
        }

        .input-group-text {
            background-color: #f8fafc !important;
            border: 1.5px solid #e2e8f0 !important;
            border-radius: 11px !important;
            font-size: 0.82rem !important;
            color: #64748b !important;
            font-weight: 600;
        }

        /* Modern Tables (SIPA Enterprise Table) */
        .table-responsive {
            border-radius: 16px !important;
        }

        .table,
        .tabel-sipa {
            font-size: 0.835rem !important;
            width: 100% !important;
            margin-bottom: 0 !important;
            border-collapse: separate !important;
            border-spacing: 0 !important;
        }

        .table thead th,
        .tabel-sipa thead th {
            background-color: #f8fafc !important;
            color: #475569 !important;
            font-size: 0.74rem !important;
            font-weight: 700 !important;
            text-transform: uppercase !important;
            letter-spacing: 0.035em !important;
            padding: 0.85rem 1rem !important;
            border-bottom: 1.5px solid #e2e8f0 !important;
            white-space: nowrap !important;
            border-top: none !important;
        }

        .table tbody td,
        .tabel-sipa tbody td {
            padding: 0.85rem 1rem !important;
            vertical-align: middle !important;
            border-bottom: 1px solid #f1f5f9 !important;
            color: #334155 !important;
            background-color: transparent !important;
        }

        .table tbody tr:last-child td,
        .tabel-sipa tbody tr:last-child td {
            border-bottom: none !important;
        }

        .table-hover tbody tr:hover td,
        .tabel-sipa tbody tr:hover td {
            background-color: #f8fafc !important;
        }

        /* Pill Badges */
        .badge {
            font-weight: 700 !important;
            font-size: 0.72rem !important;
            padding: 0.35rem 0.68rem !important;
            border-radius: 9999px !important;
            display: inline-flex !important;
            align-items: center !important;
            gap: 0.3rem !important;
            letter-spacing: 0.01em;
        }

        .badge-superadmin {
            background-color: #eff6ff !important;
            color: #1d4ed8 !important;
            border: 1px solid #bfdbfe !important;
        }

        .badge-operator {
            background-color: #f0fdf4 !important;
            color: #15803d !important;
            border: 1px solid #bbf7d0 !important;
        }

        .badge-viewer {
            background-color: #fefce8 !important;
            color: #a16207 !important;
            border: 1px solid #fef08a !important;
        }

        .bg-success-subtle {
            background-color: #f0fdf4 !important;
            color: #15803d !important;
            border: 1px solid #dcfce7 !important;
        }

        .text-success { color: #166534 !important; }

        .bg-primary-subtle {
            background-color: #eff6ff !important;
            color: #1d4ed8 !important;
            border: 1px solid #dbeafe !important;
        }

        .text-primary { color: #1d4ed8 !important; }

        .bg-info-subtle {
            background-color: #f0f9ff !important;
            color: #0284c7 !important;
            border: 1px solid #e0f2fe !important;
        }

        .text-info { color: #0369a1 !important; }

        .bg-warning-subtle {
            background-color: #fffbeb !important;
            color: #b45309 !important;
            border: 1px solid #fef3c7 !important;
        }

        .text-warning { color: #b45309 !important; }

        .bg-danger-subtle {
            background-color: #fef2f2 !important;
            color: #b91c1c !important;
            border: 1px solid #fee2e2 !important;
        }

        .text-danger { color: #b91c1c !important; }

        /* Pagination */
        .pagination {
            gap: 0.3rem;
            margin-bottom: 0;
        }

        .pagination .page-item .page-link {
            border-radius: 9px !important;
            border: 1px solid #e2e8f0;
            color: #475569;
            font-size: 0.8rem;
            font-weight: 600;
            padding: 0.4rem 0.75rem;
            transition: all 0.15s ease;
        }

        .pagination .page-item.active .page-link {
            background-color: #1d4ed8 !important;
            border-color: #1d4ed8 !important;
            color: #ffffff !important;
            box-shadow: 0 2px 6px rgba(29, 78, 216, 0.25);
        }

        .pagination .page-item .page-link:hover {
            background-color: #f1f5f9;
            border-color: #cbd5e1;
            color: #1d4ed8;
        }

        /* Nav Tabs & Pills */
        .nav-tabs {
            border-bottom: 1.5px solid #e2e8f0 !important;
            gap: 0.5rem;
        }

        .nav-tabs .nav-link {
            border: none !important;
            border-bottom: 2px solid transparent !important;
            color: #64748b !important;
            font-weight: 600 !important;
            font-size: 0.84rem !important;
            padding: 0.6rem 1rem !important;
            border-radius: 0 !important;
            transition: all 0.15s ease !important;
        }

        .nav-tabs .nav-link:hover {
            color: #1d4ed8 !important;
            border-bottom-color: #bfdbfe !important;
        }

        .nav-tabs .nav-link.active {
            color: #1d4ed8 !important;
            border-bottom-color: #1d4ed8 !important;
            background: transparent !important;
            font-weight: 700 !important;
        }

        /* Modal Dialogs */
        .modal-content {
            border-radius: 20px !important;
            border: 1px solid #e2e8f0 !important;
            box-shadow: 0 25px 50px -12px rgba(15, 23, 42, 0.2) !important;
            overflow: hidden !important;
        }

        .modal-header {
            border-bottom: 1px solid #f1f5f9 !important;
            padding: 1.15rem 1.45rem !important;
            background: #ffffff !important;
        }

        .modal-body {
            padding: 1.35rem 1.45rem !important;
        }

        .modal-footer {
            border-top: 1px solid #f1f5f9 !important;
            padding: 1rem 1.45rem !important;
            background: #fafbfc !important;
        }

        /* Progress Bars */
        .progress {
            height: 7px !important;
            border-radius: 9999px !important;
            background-color: #e2e8f0 !important;
            overflow: hidden !important;
        }

        /* Tabular numbers with Plus Jakarta Sans */
        .font-monospace,
        .font-mono,
        code, kbd, samp, pre,
        .font-tabular,
        .nominal, .realisasi, .sisa, .nilai,
        td.font-monospace,
        span.font-monospace,
        div.font-monospace {
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif !important;
            font-feature-settings: "tnum" 1, "zero" 1 !important;
            font-variant-numeric: tabular-nums !important;
            letter-spacing: -0.01em;
        }

        .section-card {
            background: #ffffff;
            border-radius: 20px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.03), 0 4px 14px -2px rgba(0, 0, 0, 0.04);
            transition: box-shadow 0.25s ease, border-color 0.25s ease;
        }

        .section-card:hover {
            border-color: #cbd5e1;
            box-shadow: 0 4px 18px -2px rgba(0, 0, 0, 0.07);
        }

        .quick-card {
            border-radius: 18px !important;
            padding: 1.15rem 1.25rem !important;
            transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
            position: relative;
            min-height: 112px;
        }

        .quick-card:hover {
            transform: translateY(-2px);
        }

        .bar-row-item {
            border-radius: 16px !important;
            border: 1px solid #f1f5f9;
            background: #ffffff;
            padding: 1rem 1.25rem !important;
            transition: all 0.2s ease;
        }

        .bar-row-item:hover {
            background: #f8fafc;
            border-color: #e2e8f0;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.03);
        }
    </style>
    @stack('styles')
    @stack('style-tambahan')
</head>

<body class="bg-slate-50 h-full min-h-screen overflow-hidden flex flex-col selection:bg-blue-600 selection:text-white antialiased">

    @php
        $tahunAktifNav = \App\Models\Year::where('is_aktif', true)->first();
        $userAktif = Auth::user();
        $isSuper = $userAktif && ($userAktif->isSuperadmin() || $userAktif->role === 'SUPERADMIN');
        $isOperator = $userAktif && ($userAktif->isOperator() || $userAktif->role === 'OPERATOR');
        $canEdit = $isSuper || $isOperator;

        // Metrik Realisasi Anggaran Global untuk Widget Sidebar (Persisten di Semua Halaman)
        $sidebarTahunId = $tahunAktifNav?->id;
        try {
            $totalPaguSidebar = (float) \Illuminate\Support\Facades\DB::table('sub_kegiatan')
                ->when($sidebarTahunId, fn($q) => $q->where('tahun_anggaran_id', $sidebarTahunId))
                ->sum('pagu');

            $totalRealisasiSidebar = (float) \Illuminate\Support\Facades\DB::table('transaksi_realisasi')
                ->when($sidebarTahunId, fn($q) => $q->where('tahun_anggaran_id', $sidebarTahunId))
                ->sum('jumlah');

            $sidebarPersenSerapan = $totalPaguSidebar > 0 ? round(($totalRealisasiSidebar / $totalPaguSidebar) * 100, 1) : 0;

            $bulanSekarangSidebar = (int) date('n');
            $namaKolomBulanSidebar = [
                1 => 'januari', 2 => 'februari', 3 => 'maret', 4 => 'april',
                5 => 'mei', 6 => 'juni', 7 => 'juli', 8 => 'agustus',
                9 => 'september', 10 => 'oktober', 11 => 'november', 12 => 'desember'
            ];
            $kolomBulanSidebar = $namaKolomBulanSidebar[$bulanSekarangSidebar] ?? 'oktober';

            $subKegiatanListSidebar = \App\Models\SubActivity::with(['realisasiFisikNyata'])
                ->when($sidebarTahunId, fn($q) => $q->where('tahun_anggaran_id', $sidebarTahunId))
                ->get();

            $sumPaguXFisikSidebar = 0;
            $totalPaguDenganRealisasiSidebar = 0;

            foreach ($subKegiatanListSidebar as $sub) {
                $rfList = $sub->realisasiFisikNyata;
                if ($rfList->isNotEmpty()) {
                    $totalBobot = $rfList->sum('bobot_tahapan') ?: 100;
                    $capaianFisik = 0;
                    foreach ($rfList as $pr) {
                        $nilaiBulan = (float) ($pr->$kolomBulanSidebar ?? 0);
                        $capaianFisik += ($nilaiBulan * ($pr->bobot_tahapan / $totalBobot));
                    }
                    $sumPaguXFisikSidebar += ($sub->pagu * ($capaianFisik / 100));
                    $totalPaguDenganRealisasiSidebar += $sub->pagu;
                }
            }

            $sidebarAvgRealisasiFisik = $totalPaguDenganRealisasiSidebar > 0 
                ? round(($sumPaguXFisikSidebar / $totalPaguDenganRealisasiSidebar) * 100, 1) 
                : 0;
        } catch (\Throwable $e) {
            $sidebarPersenSerapan = 0;
            $sidebarAvgRealisasiFisik = 0;
        }
    @endphp

    <!-- FULL SCREEN APP WRAPPER -->
    <div class="w-full h-full flex flex-col overflow-hidden bg-slate-50">

        <!-- TOP HEADER -->
        <header class="h-16 px-4 sm:px-6 border-b border-slate-200/80 flex items-center justify-between bg-white shrink-0 shadow-xs z-30">

            <!-- Left: Brand Logo & Title -->
            <div class="flex items-center gap-2.5 sm:gap-3 w-auto lg:w-[295px] xl:w-[315px] shrink-0">
                <button type="button" onclick="toggleSidebar()"
                    class="lg:hidden p-1.5 -ml-1 text-slate-600 hover:bg-slate-100 rounded-lg transition"
                    title="Menu Sidebar">
                    <i data-lucide="menu" class="w-5 h-5"></i>
                </button>
                <div class="w-9 h-9 rounded-xl bg-blue-50 p-1 flex items-center justify-center border border-blue-100 shadow-2xs">
                    <img src="{{ asset('images/logo_icon1.png') }}" alt="Logo SIPA" class="w-full h-full object-contain">
                </div>
                <div>
                    <h1 class="text-base font-extrabold text-[#1d4ed8] tracking-tight leading-normal pb-0.5">
                        SIPA Anggaran
                    </h1>
                    <p class="text-[11px] text-slate-500 font-medium hidden sm:block">Provinsi Kalimantan Barat</p>
                </div>
            </div>

            <!-- Center: Capsule Quick Search Input -->
            <div class="flex-1 max-w-xl mx-4 hidden md:block">
                <div class="relative w-full">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                        <i data-lucide="search" class="w-4 h-4"></i>
                    </div>
                    <input type="text" placeholder="Cari transaksi SPJ, kode rekening, atau sub kegiatan..."
                        class="w-full pl-10 pr-4 py-2 text-xs bg-slate-100/90 hover:bg-slate-100 focus:bg-white border border-transparent focus:border-blue-400 rounded-full transition-all focus:outline-none focus:ring-2 focus:ring-blue-500/15 text-slate-700 placeholder-slate-400">
                </div>
            </div>

            <!-- Right: Controls & User Profile Dropdown -->
            <div class="flex items-center gap-2 sm:gap-3 shrink-0">
                <!-- Fiscal Year Pill -->
                <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-blue-50 border border-blue-200/70 text-[#1d4ed8] text-xs font-bold shadow-xs">
                    <span class="w-1.5 h-1.5 rounded-full bg-blue-600 animate-pulse"></span>
                    <span>TA {{ $tahunAktifNav?->tahun ?? date('Y') }}</span>
                </div>

                <!-- OPD Tag -->
                <div class="hidden lg:flex items-center gap-1.5 px-3 py-1 rounded-full bg-slate-100 text-slate-600 text-xs font-semibold border border-slate-200/60">
                    <i data-lucide="landmark" class="w-3.5 h-3.5 text-blue-600"></i>
                    <span>Diskominfo</span>
                </div>

                <!-- User Profile Dropdown -->
                <div class="relative" id="userMenuDropdown">
                    <button type="button" onclick="toggleUserMenu()"
                        class="flex items-center gap-2 pl-2 border-l border-slate-200 hover:opacity-90 transition focus:outline-none cursor-pointer">
                        <div class="text-right hidden sm:block">
                            <p class="text-xs font-bold text-slate-800 leading-snug pb-0.5">
                                {{ $userAktif->nama_lengkap ?? $userAktif->name ?? 'Pengguna' }}
                            </p>
                            <p class="text-[11px] text-slate-500 font-medium leading-snug capitalize">
                                {{ strtolower(str_replace('_', ' ', $userAktif->role ?? 'viewer')) }}
                            </p>
                        </div>
                        <div class="w-8 h-8 rounded-full bg-[#1d4ed8] text-white font-extrabold text-xs flex items-center justify-center shadow-xs">
                            {{ strtoupper(substr($userAktif->nama_lengkap ?? $userAktif->name ?? 'U', 0, 1)) }}
                        </div>
                        <i data-lucide="chevron-down" class="w-3.5 h-3.5 text-slate-400 hidden sm:block"></i>
                    </button>

                    <!-- Dropdown Panel -->
                    <div id="userDropdownPanel" class="hidden absolute right-0 mt-2 w-56 bg-white rounded-2xl shadow-xl border border-slate-100 py-1.5 z-50">
                        <div class="px-4 py-2.5 border-b border-slate-100">
                            <p class="text-xs font-bold text-slate-800 truncate leading-snug pb-0.5">
                                {{ $userAktif->nama_lengkap ?? $userAktif->name ?? 'Pengguna' }}
                            </p>
                            <p class="text-xs text-slate-500 truncate mt-0.5 leading-snug pb-0.5">
                                {{ $userAktif->email ?? '-' }}
                            </p>
                            <span class="inline-block mt-1.5 px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $isSuper ? 'bg-purple-50 text-purple-700 border border-purple-200' : 'bg-blue-50 text-blue-700 border border-blue-200' }}">
                                {{ ucwords(strtolower(str_replace('_', ' ', $userAktif->role ?? 'viewer'))) }}
                            </span>
                        </div>
                        @if($isSuper)
                            <a href="{{ route('pengguna.index') }}" class="flex items-center gap-2.5 px-4 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50 transition">
                                <i data-lucide="users" class="w-3.5 h-3.5 text-blue-600"></i>
                                <span>Kelola Pengguna</span>
                            </a>
                            <a href="{{ route('audit-trail.index') }}" class="flex items-center gap-2.5 px-4 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50 transition">
                                <i data-lucide="shield-check" class="w-3.5 h-3.5 text-indigo-600"></i>
                                <span>Jejak Audit</span>
                            </a>
                            <div class="my-1 border-t border-slate-100"></div>
                        @endif
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="w-full flex items-center gap-2.5 px-4 py-2 text-xs font-semibold text-rose-600 hover:bg-rose-50 transition text-left cursor-pointer">
                                <i data-lucide="log-out" class="w-3.5 h-3.5 text-rose-600"></i>
                                <span>Keluar (Logout)</span>
                            </button>
                        </form>
                    </div>
                </div>
            </div>

        </header>

        <!-- BODY: SIDEBAR & AREA KONTEN -->
        <div class="flex flex-1 min-h-0 overflow-hidden relative">

            <!-- Mobile Backdrop Overlay -->
            <div id="sidebarOverlay" onclick="toggleSidebar()"
                class="hidden fixed inset-0 bg-slate-900/50 backdrop-blur-xs z-40 lg:hidden transition-opacity"></div>

            <!-- SIDEBAR: ROYAL BLUE GRADIENT -->
            <aside id="sidebarNav"
                class="fixed lg:relative top-0 bottom-0 left-0 z-50 lg:z-20 w-72 lg:w-[295px] xl:w-[315px] bg-gradient-to-b from-[#1d4ed8] via-[#1e40af] to-[#172554] text-white flex flex-col shrink-0 lg:rounded-tr-[36px] pt-3.5 px-3.5 pb-3 shadow-[4px_0_20px_-2px_rgba(15,23,42,0.07),_2px_0_6px_-1px_rgba(29,78,216,0.06)] justify-between transition-all duration-300 -translate-x-full lg:translate-x-0">

                <div class="flex-1 min-h-0 flex flex-col space-y-2">

                    <!-- White Action Button -->
                    <div class="shrink-0 pt-1 pb-0.5">
                        @if($canEdit)
                            <a href="{{ route('realisasi-keuangan.tambah') }}"
                                class="w-full py-2 px-3.5 rounded-full bg-white hover:bg-blue-50 text-[#1d4ed8] font-black text-xs sm:text-[13px] shadow-sm shadow-blue-950/20 hover:shadow-md transition-all flex items-center justify-center gap-2 group">
                                <i data-lucide="plus-circle" class="w-4 h-4 text-[#1d4ed8] group-hover:scale-110 transition"></i>
                                <span>Input SPJ Belanja</span>
                            </a>
                        @else
                            <a href="{{ route('dpa.index') }}"
                                class="w-full py-2 px-3.5 rounded-full bg-white hover:bg-blue-50 text-[#1d4ed8] font-black text-xs sm:text-[13px] shadow-md shadow-blue-950/25 transition flex items-center justify-center gap-2 group">
                                <i data-lucide="download-cloud" class="w-4 h-4 text-[#1d4ed8] group-hover:scale-110 transition"></i>
                                <span>Unduh Arsip DPA</span>
                            </a>
                        @endif
                    </div>

                    <!-- Navigation Links with clean invisible scroll -->
                    <nav id="sidebarMenuNav" class="flex-1 min-h-0 space-y-1 text-xs font-medium overflow-y-auto [scrollbar-width:none] [&::-webkit-scrollbar]:hidden pr-0.5">

                        <!-- 1. Dasbor Utama -->
                        <a href="{{ route('dasbor') }}"
                            class="group relative flex items-center gap-2.5 px-3 py-2 rounded-xl transition-all duration-200 text-xs sm:text-[13px] {{ request()->routeIs('dasbor') ? 'bg-white/15 text-white font-bold shadow-xs backdrop-blur-md border border-white/20' : 'text-blue-100/85 hover:text-white hover:bg-white/10 font-medium' }}">
                            <div class="w-7 h-7 rounded-lg flex items-center justify-center shrink-0 {{ request()->routeIs('dasbor') ? 'bg-white text-[#1d4ed8] shadow-xs' : 'bg-white/10 text-blue-200 group-hover:text-white group-hover:bg-white/20' }} transition-colors">
                                <i data-lucide="layout-dashboard" class="w-4 h-4"></i>
                            </div>
                            <span class="whitespace-nowrap overflow-visible">Dashboard</span>
                            @if(request()->routeIs('dasbor'))
                                <span class="w-1.5 h-1.5 rounded-full bg-white ml-auto shrink-0 shadow-xs"></span>
                            @endif
                        </a>

                        <!-- 2. Drill Down Anggaran -->
                        <a href="{{ route('drill-down.index') }}"
                            class="group relative flex items-center gap-2.5 px-3 py-2 rounded-xl transition-all duration-200 text-xs sm:text-[13px] {{ request()->routeIs('drill-down.*') ? 'bg-white/15 text-white font-bold shadow-xs backdrop-blur-md border border-white/20' : 'text-blue-100/85 hover:text-white hover:bg-white/10 font-medium' }}">
                            <div class="w-7 h-7 rounded-lg flex items-center justify-center shrink-0 {{ request()->routeIs('drill-down.*') ? 'bg-white text-[#1d4ed8] shadow-xs' : 'bg-white/10 text-blue-200 group-hover:text-white group-hover:bg-white/20' }} transition-colors">
                                <i data-lucide="layers" class="w-4 h-4"></i>
                            </div>
                            <span class="whitespace-nowrap overflow-visible">Drill Down Anggaran</span>
                            @if(request()->routeIs('drill-down.*'))
                                <span class="w-1.5 h-1.5 rounded-full bg-white ml-auto shrink-0"></span>
                            @endif
                        </a>

                        <!-- 3. Dokumen DPA -->
                        <a href="{{ route('dpa.index') }}"
                            class="group relative flex items-center gap-2.5 px-3 py-2 rounded-xl transition-all duration-200 text-xs sm:text-[13px] {{ request()->routeIs('dpa.*') ? 'bg-white/15 text-white font-bold shadow-xs backdrop-blur-md border border-white/20' : 'text-blue-100/85 hover:text-white hover:bg-white/10 font-medium' }}">
                            <div class="w-7 h-7 rounded-lg flex items-center justify-center shrink-0 {{ request()->routeIs('dpa.*') ? 'bg-white text-[#1d4ed8] shadow-xs' : 'bg-white/10 text-blue-200 group-hover:text-white group-hover:bg-white/20' }} transition-colors">
                                <i data-lucide="file-text" class="w-4 h-4"></i>
                            </div>
                            <span class="whitespace-nowrap overflow-visible">Dokumen DPA</span>
                            @if(request()->routeIs('dpa.*'))
                                <span class="w-1.5 h-1.5 rounded-full bg-white ml-auto shrink-0"></span>
                            @endif
                        </a>

                        <!-- 4. MENU REALISASI (Superadmin & Operator) -->
                        @if($canEdit)
                        <div class="pt-3 pb-1 px-3 flex items-center justify-between text-[10px] font-black text-blue-200/70 uppercase tracking-widest">
                            <span>Menu Realisasi</span>
                            <span class="w-6 h-px bg-white/15"></span>
                        </div>

                        <a href="{{ route('anggaran-kas.index') }}"
                            class="group relative flex items-center gap-2.5 px-3 py-2 rounded-xl transition-all duration-200 text-xs sm:text-[13px] {{ request()->routeIs('anggaran-kas.*') ? 'bg-white/15 text-white font-bold shadow-xs backdrop-blur-md border border-white/20' : 'text-blue-100/85 hover:text-white hover:bg-white/10 font-medium' }}">
                            <div class="w-7 h-7 rounded-lg flex items-center justify-center shrink-0 {{ request()->routeIs('anggaran-kas.*') ? 'bg-white text-[#1d4ed8] shadow-xs' : 'bg-white/10 text-blue-200 group-hover:text-white group-hover:bg-white/20' }} transition-colors">
                                <i data-lucide="calendar-range" class="w-4 h-4"></i>
                            </div>
                            <span class="whitespace-nowrap overflow-visible">Anggaran Kas</span>
                            @if(request()->routeIs('anggaran-kas.*'))
                                <span class="w-1.5 h-1.5 rounded-full bg-white ml-auto shrink-0"></span>
                            @endif
                        </a>

                        <a href="{{ route('target-bulanan.index') }}"
                            class="group relative flex items-center gap-2.5 px-3 py-2 rounded-xl transition-all duration-200 text-xs sm:text-[13px] {{ request()->routeIs('target-bulanan.*') ? 'bg-white/15 text-white font-bold shadow-xs backdrop-blur-md border border-white/20' : 'text-blue-100/85 hover:text-white hover:bg-white/10 font-medium' }}">
                            <div class="w-7 h-7 rounded-lg flex items-center justify-center shrink-0 {{ request()->routeIs('target-bulanan.*') ? 'bg-white text-[#1d4ed8] shadow-xs' : 'bg-white/10 text-blue-200 group-hover:text-white group-hover:bg-white/20' }} transition-colors">
                                <i data-lucide="sliders" class="w-4 h-4"></i>
                            </div>
                            <span class="whitespace-nowrap overflow-visible">Target Bulanan</span>
                            @if(request()->routeIs('target-bulanan.*'))
                                <span class="w-1.5 h-1.5 rounded-full bg-white ml-auto shrink-0"></span>
                            @endif
                        </a>

                        <a href="{{ route('realisasi-keuangan.index') }}"
                            class="group relative flex items-center gap-2.5 px-3 py-2 rounded-xl transition-all duration-200 text-xs sm:text-[13px] {{ request()->routeIs('realisasi-keuangan.*') ? 'bg-white/15 text-white font-bold shadow-xs backdrop-blur-md border border-white/20' : 'text-blue-100/85 hover:text-white hover:bg-white/10 font-medium' }}">
                            <div class="w-7 h-7 rounded-lg flex items-center justify-center shrink-0 {{ request()->routeIs('realisasi-keuangan.*') ? 'bg-white text-[#1d4ed8] shadow-xs' : 'bg-white/10 text-blue-200 group-hover:text-white group-hover:bg-white/20' }} transition-colors">
                                <i data-lucide="receipt" class="w-4 h-4"></i>
                            </div>
                            <span class="whitespace-nowrap overflow-visible">Realisasi Keuangan</span>
                            @if(request()->routeIs('realisasi-keuangan.*'))
                                <span class="w-1.5 h-1.5 rounded-full bg-white ml-auto shrink-0"></span>
                            @endif
                        </a>

                        <a href="{{ route('realisasi-fisik.index') }}"
                            class="group relative flex items-center gap-2.5 px-3 py-2 rounded-xl transition-all duration-200 text-xs sm:text-[13px] {{ request()->routeIs('realisasi-fisik.*') ? 'bg-white/15 text-white font-bold shadow-xs backdrop-blur-md border border-white/20' : 'text-blue-100/85 hover:text-white hover:bg-white/10 font-medium' }}">
                            <div class="w-7 h-7 rounded-lg flex items-center justify-center shrink-0 {{ request()->routeIs('realisasi-fisik.*') ? 'bg-white text-[#1d4ed8] shadow-xs' : 'bg-white/10 text-blue-200 group-hover:text-white group-hover:bg-white/20' }} transition-colors">
                                <i data-lucide="check-circle" class="w-4 h-4"></i>
                            </div>
                            <span class="whitespace-nowrap overflow-visible">Realisasi Fisik</span>
                            @if(request()->routeIs('realisasi-fisik.*'))
                                <span class="w-1.5 h-1.5 rounded-full bg-white ml-auto shrink-0"></span>
                            @endif
                        </a>
                        @endif

                        <!-- 5. LAPORAN (Accordion Dropdown) -->
                        <div class="pt-3 pb-1 px-3 flex items-center justify-between text-[10px] font-black text-blue-200/70 uppercase tracking-widest">
                            <span>Laporan</span>
                            <span class="w-6 h-px bg-white/15"></span>
                        </div>

                        <button type="button" onclick="toggleSubmenu('submenu-laporan', 'chevron-laporan')"
                            class="w-full group relative flex items-center justify-between px-3 py-2 rounded-xl transition-all duration-200 text-xs sm:text-[13px] {{ request()->routeIs('laporan.*') ? 'bg-white/15 text-white font-bold shadow-xs backdrop-blur-md border border-white/20' : 'text-blue-100/85 hover:text-white hover:bg-white/10 font-medium' }}">
                            <div class="flex items-center gap-2.5">
                                <div class="w-7 h-7 rounded-lg flex items-center justify-center shrink-0 {{ request()->routeIs('laporan.*') ? 'bg-white text-[#1d4ed8] shadow-xs' : 'bg-white/10 text-blue-200 group-hover:text-white group-hover:bg-white/20' }} transition-colors">
                                    <i data-lucide="bar-chart-3" class="w-4 h-4"></i>
                                </div>
                                <span class="whitespace-nowrap">Laporan</span>
                            </div>
                            <i data-lucide="chevron-down" id="chevron-laporan" class="w-3.5 h-3.5 text-blue-200/80 transition-transform duration-200 {{ request()->routeIs('laporan.*') ? 'rotate-180' : '' }}"></i>
                        </button>
                        <div id="submenu-laporan" class="{{ request()->routeIs('laporan.*') ? '' : 'hidden' }} pl-9 pr-1 py-1 space-y-1">
                            <a href="{{ route('laporan.kurva-s') }}" class="flex items-center gap-2 px-2.5 py-1.5 rounded-lg text-xs {{ request()->routeIs('laporan.kurva-s') ? 'bg-white/20 text-white font-bold' : 'text-blue-100/80 hover:text-white hover:bg-white/10 font-medium' }}">
                                <span class="w-1.5 h-1.5 rounded-full {{ request()->routeIs('laporan.kurva-s') ? 'bg-white' : 'bg-blue-300/50' }}"></span>
                                <span>Grafik Kurva S</span>
                            </a>
                            <a href="{{ route('laporan.realisasi') }}" class="flex items-center gap-2 px-2.5 py-1.5 rounded-lg text-xs {{ request()->routeIs('laporan.realisasi') ? 'bg-white/20 text-white font-bold' : 'text-blue-100/80 hover:text-white hover:bg-white/10 font-medium' }}">
                                <span class="w-1.5 h-1.5 rounded-full {{ request()->routeIs('laporan.realisasi') ? 'bg-white' : 'bg-blue-300/50' }}"></span>
                                <span>Realisasi Anggaran</span>
                            </a>
                            <a href="{{ route('laporan.monitoring-rekening') }}" class="flex items-center gap-2 px-2.5 py-1.5 rounded-lg text-xs {{ request()->routeIs('laporan.monitoring-rekening') ? 'bg-white/20 text-white font-bold' : 'text-blue-100/80 hover:text-white hover:bg-white/10 font-medium' }}">
                                <span class="w-1.5 h-1.5 rounded-full {{ request()->routeIs('laporan.monitoring-rekening') ? 'bg-white' : 'bg-blue-300/50' }}"></span>
                                <span>Monitoring Rekening</span>
                            </a>
                            <a href="{{ route('laporan.anggaran') }}" class="flex items-center gap-2 px-2.5 py-1.5 rounded-lg text-xs {{ request()->routeIs('laporan.anggaran') ? 'bg-white/20 text-white font-bold' : 'text-blue-100/80 hover:text-white hover:bg-white/10 font-medium' }}">
                                <span class="w-1.5 h-1.5 rounded-full {{ request()->routeIs('laporan.anggaran') ? 'bg-white' : 'bg-blue-300/50' }}"></span>
                                <span>Target & Anggaran Kas</span>
                            </a>
                            <a href="{{ route('laporan.sub-kegiatan') }}" class="flex items-center gap-2 px-2.5 py-1.5 rounded-lg text-xs {{ request()->routeIs('laporan.sub-kegiatan') ? 'bg-white/20 text-white font-bold' : 'text-blue-100/80 hover:text-white hover:bg-white/10 font-medium' }}">
                                <span class="w-1.5 h-1.5 rounded-full {{ request()->routeIs('laporan.sub-kegiatan') ? 'bg-white' : 'bg-blue-300/50' }}"></span>
                                <span>Progres Sub Kegiatan</span>
                            </a>
                            <a href="{{ route('laporan.perbandingan-tahun') }}" class="flex items-center gap-2 px-2.5 py-1.5 rounded-lg text-xs {{ request()->routeIs('laporan.perbandingan-tahun') ? 'bg-white/20 text-white font-bold' : 'text-blue-100/80 hover:text-white hover:bg-white/10 font-medium' }}">
                                <span class="w-1.5 h-1.5 rounded-full {{ request()->routeIs('laporan.perbandingan-tahun') ? 'bg-white' : 'bg-blue-300/50' }}"></span>
                                <span>Perbandingan Antar Tahun</span>
                            </a>
                        </div>

                        <!-- 6. MASTER DATA (Superadmin Only) -->
                        @if($isSuper)
                        <div class="pt-3 pb-1 px-3 flex items-center justify-between text-[10px] font-black text-blue-200/70 uppercase tracking-widest">
                            <span>Master Data</span>
                            <span class="w-6 h-px bg-white/15"></span>
                        </div>

                        <button type="button" onclick="toggleSubmenu('submenu-master', 'chevron-master')"
                            class="w-full group relative flex items-center justify-between px-3 py-2 rounded-xl transition-all duration-200 text-xs sm:text-[13px] {{ request()->routeIs('dinas.*','program.*','kegiatan.*','sub-kegiatan.*','rekening.*') ? 'bg-white/15 text-white font-bold shadow-xs backdrop-blur-md border border-white/20' : 'text-blue-100/85 hover:text-white hover:bg-white/10 font-medium' }}">
                            <div class="flex items-center gap-2.5">
                                <div class="w-7 h-7 rounded-lg flex items-center justify-center shrink-0 {{ request()->routeIs('dinas.*','program.*','kegiatan.*','sub-kegiatan.*','rekening.*') ? 'bg-white text-[#1d4ed8] shadow-xs' : 'bg-white/10 text-blue-200 group-hover:text-white group-hover:bg-white/20' }} transition-colors">
                                    <i data-lucide="database" class="w-4 h-4"></i>
                                </div>
                                <span class="whitespace-nowrap">Master Data</span>
                            </div>
                            <i data-lucide="chevron-down" id="chevron-master" class="w-3.5 h-3.5 text-blue-200/80 transition-transform duration-200 {{ request()->routeIs('dinas.*','program.*','kegiatan.*','sub-kegiatan.*','rekening.*') ? 'rotate-180' : '' }}"></i>
                        </button>
                        <div id="submenu-master" class="{{ request()->routeIs('dinas.*','program.*','kegiatan.*','sub-kegiatan.*','rekening.*') ? '' : 'hidden' }} pl-9 pr-1 py-1 space-y-1">
                            <a href="{{ route('dinas.index') }}" class="flex items-center gap-2 px-2.5 py-1.5 rounded-lg text-xs {{ request()->routeIs('dinas.*') ? 'bg-white/20 text-white font-bold' : 'text-blue-100/80 hover:text-white hover:bg-white/10 font-medium' }}">
                                <span class="w-1.5 h-1.5 rounded-full {{ request()->routeIs('dinas.*') ? 'bg-white' : 'bg-blue-300/50' }}"></span>
                                <span>Profil SKPD</span>
                            </a>
                            <a href="{{ route('program.index') }}" class="flex items-center gap-2 px-2.5 py-1.5 rounded-lg text-xs {{ request()->routeIs('program.*') ? 'bg-white/20 text-white font-bold' : 'text-blue-100/80 hover:text-white hover:bg-white/10 font-medium' }}">
                                <span class="w-1.5 h-1.5 rounded-full {{ request()->routeIs('program.*') ? 'bg-white' : 'bg-blue-300/50' }}"></span>
                                <span>Program Kerja</span>
                            </a>
                            <a href="{{ route('kegiatan.index') }}" class="flex items-center gap-2 px-2.5 py-1.5 rounded-lg text-xs {{ request()->routeIs('kegiatan.*') ? 'bg-white/20 text-white font-bold' : 'text-blue-100/80 hover:text-white hover:bg-white/10 font-medium' }}">
                                <span class="w-1.5 h-1.5 rounded-full {{ request()->routeIs('kegiatan.*') ? 'bg-white' : 'bg-blue-300/50' }}"></span>
                                <span>Kegiatan</span>
                            </a>
                            <a href="{{ route('sub-kegiatan.index') }}" class="flex items-center gap-2 px-2.5 py-1.5 rounded-lg text-xs {{ request()->routeIs('sub-kegiatan.*') ? 'bg-white/20 text-white font-bold' : 'text-blue-100/80 hover:text-white hover:bg-white/10 font-medium' }}">
                                <span class="w-1.5 h-1.5 rounded-full {{ request()->routeIs('sub-kegiatan.*') ? 'bg-white' : 'bg-blue-300/50' }}"></span>
                                <span>Sub Kegiatan</span>
                            </a>
                            <a href="{{ route('rekening.index') }}" class="flex items-center gap-2 px-2.5 py-1.5 rounded-lg text-xs {{ request()->routeIs('rekening.*') ? 'bg-white/20 text-white font-bold' : 'text-blue-100/80 hover:text-white hover:bg-white/10 font-medium' }}">
                                <span class="w-1.5 h-1.5 rounded-full {{ request()->routeIs('rekening.*') ? 'bg-white' : 'bg-blue-300/50' }}"></span>
                                <span>Rekening Belanja</span>
                            </a>
                        </div>
                        @endif

                        <!-- 7. PENGATURAN & SISTEM (Superadmin) -->
                        @if($isSuper)
                            <div class="pt-3 pb-1 px-3 flex items-center justify-between text-[10px] font-black text-blue-200/70 uppercase tracking-widest">
                                <span>Pengaturan &amp; Sistem</span>
                                <span class="w-6 h-px bg-white/15"></span>
                            </div>

                            <button type="button" onclick="toggleSubmenu('submenu-pengaturan', 'chevron-pengaturan')"
                                class="w-full group relative flex items-center justify-between px-3 py-2 rounded-xl transition-all duration-200 text-xs sm:text-[13px] {{ request()->routeIs('tahun-anggaran.*','pengguna.*','audit-trail.*','backup.*') ? 'bg-white/15 text-white font-bold shadow-xs backdrop-blur-md border border-white/20' : 'text-blue-100/85 hover:text-white hover:bg-white/10 font-medium' }}">
                                <div class="flex items-center gap-2.5">
                                    <div class="w-7 h-7 rounded-lg flex items-center justify-center shrink-0 {{ request()->routeIs('tahun-anggaran.*','pengguna.*','audit-trail.*','backup.*') ? 'bg-white text-[#1d4ed8] shadow-xs' : 'bg-white/10 text-blue-200 group-hover:text-white group-hover:bg-white/20' }} transition-colors">
                                        <i data-lucide="settings" class="w-4 h-4"></i>
                                    </div>
                                    <span class="whitespace-nowrap">Pengaturan &amp; Sistem</span>
                                </div>
                                <i data-lucide="chevron-down" id="chevron-pengaturan" class="w-3.5 h-3.5 text-blue-200/80 transition-transform duration-200 {{ request()->routeIs('tahun-anggaran.*','pengguna.*','audit-trail.*','backup.*') ? 'rotate-180' : '' }}"></i>
                            </button>
                            <div id="submenu-pengaturan" class="{{ request()->routeIs('tahun-anggaran.*','pengguna.*','audit-trail.*','backup.*') ? '' : 'hidden' }} pl-9 pr-1 py-1 space-y-1">
                                <a href="{{ route('tahun-anggaran.index') }}" class="flex items-center gap-2 px-2.5 py-1.5 rounded-lg text-xs {{ request()->routeIs('tahun-anggaran.*') ? 'bg-white/20 text-white font-bold' : 'text-blue-100/80 hover:text-white hover:bg-white/10 font-medium' }}">
                                    <span class="w-1.5 h-1.5 rounded-full {{ request()->routeIs('tahun-anggaran.*') ? 'bg-white' : 'bg-blue-300/50' }}"></span>
                                    <span>Tahun Anggaran</span>
                                </a>
                                <a href="{{ route('pengguna.index') }}" class="flex items-center gap-2 px-2.5 py-1.5 rounded-lg text-xs {{ request()->routeIs('pengguna.*') ? 'bg-white/20 text-white font-bold' : 'text-blue-100/80 hover:text-white hover:bg-white/10 font-medium' }}">
                                    <span class="w-1.5 h-1.5 rounded-full {{ request()->routeIs('pengguna.*') ? 'bg-white' : 'bg-blue-300/50' }}"></span>
                                    <span>Manajemen Pengguna</span>
                                </a>
                                <a href="{{ route('audit-trail.index') }}" class="flex items-center gap-2 px-2.5 py-1.5 rounded-lg text-xs {{ request()->routeIs('audit-trail.*') ? 'bg-white/20 text-white font-bold' : 'text-blue-100/80 hover:text-white hover:bg-white/10 font-medium' }}">
                                    <span class="w-1.5 h-1.5 rounded-full {{ request()->routeIs('audit-trail.*') ? 'bg-white' : 'bg-blue-300/50' }}"></span>
                                    <span>Audit Trail</span>
                                </a>
                                <a href="{{ route('backup.index') }}" class="flex items-center gap-2 px-2.5 py-1.5 rounded-lg text-xs {{ request()->routeIs('backup.*') ? 'bg-white/20 text-white font-bold' : 'text-blue-100/80 hover:text-white hover:bg-white/10 font-medium' }}">
                                    <span class="w-1.5 h-1.5 rounded-full {{ request()->routeIs('backup.*') ? 'bg-white' : 'bg-blue-300/50' }}"></span>
                                    <span>Backup &amp; Restore</span>
                                </a>
                            </div>
                        @endif

                    </nav>

                </div>

                <!-- Bottom Widget: Realisasi Anggaran & Logout -->
                <div class="pt-2 shrink-0 space-y-2.5">
                    <div class="rounded-2xl bg-white/10 backdrop-blur-md border border-white/15 p-3 space-y-2.5 shadow-xs">
                        <div class="flex items-center justify-between">
                            <span class="text-[10px] font-black uppercase text-blue-200/90 tracking-wider flex items-center gap-1.5 pb-0.5">
                                <i data-lucide="bar-chart-3" class="w-3 h-3 text-blue-200"></i>
                                Realisasi Anggaran
                            </span>
                            <span class="text-[10px] font-bold px-1.5 py-0.5 rounded-md bg-white/15 text-white">TA {{ $tahunAktifNav?->tahun ?? date('Y') }}</span>
                        </div>

                        <!-- Serapan Kas -->
                        <div class="space-y-1">
                            <div class="flex justify-between items-center text-[11px] text-blue-100">
                                <span class="flex items-center gap-1.5 text-blue-200"><i data-lucide="wallet" class="w-3 h-3"></i> Serapan Kas</span>
                                <span class="font-black text-white">{{ $persenSerapan ?? $persenKeuangan ?? $sidebarPersenSerapan }}%</span>
                            </div>
                            <div class="w-full h-1.5 rounded-full bg-blue-950/50 overflow-hidden">
                                <div class="h-full rounded-full bg-white transition-all duration-500"
                                    style="width: {{ min(100, (float) ($persenSerapan ?? $persenKeuangan ?? $sidebarPersenSerapan)) }}%">
                                </div>
                            </div>
                        </div>

                        <!-- Fisik Aktual -->
                        <div class="space-y-1">
                            <div class="flex justify-between items-center text-[11px] text-blue-100">
                                <span class="flex items-center gap-1.5 text-amber-200"><i data-lucide="activity" class="w-3 h-3"></i> Fisik Aktual</span>
                                <span class="font-black text-amber-300">{{ number_format($avgRealisasiFisik ?? $sidebarAvgRealisasiFisik ?? 0, 1) }}%</span>
                            </div>
                            <div class="w-full h-1.5 rounded-full bg-blue-950/50 overflow-hidden">
                                <div class="h-full rounded-full bg-gradient-to-r from-amber-400 to-amber-300 transition-all duration-500"
                                    style="width: {{ min(100, (float) ($avgRealisasiFisik ?? $sidebarAvgRealisasiFisik ?? 0)) }}%">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Logout Button -->
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit"
                            class="w-full flex items-center justify-center gap-2 px-3 py-1.5 rounded-xl text-xs font-bold text-white/85 hover:text-white bg-white/5 hover:bg-rose-500/25 border border-white/10 hover:border-rose-400/30 transition-all duration-200 cursor-pointer group">
                            <i data-lucide="log-out" class="w-3.5 h-3.5 text-rose-300 group-hover:translate-x-0.5 transition-transform"></i>
                            <span>Keluar Sistem</span>
                        </button>
                    </form>
                </div>

            </aside>

            <!-- MAIN CONTENT AREA -->
            <main class="flex-1 px-3 sm:px-4 lg:px-5 pt-2 sm:pt-2.5 lg:pt-2.5 pb-4 sm:pb-5 overflow-y-auto custom-scrollbar bg-[#f8fafc]">

                <!-- Flash Alert Messages -->
                @if(session('success') || session('sukses'))
                    <div class="py-2 px-3 sm:px-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-900 flex items-center justify-between gap-3 text-xs font-semibold shadow-2xs transition-all mb-3">
                        <div class="flex items-center gap-2.5">
                            <i data-lucide="check-circle-2" class="w-4 h-4 text-emerald-600 shrink-0"></i>
                            <span>{{ session('success') ?? session('sukses') }}</span>
                        </div>
                        <button type="button" onclick="this.closest('div').remove()"
                            class="text-emerald-500 hover:text-emerald-800 transition p-1 rounded-md hover:bg-emerald-100/70 cursor-pointer shrink-0" title="Tutup">
                            <i data-lucide="x" class="w-3.5 h-3.5"></i>
                        </button>
                    </div>
                @endif

                @if(session('error'))
                    <div class="py-2 px-3 sm:px-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-900 flex items-center justify-between gap-3 text-xs font-semibold shadow-2xs transition-all mb-3">
                        <div class="flex items-center gap-2.5">
                            <i data-lucide="alert-circle" class="w-4 h-4 text-rose-600 shrink-0"></i>
                            <span>{{ session('error') }}</span>
                        </div>
                        <button type="button" onclick="this.closest('div').remove()"
                            class="text-rose-500 hover:text-rose-800 transition p-1 rounded-md hover:bg-rose-100/70 cursor-pointer shrink-0" title="Tutup">
                            <i data-lucide="x" class="w-3.5 h-3.5"></i>
                        </button>
                    </div>
                @endif

                @if(isset($errors) && $errors->any())
                    <div class="py-2 px-3 sm:px-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-900 text-xs font-semibold shadow-2xs transition-all mb-3">
                        <div class="flex items-center gap-2 mb-1 text-rose-700">
                            <i data-lucide="alert-octagon" class="w-4 h-4"></i>
                            <span class="font-bold">Terdapat beberapa kesalahan:</span>
                        </div>
                        <ul class="list-disc pl-5 space-y-0.5 text-rose-800 text-[11px] font-normal">
                            @foreach($errors->all() as $err)
                                <li>{{ $err }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <!-- KOP SURAT RESMI CETAK (Hanya Muncul Saat Print / PDF) -->
                <div id="kop-surat-cetak">
                    <div style="text-align: center; border-bottom: 3px double #000000; padding-bottom: 8px; margin-bottom: 10px;">
                        <h3 style="margin: 0; font-size: 13pt; font-weight: bold; text-transform: uppercase; letter-spacing: 0.5px;">PEMERINTAH PROVINSI KALIMANTAN BARAT</h3>
                        <h2 style="margin: 2px 0 4px 0; font-size: 15pt; font-weight: 800; text-transform: uppercase; letter-spacing: 1px;">DINAS KOMUNIKASI DAN INFORMATIKA PROVINSI KALIMANTAN BARAT</h2>
                        <p style="margin: 0; font-size: 8.5pt; line-height: 1.3;">Jl. Jenderal Ahmad Yani, Pontianak, Kalimantan Barat &bull; Telp. (0561) 734027 &bull; Kode Pos 78124</p>
                        <p style="margin: 0; font-size: 8pt; color: #333;">Pos-el: diskominfo@kalbarprov.go.id &bull; Laman: https://diskominfo.kalbarprov.go.id</p>
                    </div>
                    <div style="text-align: center; margin-bottom: 12px;">
                        <h4 style="margin: 0; font-size: 11pt; font-weight: bold; text-decoration: underline; text-transform: uppercase;">
                            @yield('judul-laporan-cetak', 'LAPORAN PENGENDALIAN DAN REALISASI ANGGARAN (SIPA)')
                        </h4>
                        <div style="font-size: 9pt; margin-top: 2px; font-weight: 600;">
                            PROGRAM PENGELOLAAN APLIKASI INFORMATIKA (2.16.03) &mdash; TAHUN ANGGARAN {{ $tahunAktifNav?->tahun ?? date('Y') }}
                        </div>
                    </div>
                </div>

                @yield('konten')
                @yield('content')

                <!-- LEMBAR PENGESAHAN CETAK RESMI (Hanya Muncul Saat Print / PDF) -->
                <div id="lembar-pengesahan-cetak">
                    @include('components.lembar-pengesahan')
                </div>
            </main>

        </div>

    </div>

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        lucide.createIcons();

        // Toggle User Dropdown Panel
        function toggleUserMenu() {
            const panel = document.getElementById('userDropdownPanel');
            if (panel) panel.classList.toggle('hidden');
        }

        // Toggle Mobile Sidebar Drawer
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebarNav');
            const overlay = document.getElementById('sidebarOverlay');
            if (sidebar) sidebar.classList.toggle('-translate-x-full');
            if (overlay) overlay.classList.toggle('hidden');
        }

        // Toggle Collapsible Submenu
        function toggleSubmenu(id, chevronId) {
            const menu = document.getElementById(id);
            const chevron = document.getElementById(chevronId);
            if (menu) {
                menu.classList.toggle('hidden');
            }
            if (chevron) {
                chevron.classList.toggle('rotate-180');
            }
        }

        // Close Dropdown when clicking outside
        window.addEventListener('click', function (e) {
            const dropdown = document.getElementById('userMenuDropdown');
            const panel = document.getElementById('userDropdownPanel');
            if (dropdown && !dropdown.contains(e.target) && panel && !panel.classList.contains('hidden')) {
                panel.classList.add('hidden');
            }
        });

        // PRESERVASI POSISI SCROLL SIDEBAR
        (function () {
            const nav = document.getElementById('sidebarMenuNav') || document.querySelector('#sidebarNav nav');
            if (!nav) return;

            function saveSidebarScroll() {
                try {
                    sessionStorage.setItem('sipa_sidebar_scroll_pos', nav.scrollTop);
                } catch (e) { }
            }

            nav.addEventListener('scroll', saveSidebarScroll, { passive: true });

            nav.querySelectorAll('a').forEach(function (link) {
                link.addEventListener('click', function () {
                    saveSidebarScroll();
                });
            });

            window.addEventListener('beforeunload', saveSidebarScroll);

            function restoreSidebarScroll() {
                try {
                    const savedPos = sessionStorage.getItem('sipa_sidebar_scroll_pos');
                    if (savedPos !== null) {
                        nav.scrollTop = parseInt(savedPos, 10);
                    }

                    const activeItem = nav.querySelector('a.bg-white\\/15, a[class*="bg-white/15"], a.active');
                    if (activeItem) {
                        const navRect = nav.getBoundingClientRect();
                        const itemRect = activeItem.getBoundingClientRect();
                        if (itemRect.top < navRect.top || itemRect.bottom > navRect.bottom) {
                            activeItem.scrollIntoView({ block: 'nearest', behavior: 'auto' });
                        }
                    }
                } catch (e) { }
            }

            restoreSidebarScroll();

            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', restoreSidebarScroll);
            } else {
                requestAnimationFrame(restoreSidebarScroll);
                setTimeout(restoreSidebarScroll, 50);
            }
        })();
    </script>
    @stack('scripts')
    @stack('skrip-tambahan')
</body>

</html>
