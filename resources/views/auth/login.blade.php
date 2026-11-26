<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk ke Sistem - SIPA ANGGARAN</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo_icon1.png') }}">

    <!-- Google Fonts: Plus Jakarta Sans & JetBrains Mono -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,400;1,600&family=JetBrains+Mono:wght@400;500;600&display=swap"
        rel="stylesheet">

    <!-- Tailwind CSS CDN & Lucide Icons -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', '-apple-system', 'BlinkMacSystemFont', '"Segoe UI"', 'Roboto', 'sans-serif'],
                        mono: ['"JetBrains Mono"', 'monospace'],
                    },
                    colors: {
                        brand: {
                            50: '#eff6ff',
                            100: '#dbeafe',
                            200: '#bfdbfe',
                            300: '#93c5fd',
                            400: '#60a5fa',
                            500: '#3b82f6',
                            600: '#2563eb',
                            700: '#1d4ed8',
                            800: '#1e40af',
                            900: '#1e3a8a',
                            950: '#172554',
                        }
                    }
                }
            }
        }
    </script>

    <style>
        *,
        *::before,
        *::after,
        html,
        body {
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif !important;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }

        html,
        body {
            height: 100%;
            margin: 0;
            padding: 0;
        }

        @keyframes float-slow {

            0%,
            100% {
                transform: translateY(0px) rotate(0deg);
            }

            50% {
                transform: translateY(-10px) rotate(2deg);
            }
        }

        .animate-float {
            animation: float-slow 7s ease-in-out infinite;
        }

        @keyframes pulse-soft {

            0%,
            100% {
                opacity: 0.25;
                transform: scale(1);
            }

            50% {
                opacity: 0.4;
                transform: scale(1.08);
            }
        }

        .animate-pulse-soft {
            animation: pulse-soft 8s ease-in-out infinite;
        }

        @keyframes wave-sway-1 {

            0%,
            100% {
                transform: translateY(0px) scaleX(1);
            }

            50% {
                transform: translateY(-16px) scaleX(1.08);
            }
        }

        @keyframes wave-sway-2 {

            0%,
            100% {
                transform: translateY(0px) scaleX(1);
            }

            50% {
                transform: translateY(18px) scaleX(0.92);
            }
        }

        @keyframes wave-sway-3 {

            0%,
            100% {
                transform: translateY(0px) scaleX(1);
            }

            50% {
                transform: translateY(-8px) scaleX(1.03);
            }
        }

        .animate-wave-1 {
            animation: wave-sway-1 7s ease-in-out infinite;
            transform-origin: 100% 50%;
        }

        .animate-wave-2 {
            animation: wave-sway-2 5.5s ease-in-out infinite;
            transform-origin: 100% 50%;
        }

        .animate-wave-3 {
            animation: wave-sway-3 9s ease-in-out infinite;
            transform-origin: 100% 50%;
        }
    </style>
</head>

