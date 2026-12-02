@extends('layouts.app')

@section('title', ($category->exists ? 'Edit Kategori' : 'Tambah Kategori') . ' — Spendly')

@section('content')
<div class="max-w-xl mx-auto">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-zinc-900 tracking-tight">
                {{ $category->exists ? 'Edit Kategori' : 'Tambah Kategori' }}
            </h1>
            <p class="text-sm text-zinc-500 mt-1">Buat kategori agar transaksi lebih mudah dikelola.</p>
        </div>
        <a href="{{ route('categories.index') }}"
           class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-white border border-zinc-200 hover:bg-zinc-50 text-zinc-600 text-xs font-semibold transition">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>

    <div class="bg-white rounded-2xl border border-zinc-200 p-6 sm:p-8 shadow-sm">
        <form action="{{ $category->exists ? route('categories.update', $category) : route('categories.store') }}"
              method="POST" class="space-y-5">
            @csrf
            @if ($category->exists)
                @method('PUT')
            @endif

            <div>
                <label for="name" class="block text-xs font-semibold text-zinc-600 uppercase tracking-wider mb-1.5">Nama kategori</label>
                <input type="text" id="name" name="name" value="{{ old('name', $category->name) }}"
                       placeholder="Contoh: Belanja bulanan" maxlength="100" required
                       class="w-full rounded-xl border border-zinc-200 px-3.5 py-2.5 text-sm focus:border-zinc-500 focus:ring-2 focus:ring-zinc-200 outline-none">
                @error('name') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="type" class="block text-xs font-semibold text-zinc-600 uppercase tracking-wider mb-1.5">Jenis kategori</label>
                <select id="type" name="type" required
                        class="w-full rounded-xl border border-zinc-200 px-3.5 py-2.5 text-sm bg-white focus:border-zinc-500 focus:ring-2 focus:ring-zinc-200 outline-none">
                    <option value="">Pilih jenis kategori</option>
                    <option value="expense" {{ old('type', $category->type) === 'expense' ? 'selected' : '' }}>Pengeluaran</option>
                    <option value="income" {{ old('type', $category->type) === 'income' ? 'selected' : '' }}>Pemasukan</option>
                </select>
                @error('type') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="pt-4 border-t border-zinc-100 flex justify-end gap-2.5">
                <a href="{{ route('categories.index') }}"
                   class="px-4 py-2.5 rounded-xl bg-zinc-100 hover:bg-zinc-200 text-zinc-600 text-sm font-semibold transition">
                    Batal
                </a>
                <button type="submit"
                        class="inline-flex items-center gap-1.5 px-5 py-2.5 rounded-xl bg-zinc-900 hover:bg-zinc-800 text-white text-sm font-semibold transition shadow-sm">
                    <i class="bi bi-check-lg"></i>
                    {{ $category->exists ? 'Simpan perubahan' : 'Simpan kategori' }}
                </button>
            </div>
        </form>
    </div>
</div>
@endsection