@extends('layouts.public')

@section('title', 'Login Petugas AO & Supervisor - BAF Kalimantan Barat')

@section('content')
<div class="max-w-md mx-auto px-4 sm:px-6 py-8 sm:py-12">
    <div class="bg-white rounded-lg shadow-sm border border-slate-300 overflow-hidden card-reactive gsap-stagger">
        <div class="bg-[#072752] border-b-4 border-[#F5B800] p-6 sm:p-7 text-white">
            <span class="inline-block text-[11px] uppercase tracking-widest text-[#FCD34D] font-bold mb-1">Portal Internal Cabang</span>
            <h1 class="font-editorial text-2xl font-normal">Masuk Akun Petugas</h1>
            <p class="text-slate-300 text-xs sm:text-sm mt-1">Kelola prospek, survei lapangan, verifikasi berkas, dan persetujuan kredit.</p>
        </div>

        <div class="p-6 sm:p-7">
            @if ($errors->any())
                <div class="mb-5 rounded-lg bg-red-50 border border-red-200 p-4 text-xs sm:text-sm text-red-800 anim-fade-in">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('login.post') }}" method="POST" class="space-y-4">
                @csrf

                <div>
                    <label class="block text-xs uppercase tracking-wider font-semibold text-slate-700 mb-1.5">Email Petugas</label>
                    <input type="email" name="email" value="{{ old('email') }}" required autofocus
                        placeholder="ao.pontianak@baf-kalbar.test"
                        class="w-full rounded-lg border border-slate-300 bg-[#F8FAFC] px-4 py-3 text-sm text-slate-900 transition focus:border-[#0B3B78] focus:bg-white focus:outline-none">
                </div>

                <div>
                    <label class="block text-xs uppercase tracking-wider font-semibold text-slate-700 mb-1.5">Kata Sandi</label>
                    <input type="password" name="password" required
                        placeholder="••••••••••••"
                        class="w-full rounded-lg border border-slate-300 bg-[#F8FAFC] px-4 py-3 text-sm text-slate-900 transition focus:border-[#0B3B78] focus:bg-white focus:outline-none">
                </div>

                <label class="flex items-center gap-2 text-xs sm:text-sm text-slate-600 cursor-pointer">
                    <input type="checkbox" name="remember" class="rounded border-slate-300">
                    Ingat sesi login
                </label>

                <button type="submit"
                    class="btn-reactive w-full py-3.5 px-5 rounded-lg bg-[#0B3B78] hover:bg-[#072752] text-white font-bold text-sm tracking-wide cursor-pointer">
                    Masuk ke Workspace
                </button>
            </form>

            <div class="mt-6 pt-5 border-t border-slate-200 text-xs text-slate-600 space-y-1.5 break-words">
                <p class="font-bold text-[#072752]">Akun Uji Coba Seeder (Password: <code class="bg-slate-100 px-1.5 py-0.5 rounded">password123</code>):</p>
                <p>• Supervisor: <code class="text-slate-800">supervisor@baf-kalbar.test</code></p>
                <p>• AO Pontianak: <code class="text-slate-800">ao.pontianak@baf-kalbar.test</code></p>
                <p>• AO Singkawang: <code class="text-slate-800">ao.singkawang@baf-kalbar.test</code></p>
            </div>
        </div>
    </div>
</div>
@endsection
