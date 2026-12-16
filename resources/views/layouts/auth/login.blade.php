@extends('layouts.public')

@section('title', 'Login Staff AO & Supervisor - BAF Pontianak')

@section('content')
<div class="max-w-md mx-auto">
    <div class="bg-white rounded-3xl shadow-xl shadow-slate-200/70 border border-slate-200/80 overflow-hidden">
        <div class="bg-gradient-to-r from-slate-900 via-blue-950 to-slate-900 p-7 text-white">
            <span class="inline-block text-[11px] uppercase tracking-widest text-amber-300 font-semibold mb-1">Portal Internal</span>
            <h1 class="text-2xl font-bold">Masuk Akun Petugas</h1>
            <p class="text-slate-300 text-sm mt-1">Kelola prospek, verifikasi berkas, dan persetujuan kredit cabang.</p>
        </div>

        <div class="p-7">
            @if ($errors->any())
                <div class="mb-5 rounded-2xl bg-rose-50 border border-rose-200 p-4 text-sm text-rose-700">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('login.post') }}" method="POST" class="space-y-4">
                @csrf

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Email Staff</label>
                    <input type="email" name="email" value="{{ old('email') }}" required autofocus
                        placeholder="ao.kota@baf-ptk.test"
                        class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm focus:border-blue-700 focus:outline-none">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Kata Sandi</label>
                    <input type="password" name="password" required
                        placeholder="••••••••••••"
                        class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm focus:border-blue-700 focus:outline-none">
                </div>

                <label class="flex items-center gap-2 text-sm text-slate-600">
                    <input type="checkbox" name="remember" class="rounded border-slate-300">
                    Ingat sesi login
                </label>

                <button type="submit"
                    class="w-full py-3.5 px-5 rounded-xl bg-slate-900 hover:bg-blue-950 text-amber-300 font-bold text-sm tracking-wide transition shadow-md cursor-pointer">
                    Masuk ke Dashboard
                </button>
            </form>

            <div class="mt-6 pt-5 border-t border-slate-100 text-xs text-slate-500 space-y-1.5">
                <p class="font-semibold text-slate-700">Akun Demo Seeder (Password: <code class="bg-slate-100 px-1.5 py-0.5 rounded">password123</code>):</p>
                <p>• Supervisor: <code class="text-slate-700">supervisor@baf-ptk.test</code></p>
                <p>• AO Pontianak Kota: <code class="text-slate-700">ao.kota@baf-ptk.test</code></p>
                <p>• AO Pontianak Barat: <code class="text-slate-700">ao.barat@baf-ptk.test</code></p>
            </div>
        </div>
    </div>
</div>
@endsection
