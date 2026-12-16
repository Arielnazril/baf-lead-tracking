@extends('layouts.public')

@section('title', 'Cek Status Pengajuan - BAF Pontianak')

@section('content')
<div class="space-y-6">
    @if (session('created_ticket'))
        <div class="bg-emerald-50 border border-emerald-300 text-emerald-900 rounded-2xl p-5">
            <p class="font-bold text-lg">Pengajuan Berhasil Dikirim!</p>
            <p class="text-sm mt-1">
                Simpan kode ini untuk mengecek status kapan saja:
                <span class="font-mono font-bold bg-white px-2.5 py-1 rounded border border-emerald-300 ml-1">
                    {{ session('created_ticket') }}
                </span>
            </p>
        </div>
    @endif

    <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-200">
        <h1 class="text-xl font-bold text-slate-900 mb-1">Cek Status Pengajuan</h1>
        <p class="text-sm text-slate-500 mb-4">Masukkan <strong>Kode Pengajuan</strong> (contoh: <code class="bg-slate-100 px-1.5 py-0.5 rounded">BAF-PTK-0001</code>) atau <strong>Nomor WhatsApp</strong> yang didaftarkan.</p>

        <form action="{{ route('public.track') }}" method="GET" class="flex flex-col sm:flex-row gap-3">
            <input type="text" name="query" value="{{ $query }}" required
                placeholder="Contoh: BAF-PTK-0001 atau 085245112233"
                class="flex-1 rounded-xl border-slate-300 border px-4 py-3 text-base focus:border-blue-600 focus:outline-none">
            <button type="submit"
                class="py-3 px-6 rounded-xl bg-blue-700 hover:bg-blue-800 text-white font-semibold text-base cursor-pointer">
                Cari Status
            </button>
        </form>

        @if ($notFound)
            <div class="mt-4 p-4 rounded-xl bg-amber-50 border border-amber-200 text-amber-800 text-sm">
                Data pengajuan dengan kata kunci <strong>{{ $query }}</strong> belum ditemukan. Pastikan kode atau nomor WA sudah benar.
            </div>
        @endif
    </div>

    @if ($application)
        @php $step = $application->step_number; @endphp

        <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-200 space-y-5">
            <div class="flex flex-wrap items-start justify-between gap-3 border-b border-slate-100 pb-4">
                <div>
                    <span class="text-xs font-mono font-semibold bg-blue-50 text-blue-800 px-2.5 py-1 rounded-full">
                        {{ $application->ticket_code }}
                    </span>
                    <h2 class="text-xl font-bold text-slate-900 mt-2">{{ $application->applicant_name }}</h2>
                    <p class="text-sm text-slate-600">
                        {{ $application->product?->name }} • Area {{ $application->area?->name }}
                    </p>
                </div>
                <div class="text-left sm:text-right">
                    <span class="text-xs text-slate-500 block">Status Saat Ini</span>
                    <span class="inline-block mt-1 px-3 py-1.5 rounded-xl text-sm font-bold
                        @if($application->status === 'APPROVED') bg-emerald-100 text-emerald-800
                        @elseif($application->status === 'REJECTED') bg-red-100 text-red-800
                        @else bg-blue-100 text-blue-800 @endif">
                        {{ $application->status_label }}
                    </span>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-4 gap-3">
                <div class="p-3.5 rounded-xl border {{ $step >= 1 ? 'bg-emerald-50 border-emerald-300' : 'bg-slate-50 border-slate-200' }}">
                    <div class="text-xs font-bold {{ $step >= 1 ? 'text-emerald-700' : 'text-slate-400' }}">LANGKAH 1</div>
                    <div class="font-semibold text-sm mt-0.5">Data Diterima</div>
                </div>
                <div class="p-3.5 rounded-xl border {{ $step >= 2 ? 'bg-emerald-50 border-emerald-300' : 'bg-slate-50 border-slate-200' }}">
                    <div class="text-xs font-bold {{ $step >= 2 ? 'text-emerald-700' : 'text-slate-400' }}">LANGKAH 2</div>
                    <div class="font-semibold text-sm mt-0.5">Hubungi / Survei AO</div>
                </div>
                <div class="p-3.5 rounded-xl border {{ $step >= 3 ? 'bg-emerald-50 border-emerald-300' : 'bg-slate-50 border-slate-200' }}">
                    <div class="text-xs font-bold {{ $step >= 3 ? 'text-emerald-700' : 'text-slate-400' }}">LANGKAH 3</div>
                    <div class="font-semibold text-sm mt-0.5">Cek Berkas & Kredit</div>
                </div>
                <div class="p-3.5 rounded-xl border {{ $step >= 4 ? 'bg-emerald-50 border-emerald-300' : 'bg-slate-50 border-slate-200' }}">
                    <div class="text-xs font-bold {{ $step >= 4 ? 'text-emerald-700' : 'text-slate-400' }}">LANGKAH 4</div>
                    <div class="font-semibold text-sm mt-0.5">Keputusan Akhir</div>
                </div>
            </div>

            @if ($application->decision_note)
                <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 text-sm">
                    <span class="font-semibold text-slate-800">Catatan Keputusan:</span>
                    <span class="text-slate-600">{{ $application->decision_note }}</span>
                </div>
            @endif

            @if ($application->assignedAo)
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-blue-50/70 border border-blue-200 rounded-xl p-4">
                    <div>
                        <p class="text-xs text-blue-700 font-semibold">Petugas AO Penanggung Jawab</p>
                        <p class="font-bold text-slate-900">{{ $application->assignedAo->name }}</p>
                        <p class="text-xs text-slate-600">No. HP: {{ $application->assignedAo->phone }}</p>
                    </div>
                    @if ($aoWhatsAppUrl)
                        <a href="{{ $aoWhatsAppUrl }}" target="_blank" rel="noopener"
                            class="py-3 px-4 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-semibold text-sm text-center">
                            Chat WhatsApp Petugas AO
                        </a>
                    @endif
                </div>
            @endif
        </div>
    @endif
</div>
@endsection
