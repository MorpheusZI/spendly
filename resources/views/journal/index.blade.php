@extends('layouts.app')
@section('title', 'Jurnal Keuangan — Spendly')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
    <div>
        <h1 class="text-2xl font-bold text-zinc-900 tracking-tight">Jurnal Keuangan</h1>
        <p class="text-sm text-zinc-500 mt-1">Catatan evaluasi dan perencanaan keuangan pribadimu</p>
    </div>
    <a href="{{ route('journal.create') }}"
       class="inline-flex items-center justify-center px-4 py-2.5 rounded-xl bg-zinc-900 hover:bg-zinc-800 text-white text-sm font-semibold transition shadow-sm">
        + Tulis Jurnal Baru
    </a>
</div>

@if ($entries->isEmpty())
    <div class="bg-white rounded-2xl border border-zinc-200 p-12 text-center">
        <p class="text-zinc-800 font-semibold">Belum ada catatan jurnal</p>
        <p class="text-sm text-zinc-400 mt-1 mb-5">Mulai tulis catatan evaluasi keuangan atau target tabunganmu.</p>
        <a href="{{ route('journal.create') }}" class="inline-flex px-4 py-2 rounded-xl bg-zinc-100 text-zinc-800 text-sm font-semibold hover:bg-zinc-200 transition">
            Buat Jurnal Pertama
        </a>
    </div>
@else
    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
        @foreach ($entries as $entry)
            <div class="bg-white rounded-2xl border border-zinc-200 p-6 hover:border-zinc-400 transition flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between text-xs text-zinc-400 mb-2">
                        <span>{{ $entry->created_at->format('d M Y, H:i') }}</span>
                    </div>
                    <h2 class="text-lg font-bold text-zinc-900 line-clamp-1">
                        <a href="{{ route('journal.show', $entry->id) }}" class="hover:underline">
                            {{ $entry->title }}
                        </a>
                    </h2>
                    <p class="text-sm text-zinc-500 mt-2 line-clamp-3 leading-relaxed">
                        {{ Str::limit(strip_tags($entry->content), 150) }}
                    </p>
                </div>

                <div class="mt-5 pt-4 border-t border-zinc-100 flex items-center justify-between gap-2">
                    <div class="flex items-center gap-3 text-xs font-semibold">
                        <a href="{{ route('journal.show', $entry->id) }}" class="text-zinc-900 hover:underline">Baca</a>
                        <a href="{{ route('journal.edit', $entry->id) }}" class="text-zinc-500 hover:text-zinc-900">Edit</a>
                        @if (Route::has('journal.export-pdf'))
                            <a href="{{ route('journal.export-pdf', $entry->id) }}" class="text-emerald-600 hover:underline">Ekspor PDF</a>
                        @endif
                    </div>

                    <form method="POST" action="{{ route('journal.destroy', $entry->id) }}" onsubmit="return confirm('Hapus catatan jurnal ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-xs font-medium text-zinc-400 hover:text-rose-600">Hapus</button>
                    </form>
                </div>
            </div>
        @endforeach
    </div>

    <div class="mt-6">
        {{ $entries->links() }}
    </div>
@endif
@endsection