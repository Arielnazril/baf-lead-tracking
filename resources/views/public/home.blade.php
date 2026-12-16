@extends('layouts.public')

@section('title', 'BAF Pontianak • Ajukan Pembiayaan & Cek Status')

@section('content')
<!-- Hero Section Mewah -->
<section class="relative overflow-hidden bg-gradient-to-br from-slate-950 via-blue-950 to-slate-900 text-white">
    <div class="max-w-6xl mx-auto px-4 py-12 lg:py-16 grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
        <div class="lg:col-span-7 space-y-5">
            <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-amber-400/15 border border-amber-400/30 text-amber-300 text-xs font-semibold tracking-wide">
                LAYANAN PEMBIAYAAN AREA PONTIANAK & KUBU RAYA
            </div>
            <h1 class="text-3xl sm:text-4xl lg:text-5xl font-black leading-tight tracking-tight">
                Solusi Pembiayaan <span class="text-amber-400">Cepat, Jelas & Terpantau</span> Sampai Cair
            </h1>
            <p class="text-slate-300 text-base leading-relaxed max-w-2xl">
                Dirancang agar mudah diikuti siapa saja. Cukup isi data singkat tanpa ribet unggah berkas di awal—petugas Account Officer (AO) area Anda siap membantu via WhatsApp dan survei langsung.
            </p>

            <div class="flex flex-col sm:flex-row gap-3 pt-1">
                <a href="#form-pengajuan" class="py-3.5 px-6 rounded-2xl bg-amber-400 hover:bg-amber-300 text-slate-950 font-extrabold text-sm sm:text-base text-center shadow-lg shadow-amber-500/20 transition">
                    Ajukan Pembiayaan Sekarang
                </a>
                <a href="{{ route('public.track') }}" class="py-3.5 px-6 rounded-2xl bg-white/10 hover:bg-white/15 border border-white/20 text-white font-semibold text-sm sm:text-base text-center transition">
                    Cek Status Pengajuan
                </a>
            </div>
        </div>

        <!-- Kartu Ringkas Keunggulan -->
        <div class="lg:col-span-5 grid grid-cols-2 gap-3.5">
            <div class="rounded-2xl bg-white/5 border border-white/10 p-4 backdrop-blur">
                <div class="text-amber-400 font-black text-lg">01 • Tanpa Login</div>
                <p class="text-xs text-slate-300 mt-1">Ajukan & pantau progres pakai kode tiket atau nomor WA.</p>
            </div>
            <div class="rounded-2xl bg-white/5 border border-white/10 p-4 backdrop-blur">
                <div class="text-amber-400 font-black text-lg">02 • AO Per Area</div>
                <p class="text-xs text-slate-300 mt-1">Otomatis diarahkan ke petugas AO sesuai kecamatan Anda.</p>
            </div>
            <div class="rounded-2xl bg-white/5 border border-white/10 p-4 backdrop-blur">
                <div class="text-amber-400 font-black text-lg">03 • Dibantu Berkas</div>
                <p class="text-xs text-slate-300 mt-1">Foto KTP, KK, & dokumen dibantu saat dihubungi/survei.</p>
            </div>
            <div class="rounded-2xl bg-white/5 border border-white/10 p-4 backdrop-blur">
                <div class="text-amber-400 font-black text-lg">04 • Transparan</div>
                <p class="text-xs text-slate-300 mt-1">Pantau 4 tahap proses secara jelas kapan saja.</p>
            </div>
        </div>
    </div>
</section>

