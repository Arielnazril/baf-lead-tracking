<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'BAF Kalimantan Barat • Layanan & Operasional Pembiayaan')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            background-color: #F6F5F1;
            color: #18181B;
            font-family: ui-sans-serif, system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
        }
        .font-editorial {
            font-family: Georgia, Cambria, "Times New Roman", Times, serif;
        }
    </style>
</head>
<body class="min-h-screen flex flex-col">
    <div class="bg-zinc-900 text-zinc-200 text-xs border-b border-zinc-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 py-2 flex flex-wrap items-center justify-between gap-2">
            <span>Wilayah Layanan: Pontianak • Singkawang • Sambas • Sanggau • Sandai / Ketapang</span>
            <span class="text-zinc-400">Alur Layanan: Pengajuan → Verifikasi & Survei Lapangan → Analisis Kredit</span>
        </div>
    </div>

    <header class="bg-[#F6F5F1]/95 backdrop-blur border-b border-stone-300 sticky top-0 z-30">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 py-4 flex flex-wrap items-center justify-between gap-4">
            <a href="{{ route('public.home') }}" class="flex items-baseline gap-3">
                <span class="font-editorial text-2xl font-bold tracking-tight text-zinc-900">BAF</span>
                <span class="h-4 w-[1px] bg-stone-400"></span>
                <span class="text-xs uppercase tracking-[0.18em] text-stone-600 font-semibold">Kalimantan Barat</span>
            </a>

            <nav class="flex items-center gap-2 sm:gap-3 text-sm">
                <a href="{{ route('public.home') }}#form-pengajuan" class="px-3.5 py-2 text-zinc-700 hover:text-zinc-950 font-medium">
                    Ajukan Pembiayaan
                </a>
                <a href="{{ route('public.track') }}" class="px-3.5 py-2 text-zinc-700 hover:text-zinc-950 font-medium">
                    Cek Status
                </a>

                @auth
                    <a href="{{ route('dashboard.index') }}" class="px-4 py-2 bg-zinc-900 hover:bg-zinc-800 text-white text-xs uppercase tracking-wider font-semibold">
                        Workspace ({{ auth()->user()->role === 'supervisor' ? 'Supervisor' : 'AO' }})
                    </a>
                    <form action="{{ route('logout') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="px-3 py-2 border border-stone-300 hover:border-zinc-900 text-xs text-zinc-700 cursor-pointer">
                            Keluar
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="px-4 py-2 border border-zinc-900 text-zinc-900 hover:bg-zinc-900 hover:text-white transition text-xs uppercase tracking-wider font-semibold">
                        Masuk Petugas
                    </a>
                @endauth
            </nav>
        </div>
    </header>

    <main class="flex-1">
        @if (session('success'))
            <div class="max-w-7xl mx-auto px-4 sm:px-6 pt-5">
                <div class="border-l-4 border-emerald-700 bg-white border border-stone-200 px-4 py-3 text-sm text-zinc-800">
                    {{ session('success') }}
                </div>
            </div>
        @endif

        @if (session('error'))
            <div class="max-w-7xl mx-auto px-4 sm:px-6 pt-5">
                <div class="border-l-4 border-red-700 bg-white border border-stone-200 px-4 py-3 text-sm text-red-900">
                    {{ session('error') }}
                </div>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="border-t border-stone-300 bg-white py-6 text-xs text-stone-600">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 flex flex-col sm:flex-row items-center justify-between gap-2">
            <div>Sistem Manajemen Lead, Survei & Verifikasi Pembiayaan • Laravel Backend Portfolio</div>
            <div class="font-mono text-[11px] text-stone-500">API v1: /api/v1/areas/kalbar &amp; /api/v1/applications/track</div>
        </div>
    </footer>
</body>
</html>
