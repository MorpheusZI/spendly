@extends('layouts.app')
@section('title', 'Daftar — Spendly')

@section('content')
<div class="min-h-[78vh] flex items-center justify-center">
    <div class="w-full max-w-md bg-white rounded-2xl border border-zinc-200 shadow-sm p-8">
        <div class="text-center mb-7">
            <div class="w-12 h-12 rounded-2xl bg-zinc-900 text-white font-bold text-xl flex items-center justify-center mx-auto mb-3">
                S
            </div>
            <h1 class="text-xl font-bold text-zinc-900">Buat Akun Baru</h1>
            <p class="text-sm text-zinc-500 mt-1">Mulai catat pemasukan dan pengeluaranmu</p>
        </div>

        <form method="POST" action="{{ route('register') }}" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-zinc-600 uppercase tracking-wider mb-1.5">Nama Lengkap</label>
                <input type="text" name="name" value="{{ old('name') }}" required
                       class="w-full rounded-xl border border-zinc-200 px-3.5 py-2.5 text-sm focus:border-zinc-500 focus:ring-2 focus:ring-zinc-200 outline-none transition"
                       placeholder="Mega Amalia">
            </div>

            <div>
                <label class="block text-xs font-semibold text-zinc-600 uppercase tracking-wider mb-1.5">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required
                       class="w-full rounded-xl border border-zinc-200 px-3.5 py-2.5 text-sm focus:border-zinc-500 focus:ring-2 focus:ring-zinc-200 outline-none transition"
                       placeholder="nama@email.com">
            </div>

            <div>
                <label class="block text-xs font-semibold text-zinc-600 uppercase tracking-wider mb-1.5">Password</label>
                <input type="password" name="password" required
                       class="w-full rounded-xl border border-zinc-200 px-3.5 py-2.5 text-sm focus:border-zinc-500 focus:ring-2 focus:ring-zinc-200 outline-none transition"
                       placeholder="Minimal 8 karakter">
            </div>

            <div>
                <label class="block text-xs font-semibold text-zinc-600 uppercase tracking-wider mb-1.5">Konfirmasi Password</label>
                <input type="password" name="password_confirmation" required
                       class="w-full rounded-xl border border-zinc-200 px-3.5 py-2.5 text-sm focus:border-zinc-500 focus:ring-2 focus:ring-zinc-200 outline-none transition"
                       placeholder="Ulangi password">
            </div>

            <button type="submit"
                    class="w-full bg-zinc-900 hover:bg-zinc-800 text-white font-semibold text-sm py-2.5 rounded-xl transition shadow-sm">
                Daftar
            </button>
        </form>

        <p class="text-center text-xs text-zinc-500 mt-6">
            Sudah punya akun?
            <a href="{{ route('login') }}" class="font-semibold text-zinc-900 hover:underline">Masuk di sini</a>
        </p>
    </div>
</div>
@endsection