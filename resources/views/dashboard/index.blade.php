@extends('layouts.public')

@section('title', 'Workspace Petugas AO & Admin Cabang - BAF Kalimantan Barat')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 py-6 sm:py-8 space-y-6">
    <!-- Banner Header + Tombol Export CSV -->
    <div class="rounded-lg bg-[#072752] border-b-4 border-[#F5B800] text-white p-5 sm:p-8 shadow-xs flex flex-col md:flex-row md:items-center md:justify-between gap-4 gsap-stagger">
        <div class="min-w-0">
            <span class="inline-flex items-center px-3 py-1 rounded text-[11px] font-bold uppercase tracking-wider bg-[#F5B800] text-[#072752]">
                {{ $user->isSupervisor() ? 'ADMIN / SUPERVISOR MULTI-CABANG KALBAR' : 'ACCOUNT OFFICER WORKSPACE' }}
            </span>
            <h1 class="font-editorial text-2xl sm:text-3xl font-normal mt-2.5 break-words">{{ $user->name }}</h1>
            <p class="text-slate-300 text-xs sm:text-sm mt-1">
                NIK/ID: <span class="font-mono text-white">{{ $user->employee_code ?? '-' }}</span> •
                Wilayah Tugas: <strong class="text-white">{{ $user->area?->branch_name ?? 'Semua Cabang Kalbar' }}</strong>
            </p>
        </div>
        <div class="flex flex-col sm:flex-row md:flex-col items-start sm:items-center md:items-end gap-3 shrink-0">
            <div class="text-left md:text-right">
                <div class="text-[11px] text-slate-300 uppercase tracking-wider">Approval Rate • Total Data</div>
                <div class="font-mono text-2xl sm:text-3xl font-bold text-[#FCD34D] mt-0.5">
                    {{ $stats['approval_rate'] }}% <span class="text-base text-white font-normal">({{ $stats['total'] }} Lead)</span>
                </div>
            </div>
            <a href="{{ route('dashboard.export.csv', request()->query()) }}"
                class="btn-reactive px-4 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold uppercase tracking-wider">
                ↓ Export Laporan CSV / Excel
            </a>
        </div>
    </div>

    <!-- KPI Cards -->
    <div class="grid grid-cols-2 lg:grid-cols-5 gap-3 sm:gap-4 gsap-stagger">
        <div class="bg-white rounded-lg p-4 sm:p-5 border border-slate-300 shadow-2xs card-reactive">
            <div class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Total Lead</div>
            <div class="font-mono text-2xl sm:text-3xl font-bold text-[#072752] mt-1">{{ $stats['total'] }}</div>
        </div>
        <div class="bg-white rounded-lg p-4 sm:p-5 border border-slate-300 shadow-2xs card-reactive">
            <div class="text-[11px] font-bold uppercase tracking-wider text-amber-700">Lead Baru</div>
            <div class="font-mono text-2xl sm:text-3xl font-bold text-[#072752] mt-1">{{ $stats['new_lead'] }}</div>
        </div>
        <div class="bg-white rounded-lg p-4 sm:p-5 border border-slate-300 shadow-2xs card-reactive">
            <div class="text-[11px] font-bold uppercase tracking-wider text-[#0B3B78]">Proses &amp; Survei</div>
            <div class="font-mono text-2xl sm:text-3xl font-bold text-[#072752] mt-1">{{ $stats['in_progress'] }}</div>
        </div>
        <div class="bg-white rounded-lg p-4 sm:p-5 border border-slate-300 shadow-2xs card-reactive">
            <div class="text-[11px] font-bold uppercase tracking-wider text-emerald-700">Disetujui</div>
            <div class="font-mono text-2xl sm:text-3xl font-bold text-[#072752] mt-1">{{ $stats['approved'] }}</div>
        </div>
        <div class="col-span-2 lg:col-span-1 bg-white rounded-lg p-4 sm:p-5 border border-slate-300 shadow-2xs card-reactive">
            <div class="text-[11px] font-bold uppercase tracking-wider text-rose-700">Ditolak</div>
            <div class="font-mono text-2xl sm:text-3xl font-bold text-[#072752] mt-1">{{ $stats['rejected'] }}</div>
        </div>
    </div>

    @if ($user->isSupervisor())
        <!-- Rekap Lintas Cabang Kalimantan Barat -->
        <section class="bg-white rounded-lg border border-slate-300 p-5 sm:p-6 shadow-2xs space-y-4 scroll-reveal">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 border-b border-slate-200 pb-3">
                <div>
                    <span class="text-[11px] font-bold uppercase tracking-widest text-[#0B3B78]">Pemantauan Wilayah</span>
                    <h2 class="font-editorial text-xl text-[#072752]">Rekap Kegiatan Seluruh Cabang Kalimantan Barat</h2>
                </div>
                <span class="text-xs font-mono text-slate-500">5 Cabang / Wilayah</span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-xs sm:text-sm">
                    <thead>
                        <tr class="border-b border-slate-300 bg-[#F4F7FB] text-[#072752]">
                            <th class="py-2.5 px-3 font-bold">Cabang</th>
                            <th class="py-2.5 px-3 font-bold">Wilayah</th>
                            <th class="py-2.5 px-3 font-bold text-center">Petugas</th>
                            <th class="py-2.5 px-3 font-bold text-center">Total Lead</th>
                            <th class="py-2.5 px-3 font-bold text-center">Credit Review</th>
                            <th class="py-2.5 px-3 font-bold text-center">Approved</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        @foreach ($branchSummary as $row)
                            <tr class="hover:bg-blue-50/40 transition">
                                <td class="py-2.5 px-3 font-bold text-[#072752] whitespace-nowrap">{{ $row['area']->branch_name }}</td>
                                <td class="py-2.5 px-3 text-slate-600">{{ $row['area']->name }}</td>
                                <td class="py-2.5 px-3 font-mono text-center">{{ $row['staff_count'] }}</td>
                                <td class="py-2.5 px-3 font-mono font-bold text-center">{{ $row['total_leads'] }}</td>
                                <td class="py-2.5 px-3 font-mono text-center">{{ $row['credit_review'] }}</td>
                                <td class="py-2.5 px-3 font-mono text-emerald-800 font-bold text-center">{{ $row['approved'] }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>

        <!-- Manajemen Akun Petugas Lintas Cabang -->
        <section class="bg-white rounded-lg border border-slate-300 p-5 sm:p-6 shadow-2xs space-y-5 scroll-reveal">
            <div class="border-b border-slate-200 pb-3">
                <span class="text-[11px] font-bold uppercase tracking-widest text-[#0B3B78]">Administrasi SDM Cabang</span>
                <h2 class="font-editorial text-xl text-[#072752]">Kelola Akun Petugas (AO &amp; Supervisor)</h2>
            </div>

            <form action="{{ route('dashboard.staff.store') }}" method="POST"
                data-confirm-title="Tambah Akun Petugas Baru?"
                data-confirm-body="Akun baru akan langsung aktif dan dapat digunakan untuk login ke workspace cabang sesuai wilayah tugasnya."
                data-confirm-btn="Simpan Akun Baru"
                class="rounded-lg bg-[#F8FAFC] border border-slate-200 p-4 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
                @csrf
                <input type="text" name="employee_code" required placeholder="ID/NIK (cth: BAF-AO-109)"
                    class="rounded-lg border border-slate-300 bg-white px-3 py-2 text-xs text-slate-900 transition focus:border-[#0B3B78] focus:outline-none">
                <input type="text" name="name" required placeholder="Nama Lengkap Petugas"
                    class="rounded-lg border border-slate-300 bg-white px-3 py-2 text-xs text-slate-900 transition focus:border-[#0B3B78] focus:outline-none">
                <input type="email" name="email" required placeholder="Email Login (cth: ao.baru@baf-kalbar.test)"
                    class="rounded-lg border border-slate-300 bg-white px-3 py-2 text-xs text-slate-900 transition focus:border-[#0B3B78] focus:outline-none">
                <input type="password" name="password" required minlength="8" placeholder="Password Awal (min 8 karakter)"
                    class="rounded-lg border border-slate-300 bg-white px-3 py-2 text-xs text-slate-900 transition focus:border-[#0B3B78] focus:outline-none">
                <select name="role" class="rounded-lg border border-slate-300 bg-white px-3 py-2 text-xs text-slate-900">
                    <option value="ao">Role: Account Officer (AO)</option>
                    <option value="supervisor">Role: Supervisor / Admin Cabang</option>
                </select>
                <select name="area_id" required class="rounded-lg border border-slate-300 bg-white px-3 py-2 text-xs text-slate-900">
                    @foreach ($areas as $area)
                        <option value="{{ $area->id }}">{{ $area->branch_name }}</option>
                    @endforeach
                </select>
                <input type="text" name="phone" placeholder="No. WhatsApp (cth: 081256...)"
                    class="rounded-lg border border-slate-300 bg-white px-3 py-2 text-xs text-slate-900 transition focus:border-[#0B3B78] focus:outline-none">
                <button type="submit" class="btn-reactive rounded-lg bg-[#0B3B78] hover:bg-[#072752] text-white font-bold text-xs py-2.5 px-4 cursor-pointer">
                    + Tambah Akun Petugas
                </button>
            </form>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-xs">
                    <thead>
                        <tr class="border-b border-slate-300 bg-[#F4F7FB] text-[#072752]">
                            <th class="py-2 px-3 font-bold">ID</th>
                            <th class="py-2 px-3 font-bold">Nama &amp; Email</th>
                            <th class="py-2 px-3 font-bold">Cabang &amp; Login Terakhir</th>
                            <th class="py-2 px-3 font-bold">Role &amp; Status</th>
                            <th class="py-2 px-3 font-bold">Aksi Update &amp; Reset Password</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        @foreach ($staffList as $staff)
                            <tr class="hover:bg-blue-50/40 transition">
                                <td class="py-2 px-3 font-mono whitespace-nowrap">{{ $staff->employee_code ?? '-' }}</td>
                                <td class="py-2 px-3">
                                    <div class="font-bold text-slate-900">{{ $staff->name }}</div>
                                    <div class="text-slate-500">{{ $staff->email }}</div>
                                </td>
                                <td class="py-2 px-3 whitespace-nowrap">
                                    <div>{{ $staff->area?->branch_name ?? '-' }}</div>
                                    <div class="text-[11px] text-slate-400">
                                        Login: {{ $staff->last_login_at ? $staff->last_login_at->diffForHumans() : 'Belum pernah' }}
                                    </div>
                                </td>
                                <td class="py-2 px-3 whitespace-nowrap">
                                    <span class="font-semibold uppercase">{{ $staff->role }}</span> •
                                    <span class="{{ $staff->is_active ? 'text-emerald-700 font-bold' : 'text-red-700 font-bold' }}">
                                        {{ $staff->is_active ? 'Aktif' : 'Nonaktif' }}
                                    </span>
                                </td>
                                <td class="py-2 px-3 space-y-1.5">
                                    <form action="{{ route('dashboard.staff.update', $staff) }}" method="POST"
                                        data-confirm-title="Simpan Perubahan Akun {{ $staff->name }}?"
                                        data-confirm-body="Perubahan cabang, role, atau status aktif/nonaktif akun ini akan langsung berlaku."
                                        data-confirm-btn="Simpan Perubahan"
                                        class="flex flex-wrap items-center gap-1.5">
                                        @csrf
                                        @method('PATCH')
                                        <select name="area_id" class="rounded border border-slate-300 bg-white px-2 py-1 text-[11px]">
                                            @foreach ($areas as $area)
                                                <option value="{{ $area->id }}" @selected($staff->area_id == $area->id)>{{ $area->branch_name }}</option>
                                            @endforeach
                                        </select>
                                        <select name="role" class="rounded border border-slate-300 bg-white px-2 py-1 text-[11px]">
                                            <option value="ao" @selected($staff->role === 'ao')>ao</option>
                                            <option value="supervisor" @selected($staff->role === 'supervisor')>supervisor</option>
                                        </select>
                                        <select name="is_active" class="rounded border border-slate-300 bg-white px-2 py-1 text-[11px]">
                                            <option value="1" @selected($staff->is_active)>Aktif</option>
                                            <option value="0" @selected(!$staff->is_active)>Nonaktif</option>
                                        </select>
                                        <button type="submit" class="btn-reactive px-2.5 py-1 rounded bg-slate-800 hover:bg-slate-900 text-white text-[11px] font-semibold cursor-pointer">
                                            Simpan
                                        </button>
                                    </form>

                                    <form action="{{ route('dashboard.staff.reset-password', $staff) }}" method="POST"
                                        data-confirm-title="Reset Password {{ $staff->name }}?"
                                        data-confirm-body="Password lama petugas ini akan diganti dengan password baru yang Anda masukkan."
                                        data-confirm-btn="Ya, Reset Password"
                                        data-confirm-tone="amber"
                                        class="flex flex-wrap items-center gap-1.5">
                                        @csrf
                                        @method('PATCH')
                                        <input type="text" name="new_password" required minlength="8" placeholder="Password baru (min 8)"
                                            class="rounded border border-slate-300 bg-white px-2 py-1 text-[11px] w-36">
                                        <button type="submit" class="btn-reactive px-2.5 py-1 rounded bg-[#F5B800] hover:bg-[#E0A800] text-[#072752] text-[11px] font-bold cursor-pointer">
                                            Reset Password
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>
    @endif

    <!-- Filter Bar Pengajuan -->
    <form method="GET" action="{{ route('dashboard.index') }}" class="bg-white rounded-lg p-4 sm:p-5 border border-slate-300 shadow-2xs grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 scroll-reveal">
        <input type="text" name="search" value="{{ $filters['search'] }}"
            placeholder="Cari kode / nama / no. WA..."
            class="w-full rounded-lg border border-slate-300 bg-[#F8FAFC] px-3.5 py-2.5 text-sm text-slate-900 transition focus:border-[#0B3B78] focus:bg-white focus:outline-none">

        <select name="status" class="w-full rounded-lg border border-slate-300 bg-[#F8FAFC] px-3.5 py-2.5 text-sm text-slate-900 transition focus:border-[#0B3B78] focus:bg-white focus:outline-none">
            <option value="">Semua Status</option>
            <option value="NEW_LEAD" @selected($filters['status'] === 'NEW_LEAD')>NEW_LEAD</option>
            <option value="FOLLOW_UP" @selected($filters['status'] === 'FOLLOW_UP')>FOLLOW_UP</option>
            <option value="DOC_VERIFICATION" @selected($filters['status'] === 'DOC_VERIFICATION')>DOC_VERIFICATION</option>
            <option value="CREDIT_REVIEW" @selected($filters['status'] === 'CREDIT_REVIEW')>CREDIT_REVIEW</option>
            <option value="APPROVED" @selected($filters['status'] === 'APPROVED')>APPROVED</option>
            <option value="REJECTED" @selected($filters['status'] === 'REJECTED')>REJECTED</option>
        </select>

        @if ($user->isSupervisor())
            <select name="area_id" class="w-full rounded-lg border border-slate-300 bg-[#F8FAFC] px-3.5 py-2.5 text-sm text-slate-900 transition focus:border-[#0B3B78] focus:bg-white focus:outline-none">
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
            <button type="submit" class="btn-reactive flex-1 rounded-lg bg-[#0B3B78] hover:bg-[#072752] text-white font-bold text-sm py-2.5 px-4 cursor-pointer">
                Filter
            </button>
            <a href="{{ route('dashboard.index') }}" class="btn-reactive rounded-lg border border-slate-300 hover:bg-slate-50 text-slate-700 text-sm py-2.5 px-3.5 flex items-center justify-center shrink-0">
                Reset
            </a>
        </div>
    </form>

    <!-- Panduan Tahapan Persetujuan -->
    <div class="rounded-lg bg-blue-50/80 border border-blue-200 px-4 py-3 text-xs text-[#072752] scroll-reveal">
        <strong>Alur Persetujuan:</strong> <span class="font-mono">NEW_LEAD</span> → <span class="font-mono">FOLLOW_UP</span> → <span class="font-mono">DOC_VERIFICATION</span> (set KTP = <strong>valid</strong>) → <span class="font-mono">CREDIT_REVIEW</span> → <strong>APPROVED / REJECTED</strong> (khusus akun <strong>Supervisor</strong> saat tahap <span class="font-mono">CREDIT_REVIEW</span>).
    </div>

    <!-- Daftar Pengajuan -->
    <div class="space-y-4">
        @forelse ($applications as $app)
            @php
                $cap = $capacityChecks[$app->id] ?? ['label' => '-', 'tone' => 'neutral'];
                $paySummary = $paymentSummaries[$app->id] ?? [
                    'paid_count' => 0,
                    'tenor_months' => max(1, (int) ($app->tenor_months ?? 12)),
                    'monthly_installment' => (int) ($app->estimated_installment ?? 0),
                    'total_paid' => 0,
                    'estimated_total_obligation' => 0,
                    'remaining_balance' => 0,
                ];
            @endphp
            <div class="bg-white rounded-lg p-5 sm:p-6 border border-slate-300 shadow-2xs space-y-5 card-reactive scroll-reveal">
                <div class="flex flex-col lg:flex-row lg:items-start lg:justify-between gap-4 border-b border-slate-200 pb-4">
                    <div class="min-w-0 space-y-1">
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
                            <span class="text-xs px-2.5 py-1 rounded border font-semibold
                                @if($cap['tone'] === 'good') bg-emerald-50 border-emerald-200 text-emerald-800
                                @elseif($cap['tone'] === 'warn') bg-amber-50 border-amber-200 text-amber-900
                                @elseif($cap['tone'] === 'high') bg-red-50 border-red-200 text-red-800
                                @else bg-slate-50 border-slate-200 text-slate-600 @endif">
                                Rasio Cicilan: {{ $cap['label'] }}
                            </span>
                            <button type="button" class="like-btn p-1.5 rounded-full text-slate-400 hover:bg-rose-50" title="Tandai prioritas">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                                </svg>
                            </button>
                        </div>
                        <h2 class="text-lg sm:text-xl font-bold text-[#072752] pt-1 break-words">{{ $app->applicant_name }}</h2>
                        <p class="text-xs sm:text-sm text-slate-600 break-words">
                            WA: <strong>{{ $app->applicant_phone }}</strong> • Cabang: <strong>{{ $app->area?->branch_name }}</strong> • Produk: <strong>{{ $app->product?->name }}</strong>
                        </p>
                        <p class="text-xs text-slate-600 break-words">
                            Pekerjaan: <strong>{{ $app->occupation_type ?? '-' }}</strong>
                            @if ($app->monthly_income) • Penghasilan: <strong>Rp {{ number_format($app->monthly_income, 0, ',', '.') }}</strong> @endif
                            @if ($app->estimated_amount) • Nominal: <strong>Rp {{ number_format($app->estimated_amount, 0, ',', '.') }}</strong> ({{ $app->tenor_months }} bln) @endif
                            @if ($paySummary['monthly_installment'] > 0)
                                • Estimasi Cicilan: <strong class="text-[#0B3B78]">Rp {{ number_format($paySummary['monthly_installment'], 0, ',', '.') }}/bln</strong>
                            @endif
                        </p>
                        @if ($app->address)
                            <p class="text-xs text-slate-500 break-words">Alamat: {{ $app->address }}</p>
                        @endif
                    </div>

                    <div class="flex flex-col sm:flex-row lg:flex-col xl:flex-row sm:items-center lg:items-end gap-2 shrink-0">
                        @if ($user->isSupervisor())
                            <form action="{{ route('dashboard.assign-ao', $app) }}" method="POST"
                                data-confirm-title="Alihkan Petugas AO ({{ $app->ticket_code }})?"
                                data-confirm-body="Tanggung jawab follow-up dan survei lapangan pengajuan ini akan dipindahkan ke AO terpilih."
                                data-confirm-btn="Ya, Assign AO"
                                class="flex flex-col sm:flex-row items-stretch sm:items-center gap-1.5 w-full sm:w-auto">
                                @csrf
                                <select name="assigned_ao_id" class="rounded-lg border border-slate-300 bg-[#F8FAFC] px-2.5 py-2 text-xs text-slate-900">
                                    @foreach ($aoList as $ao)
                                        <option value="{{ $ao->id }}" @selected($app->assigned_ao_id == $ao->id)>
                                            {{ $ao->name }} ({{ $ao->area?->branch_name }})
                                        </option>
                                    @endforeach
                                </select>
                                <button type="submit" class="btn-reactive px-3 py-2 rounded-lg bg-slate-800 hover:bg-slate-900 text-white text-xs font-semibold cursor-pointer shrink-0">
                                    Assign AO
                                </button>
                            </form>
                        @else
                            <span class="text-xs text-slate-600">AO: <strong>{{ $app->assignedAo?->name ?? 'Belum di-assign' }}</strong></span>
                        @endif

                        @if (!empty($waLinks[$app->id]))
                            <a href="{{ $waLinks[$app->id] }}" target="_blank" rel="noopener"
                                class="btn-reactive w-full sm:w-auto px-4 py-2 rounded-lg bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-bold text-center">
                                Hubungi WA Customer
                            </a>
                        @endif
                    </div>
                </div>

                <!-- 3 Kolom Aksi Utama -->
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
                    <form action="{{ route('dashboard.followup.store', $app) }}" method="POST"
                        data-confirm-title="Simpan Catatan Follow-Up ({{ $app->ticket_code }})?"
                        data-confirm-body="Log komunikasi dan jadwal tindak lanjut akan dicatat ke riwayat pengajuan."
                        data-confirm-btn="Simpan Log"
                        class="rounded-lg bg-[#F8FAFC] border border-slate-200 p-4 space-y-2.5">
                        @csrf
                        <div class="text-xs font-bold uppercase tracking-wider text-[#072752]">1. Catat Follow-Up / Kontak</div>
                        <select name="method" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-xs text-slate-900">
                            <option value="whatsapp">WhatsApp</option>
                            <option value="telepon">Telepon</option>
                            <option value="survei_lapangan">Survei Lapangan</option>
                        </select>
                        <textarea name="summary" rows="2" required placeholder="Hasil komunikasi / jadwal temu survei..."
                            class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-xs text-slate-900 transition focus:border-[#0B3B78] focus:outline-none"></textarea>
                        <div>
                            <label class="block text-[11px] text-slate-500 mb-1">Jadwal Follow-Up / Survei Berikutnya (Opsional)</label>
                            <input type="datetime-local" name="next_follow_up_at"
                                class="w-full rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-xs text-slate-900">
                        </div>
                        <button type="submit" class="btn-reactive w-full rounded-lg bg-[#0B3B78] hover:bg-[#072752] text-white text-xs font-bold py-2.5 cursor-pointer">
                            Simpan Log Follow-Up
                        </button>
                    </form>

                    <form action="{{ route('dashboard.documents.store', $app) }}" method="POST" enctype="multipart/form-data"
                        data-confirm-title="Unggah Berkas Persyaratan ({{ $app->ticket_code }})?"
                        data-confirm-body="Berkas akan disimpan ke penyimpanan internal terproteksi dan dicatat status verifikasinya."
                        data-confirm-btn="Unggah Sekarang"
                        class="rounded-lg bg-[#F8FAFC] border border-slate-200 p-4 space-y-2.5">
                        @csrf
                        <div class="text-xs font-bold uppercase tracking-wider text-[#072752]">2. Upload &amp; Cek Berkas</div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                            <select name="document_type" class="rounded-lg border border-slate-300 bg-white px-2.5 py-2 text-xs text-slate-900">
                                <option value="KTP">KTP (Wajib)</option>
                                <option value="KK">KK</option>
                                <option value="SLIP_GAJI">Slip Gaji / Usaha</option>
                                <option value="UNIT_FOTO">Foto Unit / BPKB</option>
                            </select>
                            <select name="verification_status" class="rounded-lg border border-slate-300 bg-white px-2.5 py-2 text-xs text-slate-900">
                                <option value="valid">Valid</option>
                                <option value="pending">Pending</option>
                                <option value="rejected">Perlu Revisi</option>
                            </select>
                        </div>
                        <input type="file" name="document_file" required accept=".jpg,.jpeg,.png,.pdf"
                            class="w-full rounded-lg border border-slate-300 bg-white px-2.5 py-1.5 text-xs text-slate-700">
                        <input type="text" name="note" placeholder="Catatan pemeriksaan dokumen (opsional)..."
                            class="w-full rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-xs text-slate-900">
                        <button type="submit" class="btn-reactive w-full rounded-lg bg-[#0B3B78] hover:bg-[#072752] text-white text-xs font-bold py-2.5 cursor-pointer">
                            Upload Berkas
                        </button>
                    </form>

                    <form action="{{ route('dashboard.status.update', $app) }}" method="POST"
                        data-confirm-title="Konfirmasi Perubahan Tahap ({{ $app->ticket_code }})?"
                        data-confirm-body="Perubahan tahap akan dicatat ke dalam audit log dan langsung terlihat oleh calon debitur di halaman Cek Status."
                        data-confirm-btn="Ya, Proses Status"
                        data-confirm-tone="amber"
                        class="rounded-lg bg-amber-50/70 border border-amber-300 p-4 space-y-2.5">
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
                        <input type="text" name="note" placeholder="Catatan perubahan status / alasan keputusan..."
                            class="w-full rounded-lg border border-amber-300 bg-white px-3 py-2 text-xs text-slate-900 transition focus:border-[#0B3B78] focus:outline-none">
                        <button type="submit" class="btn-reactive w-full rounded-lg bg-[#F5B800] hover:bg-[#E0A800] text-[#072752] text-xs font-bold py-2.5 cursor-pointer">
                            Proses Perubahan Status
                        </button>
                    </form>
                </div>

                <!-- Riwayat Pembayaran Angsuran (Pasca-Persetujuan) -->
                @if ($app->status === 'APPROVED' || $app->payments->isNotEmpty())
                    <div class="rounded-lg border border-emerald-200 bg-emerald-50/40 p-4 space-y-3 text-xs">
                        <div class="flex flex-wrap items-center justify-between gap-2 border-b border-emerald-200/80 pb-2">
                            <div>
                                <span class="font-bold uppercase tracking-wider text-emerald-900">
                                    Riwayat Pembayaran Angsuran ({{ $paySummary['paid_count'] }} / {{ $paySummary['tenor_months'] }} Bulan)
                                </span>
                                <span class="block text-[11px] text-slate-600 mt-0.5">
                                    Total Terbayar: <strong class="text-emerald-900">Rp {{ number_format($paySummary['total_paid'], 0, ',', '.') }}</strong>
                                    @if ($paySummary['estimated_total_obligation'] > 0)
                                        • Sisa Estimasi Tagihan: <strong class="text-slate-900">Rp {{ number_format($paySummary['remaining_balance'], 0, ',', '.') }}</strong>
                                    @endif
                                    @if ($paySummary['monthly_installment'] > 0)
                                        • Estimasi Angsuran/Bln: <strong>Rp {{ number_format($paySummary['monthly_installment'], 0, ',', '.') }}</strong>
                                    @endif
                                </span>
                            </div>
                        </div>

                        @if ($app->status === 'APPROVED')
                            <form action="{{ route('dashboard.payments.store', $app) }}" method="POST"
                                data-confirm-title="Catat Pembayaran Angsuran ({{ $app->ticket_code }})?"
                                data-confirm-body="Data setoran angsuran akan ditambahkan ke riwayat pembayaran kontrak dan tampil pada halaman Cek Status."
                                data-confirm-btn="Simpan Pembayaran"
                                data-confirm-tone="emerald"
                                class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-2 bg-white p-3 rounded-lg border border-emerald-200">
                                @csrf
                                <input type="number" name="installment_number" required min="1" max="120"
                                    value="{{ $paySummary['paid_count'] + 1 }}" placeholder="Angsuran Ke-"
                                    class="rounded border border-slate-300 px-2.5 py-1.5 text-xs">
                                <input type="text" name="contract_number"
                                    value="{{ $app->payments->first()?->contract_number ?? 'KTR-' . $app->ticket_code }}"
                                    placeholder="No. Kontrak"
                                    class="rounded border border-slate-300 px-2.5 py-1.5 text-xs">
                                <select name="payment_channel" class="rounded border border-slate-300 px-2.5 py-1.5 text-xs">
                                    <option value="Virtual Account">Virtual Account</option>
                                    <option value="Kantor Cabang BAF">Kantor Cabang BAF</option>
                                    <option value="Gerai Retail">Gerai Retail</option>
                                    <option value="Transfer Bank">Transfer Bank</option>
                                </select>
                                <input type="number" name="amount_paid" required min="1000" step="1000"
                                    value="{{ $paySummary['monthly_installment'] > 0 ? $paySummary['monthly_installment'] : 1000000 }}" placeholder="Nominal Bayar (Rp)"
                                    class="rounded border border-slate-300 px-2.5 py-1.5 text-xs">
                                <input type="date" name="paid_at" required value="{{ now()->toDateString() }}"
                                    class="rounded border border-slate-300 px-2.5 py-1.5 text-xs">
                                <button type="submit" class="btn-reactive rounded bg-emerald-700 hover:bg-emerald-800 text-white font-bold px-3 py-1.5 text-xs cursor-pointer">
                                    + Catat Bayar
                                </button>
                            </form>
                        @endif

                        @if ($app->payments->isNotEmpty())
                            <div class="overflow-x-auto bg-white rounded-lg border border-slate-200">
                                <table class="w-full text-left border-collapse text-xs">
                                    <thead>
                                        <tr class="border-b border-slate-200 bg-slate-50 text-slate-700">
                                            <th class="py-2 px-3">Ke-</th>
                                            <th class="py-2 px-3">No. Kontrak</th>
                                            <th class="py-2 px-3">Kanal</th>
                                            <th class="py-2 px-3">Tanggal</th>
                                            <th class="py-2 px-3 text-right">Nominal</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-slate-100">
                                        @foreach ($app->payments as $pay)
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
                        @endif
                    </div>
                @endif

                <!-- Checklist Survei Kredit Lapangan -->
                <details class="rounded-lg border border-slate-300 bg-[#F4F7FB] p-4 transition">
                    <summary class="cursor-pointer text-xs font-bold uppercase tracking-wider text-[#072752] hover:text-[#0B3B78] transition">
                        Checklist Evaluasi Survei Kredit Lapangan ({{ $app->surveyReports->count() }} Laporan Tersimpan)
                    </summary>

                    <form action="{{ route('dashboard.survey.store', $app) }}" method="POST"
                        data-confirm-title="Simpan Laporan Survei Kredit ({{ $app->ticket_code }})?"
                        data-confirm-body="Data penghasilan terverifikasi dan rekomendasi kelayakan akan diperbarui pada berkas pengajuan."
                        data-confirm-btn="Simpan Laporan Survei"
                        class="mt-4 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 text-xs">
                        @csrf
                        <select name="identity_matched" class="rounded-lg border border-slate-300 bg-white px-3 py-2">
                            <option value="1">Identitas &amp; Domisili: Sesuai</option>
                            <option value="0">Identitas &amp; Domisili: Tidak Sesuai</option>
                        </select>
                        <select name="home_ownership" class="rounded-lg border border-slate-300 bg-white px-3 py-2">
                            <option value="Milik Sendiri">Status Rumah: Milik Sendiri</option>
                            <option value="Kontrak / Sewa">Status Rumah: Kontrak / Sewa</option>
                            <option value="Keluarga">Status Rumah: Milik Keluarga</option>
                        </select>
                        <input type="text" name="job_tenure" placeholder="Lama kerja/usaha (cth: 3 tahun)"
                            class="rounded-lg border border-slate-300 bg-white px-3 py-2">
                        <select name="recommendation" class="rounded-lg border border-slate-300 bg-white px-3 py-2">
                            <option value="LAYAK">Rekomendasi: LAYAK</option>
                            <option value="PERTIMBANGAN">Rekomendasi: PERTIMBANGAN</option>
                            <option value="TIDAK_LAYAK">Rekomendasi: TIDAK_LAYAK</option>
                        </select>
                        <input type="number" name="verified_monthly_income" required min="0" step="100000"
                            value="{{ $app->monthly_income ?? 4000000 }}" placeholder="Penghasilan Terverifikasi (Rp)"
                            class="rounded-lg border border-slate-300 bg-white px-3 py-2">
                        <input type="number" name="monthly_expenses" required min="0" step="100000"
                            value="1500000" placeholder="Pengeluaran Rutin/Bln (Rp)"
                            class="rounded-lg border border-slate-300 bg-white px-3 py-2">
                        <input type="text" name="survey_notes" required placeholder="Catatan observasi rumah, usaha, &amp; karakter..."
                            class="sm:col-span-2 rounded-lg border border-slate-300 bg-white px-3 py-2">
                        <div class="sm:col-span-2 lg:col-span-4">
                            <button type="submit" class="btn-reactive px-4 py-2 rounded-lg bg-[#072752] hover:bg-[#0B3B78] text-white font-bold cursor-pointer">
                                Simpan Hasil Survei Kredit
                            </button>
                        </div>
                    </form>

                    @if ($app->surveyReports->isNotEmpty())
                        <div class="mt-4 space-y-2 border-t border-slate-200 pt-3 text-xs">
                            @foreach ($app->surveyReports as $rep)
                                <div class="bg-white rounded border border-slate-200 p-3">
                                    <div class="flex flex-wrap justify-between gap-2 font-bold text-[#072752]">
                                        <span>Rekomendasi: {{ $rep->recommendation }} • Rumah: {{ $rep->home_ownership }}</span>
                                        <span class="text-slate-500 font-normal">Oleh {{ $rep->surveyor?->name }}</span>
                                    </div>
                                    <p class="text-slate-600 mt-1">
                                        Penghasilan: Rp {{ number_format($rep->verified_monthly_income, 0, ',', '.') }} •
                                        Pengeluaran: Rp {{ number_format($rep->monthly_expenses, 0, ',', '.') }} •
                                        Sisa Bersih: Rp {{ number_format($rep->net_surplus, 0, ',', '.') }}
                                    </p>
                                    <p class="text-slate-700 mt-1">{{ $rep->survey_notes }}</p>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </details>

                <!-- Dokumen & Audit Log -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 pt-1 text-xs">
                    <div class="rounded-lg border border-slate-200 bg-[#F8FAFC] p-4 space-y-2">
                        <div class="font-bold text-[#072752]">Dokumen Tersimpan ({{ $app->documents->count() }})</div>
                        @forelse ($app->documents as $doc)
                            <div class="flex flex-wrap items-center justify-between py-2 border-b border-slate-200/70 last:border-0 gap-2">
                                <div class="min-w-0">
                                    <span class="font-semibold text-slate-800">{{ $doc->document_type }}</span>
                                    <a href="{{ route('dashboard.documents.download', $doc) }}" class="ml-2 text-[#0B3B78] font-semibold hover:underline">Unduh</a>
                                </div>
                                <form action="{{ route('dashboard.documents.verify', $doc) }}" method="POST"
                                    data-confirm-title="Update Status Berkas {{ $doc->document_type }}?"
                                    data-confirm-body="Status verifikasi dokumen ini akan diperbarui pada berkas pengajuan."
                                    data-confirm-btn="Update Berkas"
                                    class="flex items-center gap-1.5">
                                    @csrf
                                    @method('PATCH')
                                    <select name="verification_status" class="rounded border border-slate-300 bg-white px-2 py-0.5 text-[11px]">
                                        <option value="valid" @selected($doc->verification_status === 'valid')>valid</option>
                                        <option value="pending" @selected($doc->verification_status === 'pending')>pending</option>
                                        <option value="rejected" @selected($doc->verification_status === 'rejected')>rejected</option>
                                    </select>
                                    <button type="submit" class="btn-reactive px-2 py-0.5 rounded bg-slate-800 text-white text-[11px] font-semibold cursor-pointer">
                                        Update
                                    </button>
                                </form>
                            </div>
                        @empty
                            <p class="text-slate-400">Belum ada berkas yang diunggah.</p>
                        @endforelse
                    </div>

                    <div class="rounded-lg border border-slate-200 bg-[#F8FAFC] p-4 space-y-2">
                        <div class="font-bold text-[#072752]">Riwayat Status &amp; Jadwal Follow-Up</div>
                        @foreach ($app->followUpLogs->take(2) as $log)
                            <div class="py-1.5 border-b border-slate-200/70 text-slate-600 break-words">
                                <span class="font-semibold text-[#0B3B78] uppercase">[{{ $log->method }}]</span> {{ $log->summary }}
                                @if ($log->next_follow_up_at)
                                    <span class="block text-[11px] font-semibold text-amber-800 mt-0.5">
                                        Jadwal berikutnya: {{ \Carbon\Carbon::parse($log->next_follow_up_at)->format('d M Y H:i') }}
                                    </span>
                                @endif
                            </div>
                        @endforeach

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
