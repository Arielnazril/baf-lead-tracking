@extends('layouts.public')

@section('title', 'BAF Kalimantan Barat • Pengajuan & Pemantauan Pembiayaan')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 py-10 space-y-12">
    <!-- Pembuka Editorial Asimetris -->
    <section class="grid grid-cols-1 lg:grid-cols-12 gap-8 pb-10 border-b border-stone-300 items-end">
        <div class="lg:col-span-8 space-y-4">
            <p class="text-xs uppercase tracking-[0.2em] text-stone-500 font-semibold">
                Layanan Pembiayaan Regional • Kalimantan Barat
            </p>
            <h1 class="font-editorial text-3xl sm:text-5xl text-zinc-900 leading-[1.12] font-normal">
                Pengajuan pembiayaan yang terarah dari data awal hingga survei lapangan.
            </h1>
            <p class="text-zinc-600 text-base max-w-2xl leading-relaxed">
                Dirancang agar mudah diisi tanpa membuat akun atau mengunggah berkas rumit di awal. Setiap pengajuan otomatis terhubung ke petugas Account Officer (AO) sesuai wilayah cabang di Kalimantan Barat.
            </p>
            <div class="pt-2 flex flex-wrap gap-3">
                <a href="#form-pengajuan" class="px-6 py-3.5 bg-zinc-900 hover:bg-zinc-800 text-white text-sm font-medium">
                    Mulai Isi Pengajuan
                </a>
                <a href="{{ route('public.track') }}" class="px-6 py-3.5 bg-white hover:bg-stone-100 border border-stone-300 text-zinc-900 text-sm font-medium">
                    Cek Progres Pengajuan
                </a>
            </div>
        </div>

        <div class="lg:col-span-4 bg-white border border-stone-300 p-6 space-y-4">
            <div class="text-xs uppercase tracking-[0.16em] text-stone-500 font-semibold border-b border-stone-200 pb-2">
                Tahapan Kerja Pembiayaan
            </div>
            <ol class="space-y-3 text-sm text-zinc-700">
                <li class="flex gap-3"><span class="font-mono text-xs text-stone-400">01</span><span>Pendaftaran singkat &amp; terbit kode tiket</span></li>
                <li class="flex gap-3"><span class="font-mono text-xs text-stone-400">02</span><span>Konfirmasi &amp; survei kecocokan data/lokasi oleh AO</span></li>
                <li class="flex gap-3"><span class="font-mono text-xs text-stone-400">03</span><span>Kelengkapan berkas (KTP, KK, bukti penghasilan/unit)</span></li>
                <li class="flex gap-3"><span class="font-mono text-xs text-stone-400">04</span><span>Analisis kapasitas bayar &amp; keputusan kredit</span></li>
            </ol>
        </div>
    </section>

    <!-- Direktori Kantor Cabang Kalbar -->
    <section class="space-y-4">
        <div class="flex items-baseline justify-between border-b border-stone-300 pb-3">
            <h2 class="font-editorial text-2xl text-zinc-900">Jaringan Kantor &amp; Wilayah Kalimantan Barat</h2>
            <span class="text-xs font-mono text-stone-500">{{ $areas->count() }} Wilayah Aktif</span>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach ($areas as $area)
                <div class="bg-white border border-stone-300 p-5 flex flex-col justify-between gap-3">
                    <div>
                        <div class="flex items-center justify-between text-xs font-mono text-stone-500 mb-1.5">
                            <span>{{ $area->code }}</span>
                            <span>{{ $area->name }}</span>
                        </div>
                        <h3 class="font-bold text-zinc-900 text-base">{{ $area->branch_name }}</h3>
                        @if ($area->branch_address)
                            <p class="text-xs text-zinc-600 mt-1.5 leading-relaxed">{{ $area->branch_address }}</p>
                        @endif
                    </div>
                    <a href="#form-pengajuan" class="text-xs font-semibold text-zinc-900 underline underline-offset-4">
                        Gunakan wilayah ini pada formulir
                    </a>
                </div>
            @endforeach
        </div>
    </section>

    <!-- Form Pengajuan + Kalkulator Indikatif -->
    <section id="form-pengajuan" class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        <div class="lg:col-span-8 bg-white border border-stone-300 p-6 sm:p-8">
            <div class="border-b border-stone-200 pb-4 mb-6">
                <span class="text-xs uppercase tracking-[0.16em] text-stone-500 font-semibold">Formulir Calon Debitur</span>
                <h2 class="font-editorial text-2xl text-zinc-900 mt-1">Ajukan Pembiayaan</h2>
                <p class="text-sm text-zinc-600 mt-1">Dokumen fisik/foto akan dibantu verifikasinya saat petugas menghubungi atau survei.</p>
            </div>

            @if ($errors->any())
                <div class="mb-6 border-l-4 border-red-700 bg-red-50/70 p-4 text-sm text-red-900">
                    <p class="font-semibold mb-1">Mohon lengkapi atau perbaiki data berikut:</p>
                    <ul class="list-disc list-inside space-y-0.5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('public.store') }}" method="POST" class="space-y-5">
                @csrf

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs uppercase tracking-wider font-semibold text-zinc-700 mb-1.5">Nama Lengkap (sesuai KTP) *</label>
                        <input type="text" name="applicant_name" value="{{ old('applicant_name') }}" required
                            placeholder="Contoh: Ahmad Fauzi"
                            class="w-full border border-stone-300 bg-[#FAF9F6] px-3.5 py-2.5 text-sm focus:border-zinc-900 focus:bg-white focus:outline-none">
                    </div>

                    <div>
                        <label class="block text-xs uppercase tracking-wider font-semibold text-zinc-700 mb-1.5">Nomor WhatsApp Aktif *</label>
                        <input type="text" name="applicant_phone" value="{{ old('applicant_phone') }}" required
                            placeholder="Contoh: 081255667788"
                            class="w-full border border-stone-300 bg-[#FAF9F6] px-3.5 py-2.5 text-sm focus:border-zinc-900 focus:bg-white focus:outline-none">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs uppercase tracking-wider font-semibold text-zinc-700 mb-1.5">Cabang / Wilayah Kalbar *</label>
                        <select name="area_id" required
                            class="w-full border border-stone-300 bg-[#FAF9F6] px-3.5 py-2.5 text-sm focus:border-zinc-900 focus:bg-white focus:outline-none">
                            <option value="">-- Pilih Wilayah --</option>
                            @foreach ($areas as $area)
                                <option value="{{ $area->id }}" @selected(old('area_id') == $area->id)>
                                    {{ $area->branch_name }} — {{ $area->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs uppercase tracking-wider font-semibold text-zinc-700 mb-1.5">Jenis Pembiayaan *</label>
                        <select name="financing_product_id" required
                            class="w-full border border-stone-300 bg-[#FAF9F6] px-3.5 py-2.5 text-sm focus:border-zinc-900 focus:bg-white focus:outline-none">
                            <option value="">-- Pilih Produk --</option>
                            @foreach ($products as $product)
                                <option value="{{ $product->id }}" @selected(old('financing_product_id') == $product->id)>{{ $product->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs uppercase tracking-wider font-semibold text-zinc-700 mb-1.5">Estimasi Nominal (Rp)</label>
                        <input id="simAmount" type="number" name="estimated_amount" value="{{ old('estimated_amount', 15000000) }}" min="500000" step="500000"
                            class="w-full border border-stone-300 bg-[#FAF9F6] px-3.5 py-2.5 text-sm focus:border-zinc-900 focus:bg-white focus:outline-none">
                    </div>

                    <div>
                        <label class="block text-xs uppercase tracking-wider font-semibold text-zinc-700 mb-1.5">Tenor (Bulan)</label>
                        <select id="simTenor" name="tenor_months"
                            class="w-full border border-stone-300 bg-[#FAF9F6] px-3.5 py-2.5 text-sm focus:border-zinc-900 focus:bg-white focus:outline-none">
                            <option value="12" @selected(old('tenor_months') == 12)>12 Bulan</option>
                            <option value="24" @selected(old('tenor_months', 24) == 24)>24 Bulan</option>
                            <option value="36" @selected(old('tenor_months') == 36)>36 Bulan</option>
                            <option value="48" @selected(old('tenor_months') == 48)>48 Bulan</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs uppercase tracking-wider font-semibold text-zinc-700 mb-1.5">Perkiraan Penghasilan/Bln</label>
                        <input id="simIncome" type="number" name="monthly_income" value="{{ old('monthly_income', 4500000) }}" min="500000" step="250000"
                            class="w-full border border-stone-300 bg-[#FAF9F6] px-3.5 py-2.5 text-sm focus:border-zinc-900 focus:bg-white focus:outline-none">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs uppercase tracking-wider font-semibold text-zinc-700 mb-1.5">Status Pekerjaan / Usaha</label>
                        <select name="occupation_type"
                            class="w-full border border-stone-300 bg-[#FAF9F6] px-3.5 py-2.5 text-sm focus:border-zinc-900 focus:bg-white focus:outline-none">
                            <option value="Karyawan / Pegawai">Karyawan / Pegawai</option>
                            <option value="Wiraswasta / Pedagang">Wiraswasta / Pedagang</option>
                            <option value="Pekerja Lepas / Kontrak">Pekerja Lepas / Kontrak</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs uppercase tracking-wider font-semibold text-zinc-700 mb-1.5">Alamat Singkat / Patokan Survei</label>
                        <input type="text" name="address" value="{{ old('address') }}"
                            placeholder="Nama jalan, gang, kelurahan, atau patokan"
                            class="w-full border border-stone-300 bg-[#FAF9F6] px-3.5 py-2.5 text-sm focus:border-zinc-900 focus:bg-white focus:outline-none">
                    </div>
                </div>

                <button type="submit"
                    class="w-full py-3.5 px-6 bg-zinc-900 hover:bg-zinc-800 text-white text-sm font-semibold tracking-wide cursor-pointer">
                    Kirim Pengajuan &amp; Terbitkan Kode Tracking
                </button>
            </form>
        </div>

        <!-- Ringkasan Simulasi & Porsi Cicilan -->
        <aside class="lg:col-span-4 bg-white border border-stone-300 p-6 space-y-5">
            <div class="border-b border-stone-200 pb-3">
                <span class="text-xs uppercase tracking-[0.16em] text-stone-500 font-semibold">Simulasi Indikatif</span>
                <h3 class="font-editorial text-xl text-zinc-900 mt-1">Perkiraan Cicilan Awal</h3>
            </div>

            <div class="bg-[#F6F5F1] border border-stone-200 p-4">
                <div class="text-xs text-stone-500">Estimasi Angsuran per Bulan</div>
                <div id="calcMonthly" class="font-mono text-2xl font-bold text-zinc-900 mt-1">Rp 737.500</div>
                <div id="calcRatio" class="text-xs text-stone-600 mt-2">Rasio terhadap penghasilan: ~16,4%</div>
            </div>

            <p class="text-xs text-stone-500 leading-relaxed">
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
