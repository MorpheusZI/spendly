@extends('layouts.app')

@section('title', 'Laporan PDF — Spendly')

@section('content')
<div class="max-w-xl mx-auto">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-zinc-900 tracking-tight">Laporan Keuangan</h1>
        <p class="text-sm text-zinc-500 mt-1">Download ringkasan dan riwayat keuanganmu dalam PDF.</p>
    </div>

    <div class="bg-white rounded-2xl border border-zinc-200 p-6 sm:p-8 shadow-sm">
        <div class="w-12 h-12 rounded-2xl bg-zinc-100 text-zinc-800 flex items-center justify-center text-xl mb-4">
            <i class="bi bi-file-earmark-pdf"></i>
        </div>

        <h2 class="text-lg font-bold text-zinc-900">Export laporan PDF</h2>
        <p class="text-sm text-zinc-500 mt-1 mb-6">Pilih periode laporan yang ingin kamu download.</p>

        <form action="{{ route('reports.download') }}" method="GET" class="space-y-4">
            <div>
                <label for="start_date" class="block text-xs font-semibold text-zinc-600 uppercase tracking-wider mb-1.5">Tanggal mulai</label>
                <input type="date" id="start_date" name="start_date" value="{{ old('start_date') }}" required
                       class="w-full rounded-xl border border-zinc-200 px-3.5 py-2.5 text-sm focus:border-zinc-500 focus:ring-2 focus:ring-zinc-200 outline-none">
                @error('start_date') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="end_date" class="block text-xs font-semibold text-zinc-600 uppercase tracking-wider mb-1.5">Tanggal akhir</label>
                <input type="date" id="end_date" name="end_date" value="{{ old('end_date') }}" required
                       class="w-full rounded-xl border border-zinc-200 px-3.5 py-2.5 text-sm focus:border-zinc-500 focus:ring-2 focus:ring-zinc-200 outline-none">
                @error('end_date') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <button type="submit"
                    class="w-full inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl bg-zinc-900 hover:bg-zinc-800 text-white text-sm font-semibold transition shadow-sm mt-2">
                <i class="bi bi-download"></i>
                <span>Download PDF</span>
            </button>
        </form>
    </div>
</div>
@endsection