<!-- Produk Pembiayaan -->
<section class="max-w-6xl mx-auto px-4 pt-10">
    <div class="flex items-end justify-between gap-4 mb-5">
        <div>
            <span class="text-xs font-bold uppercase tracking-widest text-amber-600">Pilihan Layanan</span>
            <h2 class="text-2xl font-extrabold text-slate-900">Produk Pembiayaan Unggulan</h2>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
        <div class="bg-white rounded-3xl p-6 border border-slate-200/90 shadow-sm hover:shadow-md transition">
            <div class="text-xs font-bold px-3 py-1 rounded-full bg-blue-50 text-blue-800 inline-block mb-3">KENDARAAN</div>
            <h3 class="text-lg font-bold text-slate-900">Pembiayaan Motor Baru</h3>
            <p class="text-sm text-slate-600 mt-1.5">Miliki motor impian untuk aktivitas harian maupun usaha dengan skema cicilan terencana.</p>
        </div>
        <div class="bg-white rounded-3xl p-6 border border-slate-200/90 shadow-sm hover:shadow-md transition">
            <div class="text-xs font-bold px-3 py-1 rounded-full bg-amber-50 text-amber-800 inline-block mb-3">SYARIAH & BPKB</div>
            <h3 class="text-lg font-bold text-slate-900">BAF Dana Syariah</h3>
            <p class="text-sm text-slate-600 mt-1.5">Solusi pembiayaan berbasis prinsip syariah dengan jaminan BPKB kendaraan untuk kebutuhan keluarga & usaha.</p>
        </div>
        <div class="bg-white rounded-3xl p-6 border border-slate-200/90 shadow-sm hover:shadow-md transition">
            <div class="text-xs font-bold px-3 py-1 rounded-full bg-slate-100 text-slate-800 inline-block mb-3">MULTIGUNA</div>
            <h3 class="text-lg font-bold text-slate-900">Pembiayaan Mobil & Multiguna</h3>
            <p class="text-sm text-slate-600 mt-1.5">Dukungan pembiayaan terstruktur dengan pendampingan petugas cabang Pontianak.</p>
        </div>
    </div>
</section>

