@extends('layouts.public')

@section('title', 'Workspace Petugas AO & Supervisor - BAF Kalimantan Barat')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 py-6 sm:py-8 space-y-6">
    <!-- Banner Header Petugas -->
    <div class="rounded-lg bg-[#072752] border-b-4 border-[#F5B800] text-white p-5 sm:p-8 shadow-xs flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div class="min-w-0">
            <span class="inline-flex items-center px-3 py-1 rounded text-[11px] font-bold uppercase tracking-wider bg-[#F5B800] text-[#072752]">
                {{ $user->isSupervisor() ? 'BRANCH SUPERVISOR CONTROL PANEL' : 'ACCOUNT OFFICER WORKSPACE' }}
            </span>
            <h1 class="font-editorial text-2xl sm:text-3xl font-normal mt-2.5 break-words">{{ $user->name }}</h1>
            <p class="text-slate-300 text-xs sm:text-sm mt-1">
                Wilayah Tugas: <strong class="text-white">{{ $user->area?->branch_name ?? 'Semua Cabang Kalbar' }}</strong>
                @if ($user->area?->name)
                    <span class="text-slate-400">({{ $user->area->name }})</span>
                @endif
            </p>
        </div>
        <div class="text-left md:text-right shrink-0">
            <div class="text-[11px] text-slate-300 uppercase tracking-wider">Total Data Terpantau</div>
            <div class="font-mono text-2xl sm:text-3xl font-bold text-[#FCD34D] mt-0.5">{{ $stats['total'] }} Lead</div>
        </div>
    </div>

    <!-- KPI Cards Responsif -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
        <div class="bg-white rounded-lg p-4 sm:p-5 border border-slate-300 shadow-2xs">
            <div class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Total Lead</div>
            <div class="font-mono text-2xl sm:text-3xl font-bold text-[#072752] mt-1">{{ $stats['total'] }}</div>
        </div>
        <div class="bg-white rounded-lg p-4 sm:p-5 border border-slate-300 shadow-2xs">
            <div class="text-[11px] font-bold uppercase tracking-wider text-amber-700">Lead Baru</div>
            <div class="font-mono text-2xl sm:text-3xl font-bold text-[#072752] mt-1">{{ $stats['new_lead'] }}</div>
        </div>
        <div class="bg-white rounded-lg p-4 sm:p-5 border border-slate-300 shadow-2xs">
            <div class="text-[11px] font-bold uppercase tracking-wider text-[#0B3B78]">Proses Berjalan</div>
            <div class="font-mono text-2xl sm:text-3xl font-bold text-[#072752] mt-1">{{ $stats['in_progress'] }}</div>
        </div>
        <div class="bg-white rounded-lg p-4 sm:p-5 border border-slate-300 shadow-2xs">
            <div class="text-[11px] font-bold uppercase tracking-wider text-emerald-700">Disetujui</div>
            <div class="font-mono text-2xl sm:text-3xl font-bold text-[#072752] mt-1">{{ $stats['approved'] }}</div>
        </div>
    </div>

    <!-- Filter Bar Responsif -->
    <form method="GET" action="{{ route('dashboard.index') }}" class="bg-white rounded-lg p-4 sm:p-5 border border-slate-300 shadow-2xs grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
        <input type="text" name="search" value="{{ $filters['search'] }}"
            placeholder="Cari kode / nama / no. WA..."
            class="w-full rounded-lg border border-slate-300 bg-[#F8FAFC] px-3.5 py-2.5 text-sm text-slate-900 focus:border-[#0B3B78] focus:bg-white focus:outline-none">

        <select name="status" class="w-full rounded-lg border border-slate-300 bg-[#F8FAFC] px-3.5 py-2.5 text-sm text-slate-900 focus:border-[#0B3B78] focus:bg-white focus:outline-none">
            <option value="">Semua Status</option>
            <option value="NEW_LEAD" @selected($filters['status'] === 'NEW_LEAD')>NEW_LEAD</option>
            <option value="FOLLOW_UP" @selected($filters['status'] === 'FOLLOW_UP')>FOLLOW_UP</option>
            <option value="DOC_VERIFICATION" @selected($filters['status'] === 'DOC_VERIFICATION')>DOC_VERIFICATION</option>
            <option value="CREDIT_REVIEW" @selected($filters['status'] === 'CREDIT_REVIEW')>CREDIT_REVIEW</option>
            <option value="APPROVED" @selected($filters['status'] === 'APPROVED')>APPROVED</option>
            <option value="REJECTED" @selected($filters['status'] === 'REJECTED')>REJECTED</option>
        </select>

        @if ($user->isSupervisor())
            <select name="area_id" class="w-full rounded-lg border border-slate-300 bg-[#F8FAFC] px-3.5 py-2.5 text-sm text-slate-900 focus:border-[#0B3B78] focus:bg-white focus:outline-none">
                <option value="">Semua Cabang Kalbar</option>
                @foreach ($areas as $area)
                    <option value="{{ $area->id }}" @selected($filters['area_id'] == $area->id)>{{ $area->branch_name }}</option>
                @endforeach
            </select>
        @else
            <div class="flex items-center px-3.5 py-2.5 rounded-lg bg-slate-50 border border-slate-200 text-xs text-slate-600">
                Menampilkan lead yang ditugaskan ke akun AO Anda
            </div>
        @endif

        <div class="flex gap-2">
            <button type="submit" class="flex-1 rounded-lg bg-[#0B3B78] hover:bg-[#072752] text-white font-bold text-sm py-2.5 px-4 transition cursor-pointer">
                Filter
            </button>
            <a href="{{ route('dashboard.index') }}" class="rounded-lg border border-slate-300 hover:bg-slate-50 text-slate-700 text-sm py-2.5 px-3.5 flex items-center justify-center shrink-0">
                Reset
            </a>
        </div>
    </form>

    <!-- Daftar Pengajuan -->
    <div class="space-y-4">
        @forelse ($applications as $app)
            <div class="bg-white rounded-lg p-5 sm:p-6 border border-slate-300 shadow-2xs space-y-5">
                <div class="flex flex-col lg:flex-row lg:items-start lg:justify-between gap-4 border-b border-slate-200 pb-4">
                    <div class="min-w-0">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="font-mono text-xs font-bold px-2.5 py-1 rounded bg-[#072752] text-[#FCD34D]">
                                {{ $app->ticket_code }}
                            </span>
                            <span class="text-xs font-bold px-3 py-1 rounded
                                @if($app->status === 'APPROVED') bg-emerald-100 text-emerald-900
                                @elseif($app->status === 'REJECTED') bg-red-100 text-red-900
                                @elseif($app->status === 'CREDIT_REVIEW') bg-amber-100 text-amber-950
                                @else bg-blue-100 text-[#072752] @endif">
                                {{ $app->status }} — {{ $app->status_label }}
                            </span>
                        </div>
                        <h2 class="text-lg sm:text-xl font-bold text-[#072752] mt-2 break-words">{{ $app->applicant_name }}</h2>
                        <p class="text-xs sm:text-sm text-slate-600 mt-0.5 break-words">
                            WA: <strong>{{ $app->applicant_phone }}</strong> • Cabang: <strong>{{ $app->area?->branch_name }}</strong> • Produk: <strong>{{ $app->product?->name }}</strong>
                        </p>
                        @if ($app->address)
                            <p class="text-xs text-slate-500 mt-1 break-words">Alamat: {{ $app->address }}</p>
                        @endif
                    </div>

                    <div class="flex flex-col sm:flex-row lg:flex-col xl:flex-row sm:items-center lg:items-end gap-2 shrink-0">
                        @if ($user->isSupervisor())
                            <form action="{{ route('dashboard.assign-ao', $app) }}" method="POST" class="flex flex-col sm:flex-row items-stretch sm:items-center gap-1.5 w-full sm:w-auto">
                                @csrf
                                <select name="assigned_ao_id" class="rounded-lg border border-slate-300 bg-[#F8FAFC] px-2.5 py-2 text-xs text-slate-900">
                                    @foreach ($aoList as $ao)
                                        <option value="{{ $ao->id }}" @selected($app->assigned_ao_id == $ao->id)>
                                            {{ $ao->name }}
                                        </option>
                                    @endforeach
                                </select>
                                <button type="submit" class="px-3 py-2 rounded-lg bg-slate-800 hover:bg-slate-900 text-white text-xs font-semibold cursor-pointer shrink-0">
                                    Assign AO
                                </button>
                            </form>
                        @else
                            <span class="text-xs text-slate-600">AO: <strong>{{ $app->assignedAo?->name ?? 'Belum di-assign' }}</strong></span>
                        @endif

                        @if (!empty($waLinks[$app->id]))
                            <a href="{{ $waLinks[$app->id] }}" target="_blank" rel="noopener"
                                class="w-full sm:w-auto px-4 py-2 rounded-lg bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-bold text-center transition">
                                Hubungi WA Customer
                            </a>
                        @endif
                    </div>
                </div>

                <!-- 3 Kolom Aksi Backend Responsif -->
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
                    <form action="{{ route('dashboard.followup.store', $app) }}" method="POST" class="rounded-lg bg-[#F8FAFC] border border-slate-200 p-4 space-y-2.5">
                        @csrf
                        <div class="text-xs font-bold uppercase tracking-wider text-[#072752]">1. Catat Follow-Up / Survei</div>
                        <select name="method" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-xs text-slate-900">
                            <option value="whatsapp">WhatsApp</option>
                            <option value="telepon">Telepon</option>
                            <option value="survei_lapangan">Survei Lapangan</option>
                        </select>
                        <textarea name="summary" rows="2" required placeholder="Hasil komunikasi / catatan kunjungan rumah..."
                            class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-xs text-slate-900"></textarea>
                        <button type="submit" class="w-full rounded-lg bg-[#0B3B78] hover:bg-[#072752] text-white text-xs font-bold py-2.5 transition cursor-pointer">
                            Simpan Log Follow-Up
                        </button>
                    </form>

                    <form action="{{ route('dashboard.documents.store', $app) }}" method="POST" enctype="multipart/form-data" class="rounded-lg bg-[#F8FAFC] border border-slate-200 p-4 space-y-2.5">
                        @csrf
                        <div class="text-xs font-bold uppercase tracking-wider text-[#072752]">2. Upload &amp; Cek Berkas</div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                            <select name="document_type" class="rounded-lg border border-slate-300 bg-white px-2.5 py-2 text-xs text-slate-900">
                                <option value="KTP">KTP (Wajib)</option>
                                <option value="KK">KK</option>
                                <option value="SLIP_GAJI">Slip Gaji / Usaha</option>
                                <option value="UNIT_FOTO">Foto Unit/BPKB</option>
                            </select>
                            <select name="verification_status" class="rounded-lg border border-slate-300 bg-white px-2.5 py-2 text-xs text-slate-900">
                                <option value="valid">Valid</option>
                                <option value="pending">Pending</option>
                                <option value="rejected">Perlu Revisi</option>
                            </select>
                        </div>
                        <input type="file" name="document_file" required accept=".jpg,.jpeg,.png,.pdf"
                            class="w-full rounded-lg border border-slate-300 bg-white px-2.5 py-1.5 text-xs text-slate-700">
                        <button type="submit" class="w-full rounded-lg bg-[#0B3B78] hover:bg-[#072752] text-white text-xs font-bold py-2.5 transition cursor-pointer">
                            Upload Berkas
                        </button>
                    </form>

                    <form action="{{ route('dashboard.status.update', $app) }}" method="POST" class="rounded-lg bg-amber-50/70 border border-amber-300 p-4 space-y-2.5">
                        @csrf
                        <div class="text-xs font-bold uppercase tracking-wider text-[#072752]">3. Update Tahap Proses</div>
                        <select name="status" class="w-full rounded-lg border border-amber-300 bg-white px-3 py-2 text-xs text-slate-900">
                            <option value="FOLLOW_UP">FOLLOW_UP (Hubungi / Survei)</option>
                            <option value="DOC_VERIFICATION">DOC_VERIFICATION (Cek Berkas)</option>
                            <option value="CREDIT_REVIEW">CREDIT_REVIEW (Kirim Analisis Kredit)</option>
                            @if ($user->isSupervisor())
                                <option value="APPROVED">APPROVED (Setujui Pengajuan)</option>
                                <option value="REJECTED">REJECTED (Tolak Pengajuan)</option>
                            @endif
                        </select>
                        <input type="text" name="note" placeholder="Catatan perubahan status / alasan..."
                            class="w-full rounded-lg border border-amber-300 bg-white px-3 py-2 text-xs text-slate-900">
                        <button type="submit" class="w-full rounded-lg bg-[#F5B800] hover:bg-[#E0A800] text-[#072752] text-xs font-bold py-2.5 transition cursor-pointer">
                            Proses Perubahan Status
                        </button>
                    </form>
                </div>

                <!-- Dokumen & Audit Log -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 pt-1 text-xs">
                    <div class="rounded-lg border border-slate-200 bg-[#F8FAFC] p-4">
                        <div class="font-bold text-[#072752] mb-2">Dokumen Tersimpan ({{ $app->documents->count() }})</div>
                        @forelse ($app->documents as $doc)
                            <div class="flex items-center justify-between py-1.5 border-b border-slate-200/70 last:border-0 gap-2">
                                <div class="min-w-0">
                                    <span class="font-semibold text-slate-800">{{ $doc->document_type }}</span>
                                    <a href="{{ route('dashboard.documents.download', $doc) }}" class="ml-2 text-[#0B3B78] font-semibold hover:underline">Unduh</a>
                                </div>
                                <span class="px-2 py-0.5 rounded font-semibold shrink-0
                                    {{ $doc->verification_status === 'valid' ? 'bg-emerald-100 text-emerald-900' : 'bg-amber-100 text-amber-950' }}">
                                    {{ $doc->verification_status }}
                                </span>
                            </div>
                        @empty
                            <p class="text-slate-400">Belum ada berkas yang diunggah.</p>
                        @endforelse
                    </div>

                    <div class="rounded-lg border border-slate-200 bg-[#F8FAFC] p-4">
                        <div class="font-bold text-[#072752] mb-2">Riwayat Status / Audit Log</div>
                        @forelse ($app->statusHistories->take(3) as $hist)
                            <div class="py-1.5 border-b border-slate-200/70 last:border-0 text-slate-600 break-words">
                                <span class="font-semibold text-slate-900">{{ $hist->to_status }}</span>
                                @if ($hist->note) — {{ $hist->note }} @endif
                            </div>
                        @empty
                            <p class="text-slate-400">Belum ada riwayat.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        @empty
            <div class="bg-white rounded-lg p-10 text-center border border-slate-300 text-slate-500">
                Belum ada data pengajuan yang sesuai filter.
            </div>
        @endforelse
    </div>
</div>
@endsection
