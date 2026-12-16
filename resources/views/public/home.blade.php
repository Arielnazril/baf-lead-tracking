@extends('layouts.public')

@section('title', 'BAF Kalimantan Barat • Pengajuan & Pemantauan Pembiayaan')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 py-6 sm:py-10 space-y-10 sm:space-y-12">
    <!-- Hero dengan GSAP & Parallax -->
    <section class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8 pb-8 sm:pb-10 border-b border-slate-300 items-stretch lg:items-end">
        <div class="lg:col-span-8 space-y-4 gsap-stagger">
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded bg-[#072752] text-[#FCD34D] text-[11px] font-bold uppercase tracking-widest">
                Layanan Pembiayaan Regional • Kalimantan Barat
            </div>
            <h1 class="font-editorial text-2xl sm:text-4xl lg:text-5xl text-[#072752] leading-[1.15] font-normal">
                Pengajuan pembiayaan yang terarah dari data awal hingga survei lapangan.
            </h1>
            <p class="text-slate-600 text-sm sm:text-base max-w-2xl leading-relaxed">
                Dirancang agar mudah diisi di ponsel maupun komputer tanpa membuat akun atau mengunggah berkas rumit di awal. Setiap pengajuan otomatis terhubung ke petugas Account Officer (AO) sesuai wilayah cabang di Kalimantan Barat.
            </p>
            <div class="pt-2 flex flex-col sm:flex-row gap-3">
                <a href="#form-pengajuan" class="btn-reactive w-full sm:w-auto px-6 py-3.5 rounded-lg bg-[#0B3B78] hover:bg-[#072752] text-white text-sm font-semibold text-center">
                    Mulai Isi Pengajuan
                </a>
                <a href="{{ route('public.track') }}" class="btn-reactive w-full sm:w-auto px-6 py-3.5 rounded-lg bg-[#F5B800] hover:bg-[#E0A800] text-[#072752] text-sm font-bold text-center">
                    Cek Progres Pengajuan
                </a>
            </div>
        </div>

        <div data-parallax="0.1" class="lg:col-span-4 bg-white border border-slate-300 border-t-4 border-t-[#F5B800] rounded-lg p-5 sm:p-6 space-y-4 shadow-2xs card-reactive gsap-stagger">
            <div class="text-xs uppercase tracking-[0.16em] text-[#0B3B78] font-bold border-b border-slate-200 pb-2">
                Poin Pengecekan Survei Lapangan
            </div>
            <ul class="space-y-2.5 text-xs sm:text-sm text-slate-700">
                <li class="flex gap-2.5"><span class="font-bold text-[#0B3B78]">•</span><span>Kecocokan KTP, KK, dan domisili/status rumah</span></li>
                <li class="flex gap-2.5"><span class="font-bold text-[#0B3B78]">•</span><span>Wawancara status pekerjaan atau usaha &amp; lama kerja</span></li>
                <li class="flex gap-2.5"><span class="font-bold text-[#0B3B78]">•</span><span>Penghasilan bulanan vs pengeluaran rutin keluarga</span></li>
                <li class="flex gap-2.5"><span class="font-bold text-[#0B3B78]">•</span><span>Kelengkapan dokumen pendukung &amp; objek/jaminan</span></li>
            </ul>
        </div>
    </section>

    <!-- Produk & Skema Layanan (dengan Micro-interaction tombol favorit) -->
    <section class="space-y-4 scroll-reveal">
        <div class="flex flex-col sm:flex-row sm:items-baseline justify-between gap-1 border-b border-slate-300 pb-3">
            <h2 class="font-editorial text-xl sm:text-2xl text-[#072752]">Produk &amp; Skema Pembiayaan</h2>
            <span class="text-xs text-slate-500">Pembiayaan Kendaraan, Multiguna &amp; Dana Syariah</span>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="bg-white border border-slate-300 rounded-lg p-5 shadow-2xs space-y-2 card-reactive">
                <div class="flex items-center justify-between">
                    <span class="text-[11px] font-bold uppercase px-2.5 py-0.5 rounded bg-blue-50 text-[#0B3B78]">Unit Kendaraan</span>
                    <button type="button" class="like-btn p-1.5 rounded-full text-slate-400 hover:bg-rose-50" title="Tandai produk">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                        </svg>
                    </button>
                </div>
                <h3 class="font-bold text-[#072752] text-base">Pembiayaan Motor &amp; Mobil</h3>
                <p class="text-xs text-slate-600 leading-relaxed">
                    Membantu kepemilikan kendaraan dengan pendampingan dari pengajuan data, pengecekan berkas, survei lapangan, hingga analisis kredit.
                </p>
            </div>

            <div class="bg-white border border-slate-300 border-t-4 border-t-[#F5B800] rounded-lg p-5 shadow-2xs space-y-2 card-reactive">
                <div class="flex items-center justify-between">
                    <span class="text-[11px] font-bold uppercase px-2.5 py-0.5 rounded bg-amber-100 text-amber-950">Akad Syariah</span>
                    <button type="button" class="like-btn p-1.5 rounded-full text-slate-400 hover:bg-rose-50" title="Tandai produk">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                        </svg>
                    </button>
                </div>
                <h3 class="font-bold text-[#072752] text-base">BAF Dana Syariah (Jaminan BPKB)</h3>
                <p class="text-xs text-slate-600 leading-relaxed">
                    Pembiayaan dengan jaminan BPKB kendaraan menggunakan akad <em>Al-Ba'i Wa' Al-Isti'jar</em> (jual beli berlanjut sewa dengan <em>ujrah</em> dan hibah di akhir masa sewa).
                </p>
            </div>

            <div class="bg-white border border-slate-300 rounded-lg p-5 shadow-2xs space-y-2 card-reactive">
                <div class="flex items-center justify-between">
                    <span class="text-[11px] font-bold uppercase px-2.5 py-0.5 rounded bg-slate-100 text-slate-800">Kebutuhan Terencana</span>
                    <button type="button" class="like-btn p-1.5 rounded-full text-slate-400 hover:bg-rose-50" title="Tandai produk">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                        </svg>
                    </button>
                </div>
                <h3 class="font-bold text-[#072752] text-base">Pembiayaan Multiguna</h3>
                <p class="text-xs text-slate-600 leading-relaxed">
                    Dukungan pembiayaan untuk kebutuhan keluarga atau pengembangan usaha dengan evaluasi rasio cicilan terhadap penghasilan.
                </p>
            </div>
        </div>
    </section>

    <!-- Direktori Kantor Cabang Kalbar -->
    <section class="space-y-4 scroll-reveal">
        <div class="flex flex-col sm:flex-row sm:items-baseline justify-between gap-1 border-b border-slate-300 pb-3">
            <h2 class="font-editorial text-xl sm:text-2xl text-[#072752]">Jaringan Kantor &amp; Wilayah Kalimantan Barat</h2>
            <span class="text-xs font-mono text-slate-500">{{ $areas->count() }} Wilayah Aktif</span>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach ($areas as $area)
                <div class="bg-white border border-slate-300 rounded-lg p-4 sm:p-5 flex flex-col justify-between gap-3 shadow-2xs card-reactive">
                    <div>
                        <div class="flex items-center justify-between gap-2 text-xs font-mono text-slate-500 mb-1.5">
                            <span class="px-2 py-0.5 rounded bg-blue-50 text-[#0B3B78] font-semibold">{{ $area->code }}</span>
                            <span class="truncate">{{ $area->name }}</span>
                        </div>
                        <h3 class="font-bold text-[#072752] text-sm sm:text-base">{{ $area->branch_name }}</h3>
                        @if ($area->branch_address)
                            <p class="text-xs text-slate-600 mt-1.5 leading-relaxed break-words">{{ $area->branch_address }}</p>
                        @endif
                    </div>
                    <a href="#form-pengajuan" class="text-xs font-bold text-[#0B3B78] hover:text-[#072752] underline underline-offset-4 transition">
                        Gunakan wilayah ini pada formulir →
                    </a>
                </div>
            @endforeach
        </div>
    </section>

    <!-- Form Pengajuan + Kalkulator Indikatif -->
    <section id="form-pengajuan" class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8 items-start scroll-reveal">
        <div class="lg:col-span-8 bg-white border border-slate-300 rounded-lg p-5 sm:p-8 shadow-2xs">
            <div class="border-b border-slate-200 pb-4 mb-6">
                <span class="text-xs uppercase tracking-[0.16em] text-[#0B3B78] font-bold">Formulir Calon Debitur</span>
                <h2 class="font-editorial text-xl sm:text-2xl text-[#072752] mt-1">Ajukan Pembiayaan</h2>
                <p class="text-xs sm:text-sm text-slate-600 mt-1">Dokumen fisik/foto akan dibantu verifikasinya saat petugas menghubungi atau survei.</p>
            </div>

            @if ($errors->any())
                <div class="mb-6 border-l-4 border-red-600 bg-red-50 p-4 rounded-r-lg text-xs sm:text-sm text-red-900 anim-fade-in">
                    <p class="font-semibold mb-1">Mohon lengkapi atau perbaiki data berikut:</p>
                    <ul class="list-disc list-inside space-y-0.5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('public.store') }}" method="POST" class="space-y-4 sm:space-y-5">
                @csrf

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs uppercase tracking-wider font-semibold text-slate-700 mb-1.5">Nama Lengkap (sesuai KTP) *</label>
                        <input type="text" name="applicant_name" value="{{ old('applicant_name') }}" required
                            placeholder="Contoh: Ahmad Fauzi"
                            class="w-full rounded-lg border border-slate-300 bg-[#F8FAFC] px-3.5 py-3 text-sm text-slate-900 transition focus:border-[#0B3B78] focus:bg-white focus:outline-none">
                    </div>

                    <div>
                        <label class="block text-xs uppercase tracking-wider font-semibold text-slate-700 mb-1.5">Nomor WhatsApp Aktif *</label>
                        <input type="text" name="applicant_phone" value="{{ old('applicant_phone') }}" required
                            placeholder="Contoh: 081255667788"
                            class="w-full rounded-lg border border-slate-300 bg-[#F8FAFC] px-3.5 py-3 text-sm text-slate-900 transition focus:border-[#0B3B78] focus:bg-white focus:outline-none">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs uppercase tracking-wider font-semibold text-slate-700 mb-1.5">Cabang / Wilayah Kalbar *</label>
                        <select name="area_id" required
                            class="w-full rounded-lg border border-slate-300 bg-[#F8FAFC] px-3.5 py-3 text-sm text-slate-900 transition focus:border-[#0B3B78] focus:bg-white focus:outline-none">
                            <option value="">-- Pilih Wilayah --</option>
                            @foreach ($areas as $area)
                                <option value="{{ $area->id }}" @selected(old('area_id') == $area->id)>
                                    {{ $area->branch_name }} — {{ $area->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs uppercase tracking-wider font-semibold text-slate-700 mb-1.5">Jenis Pembiayaan *</label>
                        <select name="financing_product_id" required
                            class="w-full rounded-lg border border-slate-300 bg-[#F8FAFC] px-3.5 py-3 text-sm text-slate-900 transition focus:border-[#0B3B78] focus:bg-white focus:outline-none">
                            <option value="">-- Pilih Produk --</option>
                            @foreach ($products as $product)
                                <option value="{{ $product->id }}" @selected(old('financing_product_id') == $product->id)>{{ $product->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs uppercase tracking-wider font-semibold text-slate-700 mb-1.5">Estimasi Nominal (Rp)</label>
                        <input id="simAmount" type="number" name="estimated_amount" value="{{ old('estimated_amount', 15000000) }}" min="500000" step="500000"
                            class="w-full rounded-lg border border-slate-300 bg-[#F8FAFC] px-3.5 py-3 text-sm text-slate-900 transition focus:border-[#0B3B78] focus:bg-white focus:outline-none">
                    </div>

                    <div>
                        <label class="block text-xs uppercase tracking-wider font-semibold text-slate-700 mb-1.5">Tenor (Bulan)</label>
                        <select id="simTenor" name="tenor_months"
                            class="w-full rounded-lg border border-slate-300 bg-[#F8FAFC] px-3.5 py-3 text-sm text-slate-900 transition focus:border-[#0B3B78] focus:bg-white focus:outline-none">
                            <option value="12" @selected(old('tenor_months') == 12)>12 Bulan</option>
                            <option value="24" @selected(old('tenor_months', 24) == 24)>24 Bulan</option>
                            <option value="36" @selected(old('tenor_months') == 36)>36 Bulan</option>
                            <option value="48" @selected(old('tenor_months') == 48)>48 Bulan</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs uppercase tracking-wider font-semibold text-slate-700 mb-1.5">Perkiraan Penghasilan/Bln</label>
                        <input id="simIncome" type="number" name="monthly_income" value="{{ old('monthly_income', 4500000) }}" min="500000" step="250000"
                            class="w-full rounded-lg border border-slate-300 bg-[#F8FAFC] px-3.5 py-3 text-sm text-slate-900 transition focus:border-[#0B3B78] focus:bg-white focus:outline-none">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs uppercase tracking-wider font-semibold text-slate-700 mb-1.5">Status Pekerjaan / Usaha</label>
                        <select name="occupation_type"
                            class="w-full rounded-lg border border-slate-300 bg-[#F8FAFC] px-3.5 py-3 text-sm text-slate-900 transition focus:border-[#0B3B78] focus:bg-white focus:outline-none">
                            <option value="Karyawan / Pegawai">Karyawan / Pegawai</option>
                            <option value="Wiraswasta / Pedagang">Wiraswasta / Pedagang</option>
                            <option value="Pekerja Lepas / Kontrak">Pekerja Lepas / Kontrak</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs uppercase tracking-wider font-semibold text-slate-700 mb-1.5">Alamat Singkat / Patokan Survei</label>
                        <input type="text" name="address" value="{{ old('address') }}"
                            placeholder="Nama jalan, gang, kelurahan, atau patokan"
                            class="w-full rounded-lg border border-slate-300 bg-[#F8FAFC] px-3.5 py-3 text-sm text-slate-900 transition focus:border-[#0B3B78] focus:bg-white focus:outline-none">
                    </div>
                </div>

                <button type="submit"
                    class="btn-reactive w-full py-3.5 sm:py-4 px-6 rounded-lg bg-[#0B3B78] hover:bg-[#072752] text-white text-sm sm:text-base font-bold tracking-wide cursor-pointer">
                    Kirim Pengajuan &amp; Terbitkan Kode Tracking
                </button>
            </form>
        </div>

        <aside class="lg:col-span-4 bg-white border border-slate-300 border-t-4 border-t-[#0B3B78] rounded-lg p-5 sm:p-6 space-y-5 shadow-2xs card-reactive">
            <div class="border-b border-slate-200 pb-3">
                <span class="text-xs uppercase tracking-[0.16em] text-[#0B3B78] font-bold">Simulasi Indikatif</span>
                <h3 class="font-editorial text-lg sm:text-xl text-[#072752] mt-1">Perkiraan Cicilan Awal</h3>
            </div>

            <div class="bg-[#F4F7FB] border border-slate-200 rounded-lg p-4 transition">
                <div class="text-xs text-slate-500">Estimasi Angsuran per Bulan</div>
                <div id="calcMonthly" class="font-mono text-xl sm:text-2xl font-bold text-[#072752] mt-1 break-words transition-all">Rp 737.500</div>
                <div id="calcRatio" class="text-xs text-slate-600 mt-2">Rasio terhadap penghasilan: ~16,4%</div>
            </div>

            <p class="text-xs text-slate-500 leading-relaxed">
                Angka di atas merupakan simulasi kasar untuk membantu perencanaan awal. Penilaian kelayakan akhir mempertimbangkan verifikasi dokumen, wawancara/survei lapangan, serta kebijakan pembiayaan yang berlaku.
            </p>
        </aside>
    </section>
</div>

<script>
    const elAmount = document.getElementById('simAmount');
    const elTenor = document.getElementById('simTenor');
    const elIncome = document.getElementById('simIncome');
    const outMonthly = document.getElementById('calcMonthly');
    const outRatio = document.getElementById('calcRatio');

    function recalc() {
        const amt = Math.max(0, Number(elAmount?.value || 0));
        const ten = Math.max(1, Number(elTenor?.value || 24));
        const inc = Math.max(0, Number(elIncome?.value || 0));
        const monthly = Math.round((amt * 1.18) / ten);
        outMonthly.textContent = 'Rp ' + monthly.toLocaleString('id-ID');

        if (window.gsap) {
            gsap.fromTo(outMonthly, { scale: 1.04 }, { scale: 1, duration: 0.25, ease: 'power2.out', clearProps: 'transform' });
        }

        if (inc > 0) {
            const pct = ((monthly / inc) * 100).toFixed(1);
            outRatio.textContent = 'Rasio terhadap penghasilan: ~' + pct + '%';
        } else {
            outRatio.textContent = 'Masukkan penghasilan untuk melihat rasio cicilan';
        }
    }

    ['input', 'change'].forEach((ev) => {
        elAmount?.addEventListener(ev, recalc);
        elTenor?.addEventListener(ev, recalc);
        elIncome?.addEventListener(ev, recalc);
    });
    recalc();
</script>
@endsection