<!-- Form Pengajuan Cepat + Kalkulator Estimasi -->
<section id="form-pengajuan" class="max-w-6xl mx-auto px-4 py-10">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <div class="lg:col-span-7 bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/90 shadow-sm">
            <span class="text-xs font-bold uppercase tracking-widest text-blue-800">Formulir Singkat</span>
            <h2 class="text-2xl font-extrabold text-slate-900 mt-1">Ajukan Pembiayaan Sekarang</h2>
            <p class="text-sm text-slate-500 mt-1 mb-6">Cukup isi data utama di bawah ini. Tidak perlu unggah file berkas dulu.</p>

            @if ($errors->any())
                <div class="mb-5 p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-700 text-sm">
                    <p class="font-bold mb-1">Periksa kembali data yang diisi:</p>
                    <ul class="list-disc list-inside space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('public.store') }}" method="POST" class="space-y-4">
                @csrf

                <div>
                    <label class="block text-sm font-bold text-slate-800 mb-1.5">1. Nama Lengkap (sesuai KTP) *</label>
                    <input type="text" name="applicant_name" value="{{ old('applicant_name') }}" required
                        placeholder="Contoh: Ahmad Fauzi"
                        class="w-full rounded-2xl border border-slate-300 px-4 py-3 text-base focus:border-blue-700 focus:outline-none">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-bold text-slate-800 mb-1.5">2. Nomor WhatsApp Aktif *</label>
                        <input type="text" name="applicant_phone" value="{{ old('applicant_phone') }}" required
                            placeholder="Contoh: 081255667788"
                            class="w-full rounded-2xl border border-slate-300 px-4 py-3 text-base focus:border-blue-700 focus:outline-none">
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-slate-800 mb-1.5">3. Kecamatan / Area Tinggal *</label>
                        <select name="area_id" required
                            class="w-full rounded-2xl border border-slate-300 px-4 py-3 text-base bg-white focus:border-blue-700 focus:outline-none">
                            <option value="">-- Pilih Area --</option>
                            @foreach ($areas as $area)
                                <option value="{{ $area->id }}" @selected(old('area_id') == $area->id)>{{ $area->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-bold text-slate-800 mb-1.5">4. Jenis Pembiayaan *</label>
                    <select name="financing_product_id" required
                        class="w-full rounded-2xl border border-slate-300 px-4 py-3 text-base bg-white focus:border-blue-700 focus:outline-none">
                        <option value="">-- Pilih Produk Pembiayaan --</option>
                        @foreach ($products as $product)
                            <option value="{{ $product->id }}" @selected(old('financing_product_id') == $product->id)>{{ $product->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-bold text-slate-800 mb-1.5">Estimasi Nominal (Rp, Opsional)</label>
                        <input id="simAmount" type="number" name="estimated_amount" value="{{ old('estimated_amount', 15000000) }}" min="500000" step="500000"
                            class="w-full rounded-2xl border border-slate-300 px-4 py-3 text-base focus:border-blue-700 focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-slate-800 mb-1.5">Pilihan Tenor (Bulan)</label>
                        <select id="simTenor" name="tenor_months"
                            class="w-full rounded-2xl border border-slate-300 px-4 py-3 text-base bg-white focus:border-blue-700 focus:outline-none">
                            <option value="12" @selected(old('tenor_months') == 12)>12 Bulan</option>
                            <option value="24" @selected(old('tenor_months', 24) == 24)>24 Bulan</option>
                            <option value="36" @selected(old('tenor_months') == 36)>36 Bulan</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-bold text-slate-800 mb-1.5">5. Alamat Singkat / Patokan (Opsional)</label>
                    <input type="text" name="address" value="{{ old('address') }}"
                        placeholder="Contoh: Jl. Ahmad Yani / nama jalan atau gang"
                        class="w-full rounded-2xl border border-slate-300 px-4 py-3 text-base focus:border-blue-700 focus:outline-none">
                </div>

                <button type="submit"
                    class="w-full mt-2 py-4 px-6 rounded-2xl bg-slate-900 hover:bg-blue-950 text-amber-300 font-extrabold text-base sm:text-lg shadow-lg transition cursor-pointer">
                    Kirim Pengajuan & Dapatkan Kode Tracking
                </button>
            </form>
        </div>

        <!-- Panel Simulasi Estimasi Bulanan -->
        <div class="lg:col-span-5 bg-gradient-to-br from-slate-900 via-blue-950 to-slate-900 text-white rounded-3xl p-6 sm:p-7 shadow-xl space-y-5">
            <div>
                <span class="text-xs font-bold uppercase tracking-widest text-amber-300">Kalkulator Indikatif</span>
                <h3 class="text-xl font-bold mt-1">Perkiraan Angsuran Bulanan</h3>
                <p class="text-xs text-slate-300 mt-1">Simulasi kasar awal saja. Skema resmi disesuaikan saat konsultasi & survei petugas.</p>
            </div>

            <div class="rounded-2xl bg-white/10 border border-white/15 p-5">
                <div class="text-xs text-slate-300">Estimasi Cicilan per Bulan</div>
                <div id="simResult" class="text-3xl font-black text-amber-400 mt-1">Rp 750.000</div>
                <div id="simMeta" class="text-xs text-slate-300 mt-2">Nominal Rp 15.000.000 • Tenor 24 Bulan</div>
            </div>

            <div class="space-y-2.5 text-xs text-slate-300 border-t border-white/10 pt-4">
                <div class="font-semibold text-white">Apa yang terjadi setelah kirim formulir?</div>
                <p>1. Sistem langsung membuatkan kode tiket unik (misal: <span class="font-mono text-amber-300">BAF-PTK-0003</span>).</p>
                <p>2. Pengajuan masuk ke antrean AO wilayah Pontianak/Kubu Raya.</p>
                <p>3. Petugas menghubungi via WhatsApp & memandu proses berikutnya.</p>
            </div>
        </div>
    </div>
</section>

<script>
    const amountInput = document.getElementById('simAmount');
    const tenorSelect = document.getElementById('simTenor');
    const resultEl = document.getElementById('simResult');
    const metaEl = document.getElementById('simMeta');

    function updateSimulation() {
        const amount = Math.max(0, Number(amountInput?.value || 0));
        const tenor = Math.max(1, Number(tenorSelect?.value || 24));
        // Ilustrasi sederhana pokok + margin indikatif 20%
        const monthly = Math.round((amount * 1.20) / tenor);
        resultEl.textContent = 'Rp ' + monthly.toLocaleString('id-ID');
        metaEl.textContent = 'Nominal Rp ' + amount.toLocaleString('id-ID') + ' • Tenor ' + tenor + ' Bulan';
    }

    amountInput?.addEventListener('input', updateSimulation);
    tenorSelect?.addEventListener('change', updateSimulation);
    updateSimulation();
</script>
@endsection
