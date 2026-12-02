@extends('layouts.app')
@section('title', 'Masuk — Spendly')

@section('content')
<div class="min-h-[78vh] flex items-center justify-center">
    <div class="w-full max-w-md bg-white rounded-2xl border border-zinc-200 shadow-sm p-8">
        <div class="text-center mb-7">
            <div class="w-12 h-12 rounded-2xl bg-zinc-900 text-white font-bold text-xl flex items-center justify-center mx-auto mb-3">
                S
            </div>
            <h1 class="text-xl font-bold text-zinc-900">Selamat Datang Kembali</h1>
            <p class="text-sm text-zinc-500 mt-1">Masuk untuk mengelola catatan keuanganmu</p>
        </div>

        <form method="POST" action="{{ route('login') }}" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-zinc-600 uppercase tracking-wider mb-1.5">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required autofocus
                       class="w-full rounded-xl border border-zinc-200 px-3.5 py-2.5 text-sm focus:border-zinc-500 focus:ring-2 focus:ring-zinc-200 outline-none transition"
                       placeholder="nama@email.com">
            </div>

            <div>
                <label class="block text-xs font-semibold text-zinc-600 uppercase tracking-wider mb-1.5">Password</label>
                <div class="relative">
                    <input type="password" id="loginPassword" name="password" required
                           class="w-full rounded-xl border border-zinc-200 px-3.5 py-2.5 text-sm focus:border-zinc-500 focus:ring-2 focus:ring-zinc-200 outline-none transition pr-16"
                           placeholder="••••••••">
                    <button type="button" onclick="togglePass('loginPassword', this)"
                            class="absolute right-3 top-1/2 -translate-y-1/2 text-xs font-medium text-zinc-400 hover:text-zinc-800">
                        Lihat
                    </button>
                </div>
            </div>

            <div class="flex items-center justify-between text-xs">
                <label class="inline-flex items-center gap-2 text-zinc-600 cursor-pointer">
                    <input type="checkbox" name="remember" class="rounded border-zinc-300 text-zinc-900 focus:ring-zinc-500">
                    <span>Ingat saya</span>
                </label>
            </div>

            <button type="submit"
                    class="w-full bg-zinc-900 hover:bg-zinc-800 text-white font-semibold text-sm py-2.5 rounded-xl transition shadow-sm">
                Masuk
            </button>
        </form>

        <p class="text-center text-xs text-zinc-500 mt-6">
            Belum punya akun?
            <a href="{{ route('register') }}" class="font-semibold text-zinc-900 hover:underline">Daftar sekarang</a>
        </p>
    </div>
</div>

<script>
function togglePass(id, btn) {
    const input = document.getElementById(id);
    if (input.type === 'password') {
        input.type = 'text';
        btn.textContent = 'Sembunyi';
    } else {
        input.type = 'password';
        btn.textContent = 'Lihat';
    }
}
</script>
@endsection