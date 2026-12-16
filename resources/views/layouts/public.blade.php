<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'BAF Kalimantan Barat • Layanan & Operasional Pembiayaan')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/gsap.min.js" defer></script>
    <style>
        body {
            background-color: #F4F7FB;
            color: #0F172A;
            font-family: ui-sans-serif, system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
            overflow-x: hidden;
        }
        .font-editorial {
            font-family: Georgia, Cambria, "Times New Roman", Times, serif;
        }

        @keyframes fadeInSmooth {
            from { opacity: 0; transform: translateY(14px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes pulseGoldRing {
            0%, 100% { box-shadow: 0 0 0 0 rgba(245, 184, 0, 0.45); }
            50% { box-shadow: 0 0 0 8px rgba(245, 184, 0, 0); }
        }

        @keyframes spinSpinner {
            to { transform: rotate(360deg); }
        }

        @keyframes heartPop {
            0% { transform: scale(1); }
            45% { transform: scale(1.42); }
            75% { transform: scale(0.92); }
            100% { transform: scale(1); }
        }

        .anim-fade-in { animation: fadeInSmooth 0.55s cubic-bezier(0.22, 1, 0.36, 1) both; }
        .pulse-gold { animation: pulseGoldRing 2.4s infinite; }

        .btn-reactive {
            transition: transform 180ms cubic-bezier(0.22, 1, 0.36, 1), background-color 200ms ease, color 200ms ease, box-shadow 220ms ease, border-color 200ms ease;
        }
        .btn-reactive:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px -8px rgba(7, 39, 82, 0.32);
        }
        .btn-reactive:active { transform: scale(0.96); }

        .card-reactive {
            transition: transform 240ms cubic-bezier(0.22, 1, 0.36, 1), box-shadow 240ms ease, border-color 240ms ease;
        }
        .card-reactive:hover {
            transform: translateY(-4px);
            border-color: #0B3B78;
            box-shadow: 0 14px 26px -12px rgba(7, 39, 82, 0.18);
        }

        .like-btn { transition: transform 180ms ease, color 180ms ease, background-color 180ms ease; }
        .like-btn:hover { transform: scale(1.08); }
        .like-btn.is-liked svg {
            animation: heartPop 0.42s cubic-bezier(0.22, 1, 0.36, 1);
            fill: #E11D48;
            color: #E11D48;
        }

        .spinner-ring {
            width: 15px;
            height: 15px;
            border: 2px solid currentColor;
            border-top-color: transparent;
            border-radius: 9999px;
            animation: spinSpinner 0.65s linear infinite;
            display: inline-block;
            vertical-align: middle;
        }

        .scroll-reveal {
            opacity: 0;
            transform: translateY(24px);
            transition: opacity 620ms cubic-bezier(0.22, 1, 0.36, 1), transform 620ms cubic-bezier(0.22, 1, 0.36, 1);
        }
        .scroll-reveal.is-visible { opacity: 1; transform: translateY(0); }
    </style>
</head>
<body class="min-h-screen flex flex-col">
    <div id="scrollProgress" class="fixed top-0 left-0 h-1 bg-[#F5B800] z-50 transition-[width] duration-75" style="width: 0%;"></div>

    <div class="bg-[#072752] text-slate-200 text-xs border-b border-[#0B3B78]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 py-2 flex flex-wrap items-center justify-between gap-2">
            <span>Cabang &amp; Area: Pontianak • Singkawang • Sambas • Sanggau • Sandai / Ketapang</span>
            <span class="text-[#FCD34D] font-medium">Visionary • Reliable • Accessible</span>
        </div>
    </div>

    <header class="bg-white/95 backdrop-blur border-b-2 border-[#0B3B78] sticky top-0 z-40 shadow-2xs transition-colors">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 py-3 flex flex-wrap items-center justify-between gap-4">
            <a href="{{ auth()->check() ? route('dashboard.index') : route('public.home') }}" class="flex items-center gap-3.5 group">
                <div class="bg-white px-2.5 py-1.5 rounded-lg border border-slate-200 flex items-center justify-center transition duration-200 group-hover:border-[#0B3B78]">
                    <img
                        src="{{ asset('images/baf-logo.jpg') }}"
                        alt="Logo PT Bussan Auto Finance"
                        class="h-14 sm:h-16 w-auto max-w-[230px] object-contain transition-transform duration-200 group-hover:scale-[1.04]"
                        onerror="this.style.display='none'; this.nextElementSibling.classList.remove('hidden');"
                    >
                    <span class="hidden font-editorial text-2xl font-bold tracking-tight text-[#0B3B78]">BAF</span>
                </div>
                <div class="border-l border-slate-300 pl-3.5">
                    <div class="text-xs uppercase tracking-[0.16em] text-[#0B3B78] font-bold">Kalimantan Barat</div>
                    <div class="text-[11px] text-slate-500">Lead, Survei &amp; Tracking Pembiayaan</div>
                </div>
            </a>

            <nav class="flex flex-wrap items-center gap-2 sm:gap-3 text-sm">
                @auth
                    <a href="{{ route('dashboard.index') }}" class="btn-reactive px-4 py-2 rounded-lg bg-[#0B3B78] hover:bg-[#072752] text-white text-xs uppercase tracking-wider font-semibold">
                        Workspace ({{ auth()->user()->role === 'supervisor' ? 'Supervisor' : 'AO' }})
                    </a>
                    <form action="{{ route('logout') }}" method="POST" class="inline"
                        data-confirm-title="Keluar dari Workspace?"
                        data-confirm-body="Sesi petugas Anda akan ditutup dan Anda akan dikembalikan ke halaman login."
                        data-confirm-btn="Ya, Keluar Sekarang"
                        data-confirm-tone="amber">
                        @csrf
                        <button type="submit" class="btn-reactive px-3.5 py-2 rounded-lg border border-slate-300 hover:border-[#0B3B78] text-xs font-semibold text-slate-700 cursor-pointer">
                            Keluar
                        </button>
                    </form>
                @else
                    <a href="{{ route('public.home') }}#form-pengajuan" class="px-3.5 py-2 rounded-lg text-slate-700 hover:text-[#0B3B78] hover:bg-blue-50/70 font-medium transition">
                        Ajukan Pembiayaan
                    </a>
                    <a href="{{ route('public.track') }}" class="px-3.5 py-2 rounded-lg text-slate-700 hover:text-[#0B3B78] hover:bg-blue-50/70 font-medium transition">
                        Cek Status
                    </a>
                    <a href="{{ route('login') }}" class="btn-reactive pulse-gold px-4 py-2 rounded-lg bg-[#F5B800] hover:bg-[#E0A800] text-[#072752] text-xs uppercase tracking-wider font-bold">
                        Masuk Petugas
                    </a>
                @endauth
            </nav>
        </div>
    </header>

    <!-- Pop-Up Toast Notification -->
    @if (session('success') || session('error'))
        <div id="toastPopup" class="fixed top-20 right-4 sm:right-6 z-50 max-w-sm w-[calc(100%-2rem)] bg-white rounded-xl border border-slate-300 shadow-2xl overflow-hidden">
            <div class="p-4 flex items-start gap-3">
                <div class="w-8 h-8 rounded-full flex items-center justify-center shrink-0 font-bold text-sm
                    {{ session('success') ? 'bg-emerald-100 text-emerald-800' : 'bg-red-100 text-red-800' }}">
                    {{ session('success') ? '✓' : '!' }}
                </div>
                <div class="flex-1 min-w-0">
                    <div class="text-xs font-bold uppercase tracking-wider {{ session('success') ? 'text-emerald-800' : 'text-red-800' }}">
                        {{ session('success') ? 'Berhasil Diproses' : 'Perhatian Sistem' }}
                    </div>
                    <p class="text-xs sm:text-sm text-slate-700 mt-0.5 break-words">
                        {{ session('success') ?? session('error') }}
                    </p>
                </div>
                <button type="button" onclick="closeToastPopup()" class="text-slate-400 hover:text-slate-700 text-base font-bold px-1 cursor-pointer">×</button>
            </div>
            <div id="toastBar" class="h-1 {{ session('success') ? 'bg-emerald-600' : 'bg-red-600' }}" style="width: 100%;"></div>
        </div>
    @endif

    <!-- Global Pop-Up Confirmation Modal -->
    <div id="confirmModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/60 backdrop-blur-xs p-4">
        <div id="confirmModalCard" class="bg-white rounded-xl border border-slate-300 shadow-2xl max-w-md w-full overflow-hidden">
            <div id="confirmModalHeader" class="bg-[#072752] border-b-4 border-[#F5B800] px-6 py-4 text-white">
                <span class="text-[11px] uppercase tracking-widest text-[#FCD34D] font-bold">Konfirmasi Tindakan</span>
                <h3 id="confirmModalTitle" class="font-editorial text-xl mt-0.5">Konfirmasi Proses</h3>
            </div>
            <div class="p-6 space-y-5">
                <p id="confirmModalBody" class="text-sm text-slate-700 leading-relaxed">
                    Apakah Anda yakin ingin melanjutkan tindakan ini?
                </p>
                <div class="flex flex-col-reverse sm:flex-row justify-end gap-2.5">
                    <button type="button" id="confirmModalCancel"
                        class="btn-reactive px-4 py-2.5 rounded-lg border border-slate-300 hover:bg-slate-50 text-slate-700 text-xs sm:text-sm font-semibold cursor-pointer">
                        Batal
                    </button>
                    <button type="button" id="confirmModalApprove"
                        class="btn-reactive px-5 py-2.5 rounded-lg bg-[#0B3B78] hover:bg-[#072752] text-white text-xs sm:text-sm font-bold cursor-pointer">
                        Ya, Lanjutkan
                    </button>
                </div>
            </div>
        </div>
    </div>

    <main class="flex-1">
        @yield('content')
    </main>

    <footer class="border-t border-slate-200 bg-[#072752] text-slate-300 py-6 text-xs mt-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 flex flex-col sm:flex-row items-center justify-between gap-2">
            <div>Sistem Manajemen Lead, Survei &amp; Verifikasi Pembiayaan • Simulasi Portofolio Laravel</div>
            <div class="font-mono text-[11px] text-[#FCD34D]">API v1: /api/v1/areas/kalbar &amp; /api/v1/applications/track</div>
        </div>
    </footer>

    <script>
        function closeToastPopup() {
            const toast = document.getElementById('toastPopup');
            if (!toast) return;
            if (window.gsap) {
                gsap.to(toast, { opacity: 0, x: 30, duration: 0.25, onComplete: () => toast.remove() });
            } else {
                toast.remove();
            }
        }

        // Scroll progress + Parallax
        window.addEventListener('scroll', () => {
            const scrollTop = window.scrollY || document.documentElement.scrollTop;
            const docHeight = document.documentElement.scrollHeight - window.innerHeight;
            const pct = docHeight > 0 ? Math.min(100, Math.max(0, (scrollTop / docHeight) * 100)) : 0;
            const progressBar = document.getElementById('scrollProgress');
            if (progressBar) progressBar.style.width = pct + '%';

            document.querySelectorAll('[data-parallax]').forEach((el) => {
                const speed = parseFloat(el.getAttribute('data-parallax') || '0.12');
                const shift = Math.min(40, scrollTop * speed);
                el.style.transform = `translateY(${shift}px)`;
            });
        }, { passive: true });

        // Scroll-triggered reveal
        const observer = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.1 });
        document.querySelectorAll('.scroll-reveal').forEach((el) => observer.observe(el));

        // Micro-interaction tombol hati
        document.querySelectorAll('.like-btn').forEach((btn) => {
            btn.addEventListener('click', (e) => {
                e.preventDefault();
                btn.classList.toggle('is-liked');
                const svg = btn.querySelector('svg');
                if (svg) {
                    svg.style.animation = 'none';
                    void svg.offsetWidth;
                    svg.style.animation = 'heartPop 0.42s cubic-bezier(0.22, 1, 0.36, 1)';
                }
            });
        });

        // Global Pop-Up Modal Handler untuk setiap form ber-atribut data-confirm-title
        let pendingConfirmedForm = null;
        const modal = document.getElementById('confirmModal');
        const modalCard = document.getElementById('confirmModalCard');
        const modalTitle = document.getElementById('confirmModalTitle');
        const modalBody = document.getElementById('confirmModalBody');
        const modalApprove = document.getElementById('confirmModalApprove');
        const modalCancel = document.getElementById('confirmModalCancel');

        function openConfirmModal(form) {
            pendingConfirmedForm = form;
            modalTitle.textContent = form.dataset.confirmTitle || 'Konfirmasi Tindakan';
            modalBody.textContent = form.dataset.confirmBody || 'Apakah Anda yakin ingin melanjutkan tindakan ini?';
            modalApprove.textContent = form.dataset.confirmBtn || 'Ya, Lanjutkan';

            const tone = form.dataset.confirmTone || 'blue';
            modalApprove.className = 'btn-reactive px-5 py-2.5 rounded-lg text-xs sm:text-sm font-bold cursor-pointer ';
            if (tone === 'amber') {
                modalApprove.className += 'bg-[#F5B800] hover:bg-[#E0A800] text-[#072752]';
            } else if (tone === 'emerald') {
                modalApprove.className += 'bg-emerald-700 hover:bg-emerald-800 text-white';
            } else {
                modalApprove.className += 'bg-[#0B3B78] hover:bg-[#072752] text-white';
            }

            modal.classList.remove('hidden');
            modal.classList.add('flex');
            if (window.gsap) {
                gsap.fromTo(modalCard, { scale: 0.9, opacity: 0, y: 16 }, { scale: 1, opacity: 1, y: 0, duration: 0.28, ease: 'power3.out' });
            }
        }

        function closeConfirmModal() {
            pendingConfirmedForm = null;
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        modalCancel?.addEventListener('click', closeConfirmModal);
        modal?.addEventListener('click', (e) => {
            if (e.target === modal) closeConfirmModal();
        });

        modalApprove?.addEventListener('click', () => {
            if (!pendingConfirmedForm) return;
            const formToSubmit = pendingConfirmedForm;
            formToSubmit.dataset.confirmed = '1';
            closeConfirmModal();

            const btn = formToSubmit.querySelector('button[type="submit"]');
            if (btn && !btn.dataset.loading) {
                btn.dataset.loading = '1';
                const spinner = document.createElement('span');
                spinner.className = 'spinner-ring mr-2';
                btn.prepend(spinner);
            }
            formToSubmit.submit();
        });

        document.querySelectorAll('form').forEach((form) => {
            form.addEventListener('submit', (e) => {
                if (form.dataset.confirmTitle && form.dataset.confirmed !== '1') {
                    e.preventDefault();
                    openConfirmModal(form);
                    return;
                }

                const btn = form.querySelector('button[type="submit"]');
                if (btn && !btn.dataset.loading) {
                    btn.dataset.loading = '1';
                    const spinner = document.createElement('span');
                    spinner.className = 'spinner-ring mr-2';
                    btn.prepend(spinner);
                    btn.classList.add('opacity-85');
                }
            });
        });

        // GSAP Motion UI + Auto-dismiss Toast
        window.addEventListener('DOMContentLoaded', () => {
            if (window.gsap) {
                gsap.from('.gsap-stagger', {
                    y: 22,
                    opacity: 0,
                    duration: 0.7,
                    stagger: 0.1,
                    ease: 'power3.out',
                    clearProps: 'transform'
                });

                const toast = document.getElementById('toastPopup');
                const toastBar = document.getElementById('toastBar');
                if (toast) {
                    gsap.fromTo(toast, { x: 40, opacity: 0 }, { x: 0, opacity: 1, duration: 0.4, ease: 'power3.out' });
                    if (toastBar) {
                        gsap.to(toastBar, { width: '0%', duration: 5.5, ease: 'none', onComplete: closeToastPopup });
                    }
                }
            }
        });
    </script>
</body>
</html>
