@extends('layouts.app')
@section('title', $entry->title . ' — Spendly')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
        <a href="{{ route('journal.index') }}" class="text-sm font-medium text-zinc-500 hover:text-zinc-900">
            &larr; Kembali ke Daftar Jurnal
        </a>

        <div class="flex items-center gap-2">
            @if (Route::has('journal.export-pdf'))
                <a href="{{ route('journal.export-pdf', $entry->id) }}"
                   class="px-3.5 py-2 rounded-xl bg-zinc-900 text-white hover:bg-zinc-800 text-xs font-semibold transition">
                    Unduh PDF
                </a>
            @endif
            <a href="{{ route('journal.edit', $entry->id) }}"
               class="px-3.5 py-2 rounded-xl bg-white border border-zinc-200 hover:bg-zinc-50 text-zinc-700 text-xs font-semibold transition">
                Edit Jurnal
            </a>
        </div>
    </div>

    <article class="bg-white rounded-2xl border border-zinc-200 p-6 sm:p-10 shadow-sm">
        <header class="border-b border-zinc-100 pb-5 mb-6">
            <p class="text-xs font-medium text-zinc-400 mb-2">
                Dibuat pada {{ $entry->created_at->format('d F Y, H:i') }}
            </p>
            <h1 class="text-2xl sm:text-3xl font-bold text-zinc-900 leading-snug">
                {{ $entry->title }}
            </h1>
        </header>

        <div class="prose prose-zinc max-w-none text-zinc-700 leading-relaxed space-y-4">
            {!! $entry->content !!}
        </div>
    </article>
</div>
@endsection