<body class="min-h-screen bg-slate-900 selection:bg-blue-600 selection:text-white antialiased">

    <div class="w-full min-h-screen md:h-screen flex flex-col md:flex-row relative overflow-hidden bg-white">

        <!-- PANEL KIRI (BRANDING & LOGO & DEKORASI GELOMBANG) -->
        <div
            class="relative md:w-[48%] lg:w-[45%] bg-gradient-to-br from-blue-700 via-blue-600 to-indigo-900 text-white flex flex-col justify-between p-6 md:p-10 lg:p-12 overflow-hidden z-10 shrink-0">

            <!-- Glowing decorative background blobs -->
            <div
                class="absolute -top-24 -left-24 w-80 h-80 rounded-full bg-cyan-400/20 blur-3xl pointer-events-none animate-pulse-soft">
            </div>
            <div class="absolute top-1/2 -right-20 w-72 h-72 rounded-full bg-blue-400/20 blur-2xl pointer-events-none">
            </div>
            <div
                class="absolute -bottom-20 -left-10 w-72 h-72 rounded-full bg-indigo-500/30 blur-3xl pointer-events-none">
            </div>

            <!-- Top Tagline / Header -->
            <div class="relative z-10 flex items-center justify-between md:pr-16 lg:pr-24">
                <div
                    class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-white/10 backdrop-blur-md border border-white/20 text-[11px] font-semibold text-blue-100 shadow-sm">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                    <span>Sistem Pengendalian Anggaran</span>
                </div>
                <span class="text-[11px] font-medium text-blue-200/80 whitespace-nowrap">v1.0 &bull; 2026</span>
            </div>

            <!-- Main Center Content: Logo, App Name, Description -->
            <div
                class="relative z-10 text-center my-auto py-5 space-y-4 flex flex-col items-center justify-center w-full md:pr-14 lg:pr-20">

                <p class="text-blue-100 text-xs md:text-sm font-semibold tracking-wide">
                    Selamat Datang di Portal
                </p>

                <!-- Official Logo in Circular Card -->
                <div class="relative flex items-center justify-center animate-float">
                    <div
                        class="absolute inset-0 rounded-full bg-gradient-to-r from-blue-400 via-cyan-300 to-indigo-400 blur-xl opacity-70 scale-105">
                    </div>
                    <div
                        class="relative w-32 h-32 sm:w-36 sm:h-36 md:w-40 md:h-40 rounded-full bg-white p-6 sm:p-7 shadow-xl ring-4 ring-white/50 flex items-center justify-center mx-auto overflow-hidden">
                        <img src="{{ asset('images/logo_icon1.png') }}" alt="Logo Resmi SIPA Anggaran"
                            class="w-[78%] h-[78%] object-contain hover:scale-105 transition-transform duration-300 drop-shadow-sm">
                    </div>
                </div>

                <!-- Title & App Description -->
                <div>
                    <h1 class="text-2xl md:text-3xl font-extrabold tracking-tight text-white drop-shadow-md">
                        SIPA ANGGARAN
                    </h1>
                    <p class="text-[11px] md:text-xs font-semibold text-blue-100 mt-1 max-w-sm mx-auto leading-relaxed">
                        Sistem Informasi Pengendalian &amp; Pengelolaan Anggaran
                    </p>
                </div>

                <div class="flex items-center justify-center gap-2">
                    <div class="h-0.5 w-7 bg-blue-300/40 rounded-full"></div>
                    <i data-lucide="sparkles" class="w-3.5 h-3.5 text-blue-200"></i>
                    <div class="h-0.5 w-7 bg-blue-300/40 rounded-full"></div>
                </div>

                <p class="text-[11px] md:text-xs text-blue-100/90 leading-relaxed max-w-sm mx-auto font-normal">
                    Pusat pemantauan alokasi DPA, serapan anggaran kas bulanan, dan evaluasi kinerja belanja SKPD yang
                    akuntabel.
                </p>
            </div>

            <!-- Bottom Left Footer Info -->
            <div
                class="relative z-10 pt-3 border-t border-white/15 flex flex-col md:flex-row items-start md:items-center justify-between text-[10px] text-blue-200/90 gap-1 md:pr-16 lg:pr-24">
                <div class="flex items-center gap-1.5 font-medium">
                    <i data-lucide="landmark" class="w-3 h-3 text-blue-300 shrink-0"></i>
                    <span>Dinas Komunikasi dan Informatika</span>
                </div>
                <div class="font-semibold text-blue-100 whitespace-nowrap pl-4 md:pl-0">
                    Prov. Kalimantan Barat
                </div>
            </div>

            <!-- DEKORASI GELOMBANG MULTI-LAYER DESKTOP -->
            <svg class="hidden md:block absolute -right-[1px] top-0 h-full w-20 lg:w-28 z-20 pointer-events-none overflow-visible"
                viewBox="0 0 100 1000" preserveAspectRatio="none">
                <path class="animate-wave-1"
                    d="M20,-50 C65,70 5,190 55,320 C105,450 15,580 60,700 C105,820 15,920 40,1050 L100,1050 L100,-50 Z"
                    fill="#93c5fd" opacity="0.32"></path>
                <path class="animate-wave-2"
                    d="M45,-50 C15,90 80,220 40,350 C0,480 85,610 45,740 C10,860 75,950 55,1050 L100,1050 L100,-50 Z"
                    fill="#60a5fa" opacity="0.45"></path>
                <path class="animate-wave-3"
                    d="M70,-50 C40,70 95,190 65,310 C35,430 90,540 60,660 C30,770 85,880 60,960 C50,990 70,1050 70,1050 L100,1050 L100,-50 Z"
                    fill="#ffffff"></path>
            </svg>

            <!-- DEKORASI GELOMBANG UNTUK MOBILE SCREEN -->
            <svg class="md:hidden absolute -bottom-[1px] left-0 w-full h-12 z-20 pointer-events-none"
                viewBox="0 0 500 80" preserveAspectRatio="none">
                <path d="M0,25 C120,60 180,10 300,45 C380,70 430,25 500,40 L500,80 L0,80 Z" fill="#93c5fd"
                    opacity="0.3"></path>
                <path d="M0,45 C100,20 200,60 320,30 C400,60 450,35 500,50 L500,80 L0,80 Z" fill="#60a5fa"
                    opacity="0.45"></path>
                <path d="M0,55 C120,35 220,70 330,45 C410,25 460,60 500,55 L500,80 L0,80 Z" fill="#ffffff"></path>
            </svg>
        </div>

        <!-- PANEL KANAN (FORM LOGIN) -->
        <div
            class="flex-1 flex flex-col justify-center items-center px-6 py-8 sm:px-10 md:px-12 lg:px-16 bg-white relative z-10 overflow-y-auto">

            <div class="max-w-md w-full mx-auto">

                <div class="mb-5">
                    <div
                        class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-blue-50 text-blue-700 text-[11px] font-bold border border-blue-200/80 mb-2 shadow-xs">
                        <i data-lucide="shield-check" class="w-3.5 h-3.5 text-blue-600"></i>
                        <span>Autentikasi Pengguna Resmi</span>
                    </div>
                    <h2 class="text-xl md:text-2xl font-extrabold text-slate-800 tracking-tight">
                        Masuk ke Akun Anda
                    </h2>
                    <p class="text-xs text-slate-500 mt-1">
                        Silakan masukkan username dan kata sandi Anda untuk mengakses dashboard sistem.
                    </p>
                </div>

                <!-- Alert Error Notifikasi -->
                @if (isset($errors) && $errors->any())
                    <div
                        class="mb-4 p-3 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-xs flex items-start gap-2.5 shadow-xs">
                        <i data-lucide="alert-circle" class="w-4 h-4 shrink-0 text-rose-500 mt-0.5"></i>
                        <div class="space-y-0.5 font-medium">
                            @foreach ($errors->all() as $error)
                                <p>{{ $error }}</p>
                            @endforeach
                        </div>
                    </div>
                @endif

                @if (session('info'))
                    <div
                        class="mb-4 p-3 rounded-xl bg-blue-50 border border-blue-200 text-blue-700 text-xs flex items-center gap-2.5 shadow-xs">
                        <i data-lucide="info" class="w-4 h-4 shrink-0 text-blue-500"></i>
                        <span class="font-medium">{{ session('info') }}</span>
                    </div>
                @endif

                <!-- Form Login Utama (Rute & Parameter Asli Final) -->
                <form action="{{ route('login.proses') }}" method="POST" class="space-y-3.5" autocomplete="off"
                    id="formLogin">
                    @csrf

                    <!-- Input: Username -->
                    <div>
                        <label for="username"
                            class="text-xs font-semibold text-slate-700 mb-1.5 flex items-center gap-1.5">
                            <i data-lucide="user" class="w-3.5 h-3.5 text-slate-400"></i>
                            <span>Username</span>
                        </label>
                        <div class="relative">
                            <input type="text" name="username" id="username" value="{{ old('username', 'superadmin') }}"
                                required autofocus placeholder="Masukkan username Anda"
                                class="w-full pl-3.5 pr-10 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs sm:text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-600 focus:bg-white transition-all shadow-xs">
                            <div
                                class="absolute inset-y-0 right-0 pr-3.5 flex items-center pointer-events-none text-slate-400">
                                <i data-lucide="at-sign" class="w-3.5 h-3.5"></i>
                            </div>
                        </div>
                    </div>

                    <!-- Input: Kata Sandi -->
                    <div>
                        <div class="flex items-center justify-between mb-1.5">
                            <label for="password"
                                class="text-xs font-semibold text-slate-700 flex items-center gap-1.5">
                                <i data-lucide="lock" class="w-3.5 h-3.5 text-slate-400"></i>
                                <span>Kata Sandi</span>
                            </label>
                        </div>
                        <div class="relative">
                            <input type="password" name="password" id="password" required
                                placeholder="Masukkan kata sandi Anda"
                                class="w-full pl-3.5 pr-10 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs sm:text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-600 focus:bg-white transition-all shadow-xs">
                            <!-- Tombol Reveal Password -->
                            <button type="button" onclick="togglePasswordVisibility()"
                                class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-slate-600 transition cursor-pointer"
                                title="Tampilkan / Sembunyikan Sandi">
                                <i data-lucide="eye" id="eyeIcon" class="w-3.5 h-3.5"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Opsi Tambahan -->
                    <div class="flex items-center justify-between pt-0.5">
                        <label class="flex items-center gap-2 cursor-pointer group">
                            <input type="checkbox" name="remember" id="remember"
                                class="w-3.5 h-3.5 rounded border-slate-300 text-blue-600 focus:ring-blue-500 cursor-pointer">
                            <span class="text-xs font-medium text-slate-600 group-hover:text-slate-800 transition">
                                Ingat saya di perangkat ini
                            </span>
                        </label>
                        <span class="text-xs text-blue-600 hover:underline cursor-pointer font-medium"
                            onclick="alert('Jika lupa kata sandi, silakan hubungi Administrator Sistem.')">
                            Bantuan Akun?
                        </span>
                    </div>

                    <!-- Tombol Masuk Utama -->
                    <button type="submit"
                        class="w-full py-2.5 px-5 bg-gradient-to-r from-blue-600 via-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white text-xs sm:text-sm font-bold rounded-xl shadow-md shadow-blue-600/30 hover:shadow-blue-600/40 hover:-translate-y-0.5 active:translate-y-0 transition-all duration-150 flex items-center justify-center gap-2 group cursor-pointer">
                        <span>Masuk ke Dasbor Sistem</span>
                        <i data-lucide="arrow-right"
                            class="w-3.5 h-3.5 group-hover:translate-x-1 transition-transform"></i>
                    </button>
                </form>

                <!-- Helper Cepat untuk Demo / Percobaan -->
                <div class="mt-4 p-2.5 rounded-xl bg-slate-50 border border-slate-200/80 text-[11px] text-slate-600">
                    <p class="font-bold text-slate-700 mb-1 flex items-center gap-1.5">
                        <i data-lucide="key-round" class="w-3 h-3 text-blue-600"></i>
                        <span>Akun Default Sistem:</span>
                    </p>
                    <div class="flex items-center gap-1.5 flex-wrap">
                        <button type="button" onclick="isiAkun('superadmin', 'Sipa@2026')"
                            class="px-2 py-0.5 rounded-md bg-white border border-slate-200 text-slate-700 hover:border-blue-400 font-semibold transition cursor-pointer">
                            Superadmin
                        </button>
                        <button type="button" onclick="isiAkun('operator_aptika', 'Operator@2026')"
                            class="px-2 py-0.5 rounded-md bg-white border border-slate-200 text-slate-700 hover:border-blue-400 font-semibold transition cursor-pointer">
                            Operator
                        </button>
                        <button type="button" onclick="isiAkun('kepala_dinas', 'Kadis@2026')"
                            class="px-2 py-0.5 rounded-md bg-white border border-slate-200 text-slate-700 hover:border-blue-400 font-semibold transition cursor-pointer">
                            Viewer
                        </button>
                    </div>
                </div>

                <!-- Footer Keamanan Sistem -->
                <div class="mt-5 pt-3 border-t border-slate-100">
                    <p class="text-[11px] text-slate-400 text-center flex items-center justify-center gap-1.5 m-0">
                        <i data-lucide="lock" class="w-3.5 h-3.5 text-slate-400"></i>
                        <span>Koneksi terenkripsi &amp; data terlindungi protokol keamanan daerah</span>
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Script Interaktif -->
    <script>
        lucide.createIcons();

        function togglePasswordVisibility() {
            const passInput = document.getElementById('password');
            const eyeIcon = document.getElementById('eyeIcon');

            if (passInput.type === 'password') {
                passInput.type = 'text';
                eyeIcon.setAttribute('data-lucide', 'eye-off');
            } else {
                passInput.type = 'password';
                eyeIcon.setAttribute('data-lucide', 'eye');
            }
            lucide.createIcons();
        }

        function isiAkun(usr, pass) {
            document.getElementById('username').value = usr;
            document.getElementById('password').value = pass;
        }
    </script>
</body>

</html>