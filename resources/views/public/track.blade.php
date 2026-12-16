@extends('layouts.public')

@section('title', 'Cek Status Pengajuan - BAF Kalimantan Barat')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 py-6 sm:py-10 space-y-6">
    @if (session('created_ticket'))
        <div class="rounded-lg bg-[#072752] text-white border-l-4 border-[#F5B800] p-5 sm:p-6 shadow-xs flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 anim-fade-in gsap-stagger">
            <div>
                <div class="text-[11px] uppercase tracking-widest text-[#FCD34D] font-bold">Pengajuan Terdaftar</div>
                <h2 class="text-lg sm:text-xl font-bold mt-0.5">Kode Tiket Anda Berhasil Dibuat</h2>
                <p class="text-xs sm:text-sm text-slate-200 mt-1">Simpan kode ini untuk memantau progres pengajuan kapan saja.</p>
            </div>
            <div class="font-mono text-lg sm:text-xl font-bold bg-[#F5B800] text-[#072752] px-4 py-2.5 rounded-lg self-start sm:self-center shrink-0 pulse-gold">
                {{ session('created_ticket') }}
            </div>
        </div>
    @endif

    <div class="bg-white rounded-lg p-5 sm:p-8 border border-slate-300 shadow-2xs card-reactive gsap-stagger">
        <span class="text-xs uppercase tracking-[0.16em] text-[#0B3B78] font-bold">Pantau Progres</span>
        <h1 class="font-editorial text-xl sm:text-2xl text-[#072752] mt-1">Cek Status Pengajuan</h1>
        <p class="text-xs sm:text-sm text-slate-600 mt-1 mb-5">
            Masukkan <strong>Kode Pengajuan</strong> (contoh: <code class="bg-slate-100 px-2 py-0.5 rounded font-semibold">BAF-KB-0001</code>) atau <strong>Nomor WhatsApp</strong> terdaftar.
        </p>

        <form action="{{ route('public.track') }}" method="GET" class="flex flex-col sm:flex-row gap-3">
            <input type="text" name="query" value="{{ $query }}" required
                placeholder="Contoh: BAF-KB-0001 atau 085245112233"
                class="flex-1 rounded-lg border border-slate-300 bg-[#F8FAFC] px-4 py-3 text-sm sm:text-base text-slate-900 transition focus:border-[#0B3B78] focus:bg-white focus:outline-none">
            <button type="submit"
                class="btn-reactive w-full sm:w-auto py-3 px-6 rounded-lg bg-[#0B3B78] hover:bg-[#072752] text-white font-bold text-sm sm:text-base cursor-pointer">
                Cari Status
            </button>
        </form>

        @if ($notFound)
            <div class="mt-4 p-4 rounded-lg bg-amber-50 border border-amber-300 text-amber-950 text-xs sm:text-sm anim-fade-in">
                Data dengan kata kunci <strong>{{ $query }}</strong> belum ditemukan. Pastikan kode atau nomor WhatsApp sudah benar.
            </div>
        @endif
    </div>

    @if ($application)
        @php
            $step = $application->step_number;
            $tenorMonths = max(1, (int) ($application->tenor_months ?? 12));
            $monthlyInstallment = (int) ($application->estimated_installment ?? 0);
            $totalPaid = (int) $application->payments->sum('amount_paid');
            $estimatedTotal = $monthlyInstallment * $tenorMonths;
            $remainingEst = max(0, $estimatedTotal - $totalPaid);
        @endphp

        <div class="bg-white rounded-lg p-5 sm:p-8 border border-slate-300 shadow-2xs space-y-6 scroll-reveal">
            <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-4 border-b border-slate-200 pb-5">
                <div class="min-w-0">
                    <span class="font-mono text-xs font-bold px-2.5 py-1 rounded bg-[#072752] text-[#FCD34D] inline-block">
                        {{ $application->ticket_code }}
                    </span>
                    <h2 class="text-xl sm:text-2xl font-bold text-[#072752] mt-2 break-words">{{ $application->applicant_name }}</h2>
                    <p class="text-xs sm:text-sm text-slate-600 mt-0.5 break-words">
                        {{ $application->product?->name }} • {{ $application->area?->branch_name }} ({{ $application->area?->name }}) • Tenor {{ $application->tenor_months }} Bulan
                    </p>
                    @if ($monthlyInstallment > 0)
                        <p class="text-xs text-[#0B3B78] font-semibold mt-1">
                            Estimasi Angsuran per Bulan: Rp {{ number_format($monthlyInstallment, 0, ',', '.') }}
                        </p>
                    @endif
                </div>
                <div class="sm:text-right shrink-0">
                    <span class="text-[11px] text-slate-400 block uppercase tracking-wider font-semibold">Status Saat Ini</span>
                    <span class="inline-block mt-1.5 px-3.5 py-2 rounded-lg text-xs sm:text-sm font-bold
                        @if($application->status === 'APPROVED') bg-emerald-100 text-emerald-900
                        @elseif($application->status === 'REJECTED') bg-red-100 text-red-900
                        @else bg-blue-100 text-[#072752] @endif">
                        {{ $application->status_label }}
                    </span>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
                <div class="p-4 rounded-lg border card-reactive {{ $step >= 1 ? 'bg-blue-50/80 border-[#0B3B78]' : 'bg-slate-50 border-slate-200' }}">
                    <div class="text-[11px] font-bold {{ $step >= 1 ? 'text-[#0B3B78]' : 'text-slate-400' }}">TAHAP 1</div>
                    <div class="font-bold text-sm mt-1 text-slate-900">Data Diterima</div>
                </div>
                <div class="p-4 rounded-lg border card-reactive {{ $step >= 2 ? 'bg-blue-50/80 border-[#0B3B78]' : 'bg-slate-50 border-slate-200' }}">
                    <div class="text-[11px] font-bold {{ $step >= 2 ? 'text-[#0B3B78]' : 'text-slate-400' }}">TAHAP 2</div>
                    <div class="font-bold text-sm mt-1 text-slate-900">Hubungi / Survei AO</div>
                </div>
                <div class="p-4 rounded-lg border card-reactive {{ $step >= 3 ? 'bg-blue-50/80 border-[#0B3B78]' : 'bg-slate-50 border-slate-200' }}">
                    <div class="text-[11px] font-bold {{ $step >= 3 ? 'text-[#0B3B78]' : 'text-slate-400' }}">TAHAP 3</div>
                    <div class="font-bold text-sm mt-1 text-slate-900">Cek Berkas &amp; Kredit</div>
                </div>
                <div class="p-4 rounded-lg border card-reactive {{ $step >= 4 ? 'bg-blue-50/80 border-[#0B3B78]' : 'bg-slate-50 border-slate-200' }}">
                    <div class="text-[11px] font-bold {{ $step >= 4 ? 'text-[#0B3B78]' : 'text-slate-400' }}">TAHAP 4</div>
                    <div class="font-bold text-sm mt-1 text-slate-900">Keputusan Akhir</div>
                </div>
            </div>

            @if ($application->decision_note)
                <div class="p-4 rounded-lg bg-slate-50 border border-slate-200 text-xs sm:text-sm break-words">
                    <span class="font-bold text-slate-900">Catatan Keputusan:</span>
                    <span class="text-slate-700">{{ $application->decision_note }}</span>
                </div>
            @endif

            @if ($application->payments->isNotEmpty())
                <div class="space-y-2.5 pt-2 border-t border-slate-200">
                    <div class="flex flex-wrap items-center justify-between gap-2 text-xs">
                        <span class="font-bold uppercase tracking-wider text-[#072752]">
                            Riwayat Pembayaran Angsuran ({{ $application->payments->count() }} / {{ $tenorMonths }} Bulan)
                        </span>
                        <span class="text-slate-600">
                            Terbayar: <strong class="text-emerald-800">Rp {{ number_format($totalPaid, 0, ',', '.') }}</strong>
                            @if ($estimatedTotal > 0)
                                • Sisa Estimasi: <strong>Rp {{ number_format($remainingEst, 0, ',', '.') }}</strong>
                            @endif
                        </span>
                    </div>
                    <div class="overflow-x-auto rounded-lg border border-slate-200">
                        <table class="w-full text-left border-collapse text-xs">
                            <thead>
                                <tr class="bg-[#F4F7FB] text-[#072752] border-b border-slate-200">
                                    <th class="py-2 px-3">Ke-</th>
                                    <th class="py-2 px-3">No. Kontrak</th>
                                    <th class="py-2 px-3">Kanal Bayar</th>
                                    <th class="py-2 px-3">Tanggal</th>
                                    <th class="py-2 px-3 text-right">Jumlah</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @foreach ($application->payments as $pay)
                                    <tr>
                                        <td class="py-2 px-3 font-mono font-bold">#{{ $pay->installment_number }}</td>
                                        <td class="py-2 px-3 font-mono">{{ $pay->contract_number }}</td>
                                        <td class="py-2 px-3">{{ $pay->payment_channel }}</td>
                                        <td class="py-2 px-3">{{ $pay->paid_at->format('d M Y') }}</td>
                                        <td class="py-2 px-3 font-mono font-bold text-emerald-800 text-right">
                                            Rp {{ number_format($pay->amount_paid, 0, ',', '.') }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif

            @if ($application->assignedAo)
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-[#072752] text-white rounded-lg p-5 card-reactive">
                    <div class="min-w-0">
                        <p class="text-[11px] text-[#FCD34D] font-bold uppercase tracking-wider">Petugas AO Penanggung Jawab</p>
                        <p class="font-bold text-base sm:text-lg mt-0.5 break-words">{{ $application->assignedAo->name }}</p>
                        <p class="text-xs text-slate-300">Kontak Resmi: {{ $application->assignedAo->phone }}</p>
                    </div>
                    @if ($aoWhatsAppUrl)
                        <a href="{{ $aoWhatsAppUrl }}" target="_blank" rel="noopener"
                            class="btn-reactive w-full sm:w-auto py-3 px-5 rounded-lg bg-[#F5B800] hover:bg-[#E0A800] text-[#072752] font-bold text-sm text-center shrink-0">
                            Chat WhatsApp Petugas AO
                        </a>
                    @endif
                </div>
            @endif
        </div>
    @endif
</div>
@endsection
