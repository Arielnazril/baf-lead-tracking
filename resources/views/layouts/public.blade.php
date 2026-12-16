<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'BAF Pontianak • Layanan Pembiayaan & Lead Tracking')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: 'Segoe UI', system-ui, -apple-system, sans-serif; }
    </style>
</head>
<body class="bg-slate-950 text-slate-100 min-h-screen flex flex-col">
    <header class="bg-slate-950/90 backdrop-blur-md border-b border-amber-400/20 sticky top-0 z-40">
        <div class="max-w-6xl mx-auto px-4 py-3.5 flex flex-wrap items-center justify-between gap-3">
            <a href="{{ route('public.home') }}" class="flex items-center gap-3 group">
                <div class="h-11 w-11 rounded-2xl bg-gradient-to-br from-amber-300 via-amber-400 to-amber-600 text-slate-950 font-black text-base flex items-center justify-center shadow-lg shadow-amber-500/20 group-hover:scale-105 transition">
                    BAF
                </div>
                <div>
                    <div class="font-extrabold text-base tracking-wide text-white flex items-center gap-2">
                        <span>BAF PONTIANAK</span>
                        <span class="text-[10px] font-semibold px-2 py-0.5 rounded-full bg-amber-400/15 text-amber-300 border border-amber-400/30">
                            CABANG RESMI
                        </span>
                    </div>
                    <div class="text-[11px] text-slate-400">PT Bussan Auto Finance • Financing Lead & Tracking System</div>
                </div>
            </a>

            <nav class="flex items-center gap-2 text-sm">
                <a href="{{ route('public.home') }}#form-pengajuan" class="px-3.5 py-2 rounded-xl text-slate-300 hover:text-white hover:bg-white/5 transition">
                    Ajukan Cepat
                </a>
                <a href="{{ route('public.track') }}" class="px-3.5 py-2 rounded-xl text-slate-300 hover:text-white hover:bg-white/5 transition">
                    Cek Status
                </a>

                @auth
                    <a href="{{ route('dashboard.index') }}" class="px-4 py-2 rounded-xl bg-amber-400 hover:bg-amber-300 text-slate-950 font-bold transition shadow-md shadow-amber-500/15">
                        Dashboard {{ auth()->user()->role === 'supervisor' ? 'Supervisor' : 'AO' }}
                    </a>
                    <form action="{{ route('logout') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="px-3 py-2 rounded-xl border border-slate-700 text-slate-300 hover:text-white hover:border-slate-500 transition cursor-pointer">
                            Keluar
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="px-4 py-2 rounded-xl border border-amber-400/50 text-amber-300 hover:bg-amber-400/10 font-semibold transition">
                        Portal AO / Admin
                    </a>
                @endauth
            </nav>
        </div>
    </header>

    <main class="flex-1 bg-slate-50 text-slate-800">
        @if (session('success'))
            <div class="max-w-6xl mx-auto px-4 pt-5">
                <div class="rounded-2xl bg-emerald-50 border border-emerald-200 px-5 py-3.5 text-emerald-900 text-sm font-medium shadow-sm">
                    {{ session('success') }}
                </div>
            </div>
        @endif

        @if (session('error'))
            <div class="max-w-6xl mx-auto px-4 pt-5">
                <div class="rounded-2xl bg-rose-50 border border-rose-200 px-5 py-3.5 text-rose-900 text-sm font-medium shadow-sm">
                    {{ session('error') }}
                </div>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="bg-slate-950 text-slate-400 border-t border-slate-800/80 py-6 text-xs">
        <div class="max-w-6xl mx-auto px-4 flex flex-col sm:flex-row items-center justify-between gap-2">
            <div>BAF Pontianak Lead & Tracking System • Simulasi Backend Laravel Portfolio</div>
            <div class="text-slate-500">Fokus Layanan: Pembiayaan Kendaraan, Multiguna & Dana Syariah</div>
        </div>
    </footer>
</body>
</html>
