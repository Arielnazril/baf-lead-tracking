@extends('layouts.public')

@section('title', 'Dashboard Operasional AO & Supervisor - BAF Pontianak')

@section('content')
<div class="max-w-6xl mx-auto px-4 py-8 space-y-6">
    <!-- Banner Header Mewah -->
    <div class="rounded-3xl bg-gradient-to-r from-slate-950 via-blue-950 to-slate-900 text-white p-6 sm:p-8 shadow-xl flex flex-col md:flex-row md:items-center md:justify-between gap-4 border border-amber-400/20">
        <div>
            <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-bold bg-amber-400/15 text-amber-300 border border-amber-400/30">
                {{ $user->isSupervisor() ? 'BRANCH SUPERVISOR CONTROL PANEL' : 'ACCOUNT OFFICER WORKSPACE' }}
            </span>
            <h1 class="text-2xl sm:text-3xl font-extrabold mt-2">{{ $user->name }}</h1>
            <p class="text-slate-300 text-sm mt-1">
                Wilayah Tugas: <strong class="text-white">{{ $user->area?->name ?? 'Semua Area Cabang' }}</strong>
            </p>
        </div>
        <div class="text-left md:text-right">
            <div class="text-xs text-slate-400 uppercase tracking-wider">Total Data Terpantau</div>
            <div class="text-3xl font-black text-amber-400 mt-0.5">{{ $stats['total'] }} Lead</div>
        </div>
    </div>

    <!-- KPI Cards -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-2xl p-5 border border-slate-200/90 shadow-sm">
            <div class="text-xs font-bold uppercase tracking-wider text-slate-400">Total Lead</div>
            <div class="text-3xl font-black text-slate-900 mt-1">{{ $stats['total'] }}</div>
        </div>
        <div class="bg-white rounded-2xl p-5 border border-slate-200/90 shadow-sm">
            <div class="text-xs font-bold uppercase tracking-wider text-amber-600">Lead Baru</div>
            <div class="text-3xl font-black text-slate-900 mt-1">{{ $stats['new_lead'] }}</div>
        </div>
        <div class="bg-white rounded-2xl p-5 border border-slate-200/90 shadow-sm">
            <div class="text-xs font-bold uppercase tracking-wider text-blue-700">Proses Berjalan</div>
            <div class="text-3xl font-black text-slate-900 mt-1">{{ $stats['in_progress'] }}</div>
        </div>
        <div class="bg-white rounded-2xl p-5 border border-slate-200/90 shadow-sm">
            <div class="text-xs font-bold uppercase tracking-wider text-emerald-700">Disetujui</div>
            <div class="text-3xl font-black text-slate-900 mt-1">{{ $stats['approved'] }}</div>
        </div>
    </div>

    <!-- Filter Bar -->
    <form method="GET" action="{{ route('dashboard.index') }}" class="bg-white rounded-2xl p-5 border border-slate-200/90 shadow-sm grid grid-cols-1 sm:grid-cols-4 gap-3">
        <input type="text" name="search" value="{{ $filters['search'] }}"
            placeholder="Cari kode / nama / no. WA..."
            class="rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-blue-700 focus:outline-none">

        <select name="status" class="rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm bg-white focus:border-blue-700 focus:outline-none">
            <option value="">Semua Status</option>
            <option value="NEW_LEAD" @selected($filters['status'] === 'NEW_LEAD')>NEW_LEAD</option>
            <option value="FOLLOW_UP" @selected($filters['status'] === 'FOLLOW_UP')>FOLLOW_UP</option>
            <option value="DOC_VERIFICATION" @selected($filters['status'] === 'DOC_VERIFICATION')>DOC_VERIFICATION</option>
            <option value="CREDIT_REVIEW" @selected($filters['status'] === 'CREDIT_REVIEW')>CREDIT_REVIEW</option>
            <option value="APPROVED" @selected($filters['status'] === 'APPROVED')>APPROVED</option>
            <option value="REJECTED" @selected($filters['status'] === 'REJECTED')>REJECTED</option>
        </select>

        @if ($user->isSupervisor())
            <select name="area_id" class="rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm bg-white focus:border-blue-700 focus:outline-none">
                <option value="">Semua Area Pontianak</option>
                @foreach ($areas as $area)
                    <option value="{{ $area->id }}" @selected($filters['area_id'] == $area->id)>{{ $area->name }}</option>
                @endforeach
            </select>
        @else
            <div class="flex items-center px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-500">
                Data otomatis difilter untuk akun AO kamu
            </div>
        @endif

        <div class="flex gap-2">
            <button type="submit" class="flex-1 rounded-xl bg-slate-900 hover:bg-blue-950 text-amber-300 font-bold text-sm py-2.5 px-4 cursor-pointer">
                Filter
            </button>
            <a href="{{ route('dashboard.index') }}" class="rounded-xl border border-slate-300 hover:bg-slate-50 text-slate-600 text-sm py-2.5 px-3.5 flex items-center">
                Reset
            </a>
        </div>
    </form>

    <!-- Daftar Pengajuan -->
    <div class="space-y-4">
        @forelse ($applications as $app)
            <div class="bg-white rounded-3xl p-6 border border-slate-200/90 shadow-sm space-y-5">
                <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 border-b border-slate-100 pb-4">
                    <div>
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="font-mono text-xs font-bold px-2.5 py-1 rounded-lg bg-slate-900 text-amber-300">
                                {{ $app->ticket_code }}
                            </span>
                            <span class="text-xs font-bold px-3 py-1 rounded-full
                                @if($app->status === 'APPROVED') bg-emerald-100 text-emerald-800
                                @elseif($app->status === 'REJECTED') bg-rose-100 text-rose-800
                                @elseif($app->status === 'CREDIT_REVIEW') bg-amber-100 text-amber-800
                                @else bg-blue-100 text-blue-800 @endif">
                                {{ $app->status }} — {{ $app->status_label }}
                            </span>
                        </div>
                        <h2 class="text-xl font-extrabold text-slate-900 mt-2">{{ $app->applicant_name }}</h2>
                        <p class="text-sm text-slate-600">
                            WA: <strong>{{ $app->applicant_phone }}</strong> • Area: <strong>{{ $app->area?->name }}</strong> • Produk: <strong>{{ $app->product?->name }}</strong>
                        </p>
                        @if ($app->address)
                            <p class="text-xs text-slate-500 mt-0.5">Alamat: {{ $app->address }}</p>
                        @endif
                    </div>

                    <div class="flex flex-wrap items-center gap-2">
                        @if ($user->isSupervisor())
                            <form action="{{ route('dashboard.assign-ao', $app) }}" method="POST" class="flex items-center gap-1.5">
                                @csrf
                                <select name="assigned_ao_id" class="rounded-xl border border-slate-300 bg-white px-2.5 py-2 text-xs">
                                    @foreach ($aoList as $ao)
                                        <option value="{{ $ao->id }}" @selected($app->assigned_ao_id == $ao->id)>
                                            {{ $ao->name }}
                                        </option>
                                    @endforeach
                                </select>
                                <button type="submit" class="px-3 py-2 rounded-xl bg-slate-800 hover:bg-slate-900 text-white text-xs font-semibold cursor-pointer">
                                    Assign AO
                                </button>
                            </form>
                        @else
                            <span class="text-xs text-slate-500 mr-1">AO: <strong>{{ $app->assignedAo?->name ?? 'Belum di-assign' }}</strong></span>
                        @endif

                        @if (!empty($waLinks[$app->id]))
                            <a href="{{ $waLinks[$app->id] }}" target="_blank" rel="noopener"
                                class="px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold">
                                Hubungi WA Customer
                            </a>
                        @endif
                    </div>
                </div>

                <!-- 3 Kolom Aksi Backend -->
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
                    <form action="{{ route('dashboard.followup.store', $app) }}" method="POST" class="rounded-2xl bg-slate-50 border border-slate-200/80 p-4 space-y-2.5">
                        @csrf
                        <div class="text-xs font-extrabold uppercase tracking-wider text-slate-700">1. Catat Follow-Up / Survei</div>
                        <select name="method" class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-xs">
                            <option value="whatsapp">WhatsApp</option>
                            <option value="telepon">Telepon</option>
                            <option value="survei_lapangan">Survei Lapangan</option>
                        </select>
                        <textarea name="summary" rows="2" required placeholder="Hasil komunikasi / catatan kunjungan rumah..."
                            class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-xs"></textarea>
                        <button type="submit" class="w-full rounded-xl bg-slate-800 hover:bg-slate-900 text-white text-xs font-bold py-2 cursor-pointer">
                            Simpan Log Follow-Up
                        </button>
                    </form>

                    <form action="{{ route('dashboard.documents.store', $app) }}" method="POST" enctype="multipart/form-data" class="rounded-2xl bg-slate-50 border border-slate-200/80 p-4 space-y-2.5">
                        @csrf
                        <div class="text-xs font-extrabold uppercase tracking-wider text-slate-700">2. Upload & Cek Berkas</div>
                        <div class="grid grid-cols-2 gap-2">
                            <select name="document_type" class="rounded-xl border border-slate-300 bg-white px-2.5 py-2 text-xs">
                                <option value="KTP">KTP (Wajib)</option>
                                <option value="KK">KK</option>
                                <option value="SLIP_GAJI">Slip Gaji / Usaha</option>
                                <option value="UNIT_FOTO">Foto Unit/BPKB</option>
                            </select>
                            <select name="verification_status" class="rounded-xl border border-slate-300 bg-white px-2.5 py-2 text-xs">
                                <option value="valid">Valid</option>
                                <option value="pending">Pending</option>
                                <option value="rejected">Perlu Revisi</option>
                            </select>
                        </div>
                        <input type="file" name="document_file" required accept=".jpg,.jpeg,.png,.pdf"
                            class="w-full rounded-xl border border-slate-300 bg-white px-2.5 py-1.5 text-xs">
                        <button type="submit" class="w-full rounded-xl bg-blue-800 hover:bg-blue-900 text-white text-xs font-bold py-2 cursor-pointer">
                            Upload Berkas
                        </button>
                    </form>

                    <form action="{{ route('dashboard.status.update', $app) }}" method="POST" class="rounded-2xl bg-amber-50/70 border border-amber-200/90 p-4 space-y-2.5">
                        @csrf
                        <div class="text-xs font-extrabold uppercase tracking-wider text-amber-900">3. Update Tahap Proses</div>
                        <select name="status" class="w-full rounded-xl border border-amber-300 bg-white px-3 py-2 text-xs">
                            <option value="FOLLOW_UP">FOLLOW_UP (Hubungi / Survei)</option>
                            <option value="DOC_VERIFICATION">DOC_VERIFICATION (Cek Berkas)</option>
                            <option value="CREDIT_REVIEW">CREDIT_REVIEW (Kirim Analisis Kredit)</option>
                            @if ($user->isSupervisor())
                                <option value="APPROVED">APPROVED (Setujui Pengajuan)</option>
                                <option value="REJECTED">REJECTED (Tolak Pengajuan)</option>
                            @endif
                        </select>
                        <input type="text" name="note" placeholder="Catatan perubahan status / alasan..."
                            class="w-full rounded-xl border border-amber-300 bg-white px-3 py-2 text-xs">
                        <button type="submit" class="w-full rounded-xl bg-amber-400 hover:bg-amber-300 text-slate-950 text-xs font-extrabold py-2 cursor-pointer">
                            Proses Perubahan Status
                        </button>
                    </form>
                </div>

                <!-- Dokumen & Audit Log -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 pt-1 text-xs">
                    <div class="rounded-2xl border border-slate-100 bg-slate-50/70 p-4">
                        <div class="font-bold text-slate-800 mb-2">Dokumen Tersimpan ({{ $app->documents->count() }})</div>
                        @forelse ($app->documents as $doc)
                            <div class="flex items-center justify-between py-1.5 border-b border-slate-100 last:border-0 gap-2">
                                <div>
                                    <span class="font-semibold text-slate-800">{{ $doc->document_type }}</span>
                                    <a href="{{ route('dashboard.documents.download', $doc) }}" class="ml-2 text-blue-700 hover:underline">Unduh</a>
                                </div>
                                <span class="px-2 py-0.5 rounded font-semibold
                                    {{ $doc->verification_status === 'valid' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                                    {{ $doc->verification_status }}
                                </span>
                            </div>
                        @empty
                            <p class="text-slate-400">Belum ada berkas yang diunggah.</p>
                        @endforelse
                    </div>

                    <div class="rounded-2xl border border-slate-100 bg-slate-50/70 p-4">
                        <div class="font-bold text-slate-800 mb-2">Riwayat Status / Audit Log</div>
                        @forelse ($app->statusHistories->take(3) as $hist)
                            <div class="py-1.5 border-b border-slate-100 last:border-0 text-slate-600">
                                <span class="font-semibold text-slate-800">{{ $hist->to_status }}</span>
                                @if ($hist->note) — {{ $hist->note }} @endif
                            </div>
                        @empty
                            <p class="text-slate-400">Belum ada riwayat.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        @empty
            <div class="bg-white rounded-3xl p-10 text-center border border-slate-200 text-slate-500">
                Belum ada data pengajuan yang sesuai filter.
            </div>
        @endforelse
    </div>
</div>
@endsection
