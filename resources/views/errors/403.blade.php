<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Akses Ditolak (403) &mdash; SIPA ANGGARAN</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo_icon1.png') }}">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        * { font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif !important; }
        body { 
            background: #f8fafc; 
            display: flex; 
            align-items: center; 
            justify-content: center; 
            min-height: 100vh;
            margin: 0;
            padding: 1.5rem;
        }
        .kotak-error {
            background: #ffffff; 
            border-radius: 24px; 
            padding: 3rem 2.5rem;
            text-align: center; 
            max-width: 460px; 
            width: 100%;
            border: 1px solid #e2e8f0;
            box-shadow: 0 20px 45px -10px rgba(15, 23, 42, 0.08);
        }
        .ikon-error {
            width: 80px; 
            height: 80px;
            background: #fef2f2; 
            border-radius: 20px;
            display: flex; 
            align-items: center; 
            justify-content: center;
            margin: 0 auto 1.5rem;
            font-size: 2.4rem; 
            color: #dc2626;
            border: 1px solid #fee2e2;
        }
        .kode-error { font-size: 3.5rem; font-weight: 800; color: #dc2626; line-height: 1; letter-spacing: -0.03em; }
        .judul-error { font-size: 1.25rem; font-weight: 800; color: #0f172a; margin: 0.75rem 0 0.5rem; }
        .pesan-error { font-size: 0.865rem; color: #64748b; line-height: 1.5; margin-bottom: 2rem; font-weight: 500; }
        .btn-sipa {
            border-radius: 11px;
            font-weight: 600;
            font-size: 0.84rem;
            padding: 0.52rem 1.25rem;
            transition: all 0.18s ease;
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
        }
        .btn-primary-sipa {
            background-color: #1d4ed8;
            border: 1px solid #1d4ed8;
            color: #ffffff;
            box-shadow: 0 1px 3px rgba(29, 78, 216, 0.25);
        }
        .btn-primary-sipa:hover {
            background-color: #1e40af;
            color: #ffffff;
            transform: translateY(-1px);
        }
        .btn-outline-sipa {
            border: 1.5px solid #cbd5e1;
            color: #475569;
            background: #ffffff;
        }
        .btn-outline-sipa:hover {
            background-color: #f1f5f9;
            border-color: #94a3b8;
            color: #0f172a;
            transform: translateY(-1px);
        }
    </style>
</head>
<body>
    <div class="kotak-error">
        <div class="ikon-error"><i class="bi bi-shield-x"></i></div>
        <div class="kode-error">403</div>
        <div class="judul-error">Akses Ditolak</div>
        <p class="pesan-error">
            {{ $pesan ?? 'Anda tidak memiliki hak akses untuk membuka halaman ini. Silakan hubungi Superadmin jika Anda memerlukan izin lebih lanjut.' }}
        </p>
        <div class="d-flex align-items-center justify-content-center gap-2">
            <a href="{{ url()->previous() !== url()->current() ? url()->previous() : route('dasbor') }}"
               class="btn-sipa btn-outline-sipa text-decoration-none">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
            <a href="{{ route('dasbor') }}" class="btn-sipa btn-primary-sipa text-decoration-none">
                <i class="bi bi-house"></i> Dasbor
            </a>
        </div>
    </div>
</body>
</html>
