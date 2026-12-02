@extends('layouts.app')

@section('title', (isset($entry) ? 'Edit Jurnal' : 'Jurnal Baru') . ' — Spendly')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="mb-5">
        <a href="{{ isset($entry) ? route('journal.show', $entry->id) : route('journal.index') }}"
           class="inline-flex items-center gap-1.5 text-sm font-medium text-zinc-500 hover:text-zinc-900">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>

    <div class="mb-6">
        <h1 class="text-2xl font-bold text-zinc-900 tracking-tight">
            {{ isset($entry) ? 'Edit Catatan' : 'Catatan Jurnal Baru' }}
        </h1>
        <p class="text-sm text-zinc-500 mt-1">Tulis refleksi atau rencana keuanganmu.</p>
    </div>

    <div class="bg-white rounded-2xl border border-zinc-200 p-6 sm:p-8 shadow-sm">
        <form action="{{ isset($entry) ? route('journal.update', $entry->id) : route('journal.store') }}"
              method="POST" class="space-y-5">
            @csrf
            @if (isset($entry))
                @method('PUT')
            @endif

            <div>
                <label for="title" class="block text-xs font-semibold text-zinc-600 uppercase tracking-wider mb-1.5">Judul catatan</label>
                <input type="text" id="title" name="title" maxlength="255"
                       placeholder="Contoh: Evaluasi pengeluaran November"
                       value="{{ old('title', $entry->title ?? '') }}" required
                       class="w-full rounded-xl border border-zinc-200 px-3.5 py-2.5 text-sm focus:border-zinc-500 focus:ring-2 focus:ring-zinc-200 outline-none">
                @error('title') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="journal-editor" class="block text-xs font-semibold text-zinc-600 uppercase tracking-wider mb-1.5">Isi catatan</label>
                <textarea id="journal-editor" name="content" rows="10" required
                          class="w-full rounded-xl border border-zinc-200 px-3.5 py-2.5 text-sm focus:border-zinc-500 focus:ring-2 focus:ring-zinc-200 outline-none">{{ old('content', $entry->content ?? '') }}</textarea>
                @error('content') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="pt-4 border-t border-zinc-100 flex justify-end gap-2.5">
                <a href="{{ isset($entry) ? route('journal.show', $entry->id) : route('journal.index') }}"
                   class="px-4 py-2.5 rounded-xl bg-zinc-100 hover:bg-zinc-200 text-zinc-600 text-sm font-semibold transition">
                    Batal
                </a>
                <button type="submit"
                        class="inline-flex items-center gap-1.5 px-5 py-2.5 rounded-xl bg-zinc-900 hover:bg-zinc-800 text-white text-sm font-semibold transition shadow-sm">
                    <i class="bi bi-save"></i>
                    {{ isset($entry) ? 'Simpan perubahan' : 'Simpan catatan' }}
                </button>
            </div>
        </form>
    </div>
</div>
@endsection