<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'BAF Kalimantan Barat • Layanan & Operasional Pembiayaan')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            background-color: #F4F7FB;
            color: #0F172A;
            font-family: ui-sans-serif, system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
        }
        .font-editorial {
            font-family: Georgia, Cambria, "Times New Roman", Times, serif;
        }
    </style>
</head>
<body class="min-h-screen flex flex-col">
    <!-- Top Bar Biru Tua BAF -->
    <div class="bg-[#072752] text-slate-200 text-xs border-b border-[#0B3B78]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 py-2 flex flex-wrap items-center justify-between gap-2">
            <span>Cabang &amp; Area: Pontianak • Singkawang • Sambas • Sanggau • Sandai / Ketapang</span>
            <span class="text-[#FCD34D] font-medium">Visionary • Reliable • Accessible</span>
        </div>
    </div>

    <!-- Header Utama -->
    <header class="bg-white/95 backdrop-blur border-b-2 border-[#0B3B78] sticky top-0 z-30 shadow-xs">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 py-3 flex flex-wrap items-center justify-between gap-4">
            <a href="{{ route('public.home') }}" class="flex items-center gap-3.5">
                <div class="bg-white px-2.5 py-1.5 rounded-lg border border-slate-200 flex items-center justify-center">
                    <img
                        src="{{ asset('images/baf-logo.jpg') }}"
                        alt="Logo PT Bussan Auto Finance"
                        class="h-14 sm:h-16 w-auto max-w-[230px] object-contain"
                        onerror="this.style.display='none'; this.nextElementSibling.classList.remove('hidden');"
                    >
                    <span class="hidden font-editorial text-2xl font-bold tracking-tight text-[#0B3B78]">BAF</span>
                </div>
                <div class="border-l border-slate-300 pl-3.5">
                    <div class="text-xs uppercase tracking-[0.16em] text-[#0B3B78] font-bold">Kalimantan Barat</div>
                    <div class="text-[11px] text-slate-500">Lead, Survei &amp; Tracking Pembiayaan</div>
                </div>
            </a>

            <nav class="flex items-center gap-2 sm:gap-3 text-sm">
                <a href="{{ route('public.home') }}#form-pengajuan" class="px-3.5 py-2 rounded-lg text-slate-700 hover:text-[#0B3B78] hover:bg-blue-50/70 font-medium transition">
                    Ajukan Pembiayaan
                </a>
                <a href="{{ route('public.track') }}" class="px-3.5 py-2 rounded-lg text-slate-700 hover:text-[#0B3B78] hover:bg-blue-50/70 font-medium transition">
                    Cek Status
                </a>

                @auth
                    <a href="{{ route('dashboard.index') }}" class="px-4 py-2 rounded-lg bg-[#0B3B78] hover:bg-[#072752] text-white text-xs uppercase tracking-wider font-semibold transition">
                        Workspace ({{ auth()->user()->role === 'supervisor' ? 'Supervisor' : 'AO' }})
                    </a>
                    <form action="{{ route('logout') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="px-3 py-2 rounded-lg border border-slate-300 hover:border-[#0B3B78] text-xs text-slate-700 cursor-pointer transition">
                            Keluar
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="px-4 py-2 rounded-lg bg-[#F5B800] hover:bg-[#E0A800] text-[#072752] text-xs uppercase tracking-wider font-bold transition">
                        Masuk Petugas
                    </a>
                @endauth
            </nav>
        </div>
    </header>

    <main class="flex-1">
        @if (session('success'))
            <div class="max-w-7xl mx-auto px-4 sm:px-6 pt-5">
                <div class="border-l-4 border-emerald-600 bg-white border border-slate-200 px-4 py-3 rounded-r-lg text-sm text-slate-800 shadow-2xs">
                    {{ session('success') }}
                </div>
            </div>
        @endif

        @if (session('error'))
            <div class="max-w-7xl mx-auto px-4 sm:px-6 pt-5">
                <div class="border-l-4 border-red-600 bg-white border border-slate-200 px-4 py-3 rounded-r-lg text-sm text-red-900 shadow-2xs">
                    {{ session('error') }}
                </div>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="border-t border-slate-200 bg-[#072752] text-slate-300 py-6 text-xs">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 flex flex-col sm:flex-row items-center justify-between gap-2">
            <div>Sistem Manajemen Lead, Survei &amp; Verifikasi Pembiayaan • Simulasi Portofolio Laravel</div>
            <div class="font-mono text-[11px] text-[#FCD34D]">API v1: /api/v1/areas/kalbar &amp; /api/v1/applications/track</div>
        </div>
    </footer>
</body>
</html>
