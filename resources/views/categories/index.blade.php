@extends('layouts.app')

@section('title', 'Kategori — Spendly')

@section('content')
<div class="space-y-8">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-zinc-900 tracking-tight">Kategori</h1>
            <p class="text-sm text-zinc-500 mt-1">Kelola kategori pemasukan dan pengeluaranmu.</p>
        </div>
        <a href="{{ route('categories.create') }}"
           class="inline-flex items-center justify-center gap-1.5 px-4 py-2.5 rounded-xl bg-zinc-900 hover:bg-zinc-800 text-white text-sm font-semibold transition shadow-sm">
            <i class="bi bi-plus-lg"></i>
            <span>Tambah kategori</span>
        </a>
    </div>

    <section class="space-y-4">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-lg font-bold text-zinc-900">Pengeluaran</h2>
                <p class="text-xs text-zinc-400">Kategori untuk mencatat uang keluar.</p>
            </div>
            <span class="px-3 py-1 rounded-full text-xs font-semibold bg-zinc-100 text-zinc-700 border border-zinc-200">
                {{ $expenseCategories->count() }} kategori
            </span>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
            @forelse ($expenseCategories as $category)
                <div class="bg-white rounded-2xl border border-zinc-200 p-4 flex items-center justify-between gap-3 shadow-sm">
                    <div class="flex items-center gap-3 min-w-0">
                        <span class="w-10 h-10 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center shrink-0">
                            <i class="bi bi-arrow-down-left"></i>
                        </span>
                        <div class="min-w-0">
                            <p class="text-sm font-bold text-zinc-800 truncate">{{ $category->name }}</p>
                            <p class="text-xs text-zinc-400">{{ $category->user_id === null ? 'Kategori default' : 'Kategori pribadi' }}</p>
                        </div>
                    </div>

                    @if ($category->user_id !== null)
                        <div class="flex items-center gap-1 shrink-0">
                            <a href="{{ route('categories.edit', $category) }}" title="Edit"
                               class="p-2 rounded-lg bg-zinc-100 hover:bg-zinc-200 text-zinc-600 transition">
                                <i class="bi bi-pencil text-xs"></i>
                            </a>
                            <form action="{{ route('categories.destroy', $category) }}" method="POST"
                                  onsubmit="return confirm('Yakin ingin menghapus kategori ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" title="Hapus"
                                        class="p-2 rounded-lg bg-zinc-100 hover:bg-rose-100 text-zinc-600 hover:text-rose-600 transition">
                                    <i class="bi bi-trash text-xs"></i>
                                </button>
                            </form>
                        </div>
                    @else
                        <span class="px-2.5 py-1 rounded-lg bg-zinc-100 text-zinc-500 text-[11px] font-medium shrink-0">Default</span>
                    @endif
                </div>
            @empty
                <div class="col-span-full bg-white rounded-2xl border border-zinc-200 p-8 text-center text-sm text-zinc-500">
                    Belum ada kategori pengeluaran.
                </div>
            @endforelse
        </div>
    </section>

    <section class="space-y-4">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-lg font-bold text-zinc-900">Pemasukan</h2>
                <p class="text-xs text-zinc-400">Kategori untuk mencatat uang masuk.</p>
            </div>
            <span class="px-3 py-1 rounded-full text-xs font-semibold bg-zinc-100 text-zinc-700 border border-zinc-200">
                {{ $incomeCategories->count() }} kategori
            </span>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
            @forelse ($incomeCategories as $category)
                <div class="bg-white rounded-2xl border border-zinc-200 p-4 flex items-center justify-between gap-3 shadow-sm">
                    <div class="flex items-center gap-3 min-w-0">
                        <span class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                            <i class="bi bi-arrow-up-right"></i>
                        </span>
                        <div class="min-w-0">
                            <p class="text-sm font-bold text-zinc-800 truncate">{{ $category->name }}</p>
                            <p class="text-xs text-zinc-400">{{ $category->user_id === null ? 'Kategori default' : 'Kategori pribadi' }}</p>
                        </div>
                    </div>

                    @if ($category->user_id !== null)
                        <div class="flex items-center gap-1 shrink-0">
                            <a href="{{ route('categories.edit', $category) }}" title="Edit"
                               class="p-2 rounded-lg bg-zinc-100 hover:bg-zinc-200 text-zinc-600 transition">
                                <i class="bi bi-pencil text-xs"></i>
                            </a>
                            <form action="{{ route('categories.destroy', $category) }}" method="POST"
                                  onsubmit="return confirm('Yakin ingin menghapus kategori ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" title="Hapus"
                                        class="p-2 rounded-lg bg-zinc-100 hover:bg-rose-100 text-zinc-600 hover:text-rose-600 transition">
                                    <i class="bi bi-trash text-xs"></i>
                                </button>
                            </form>
                        </div>
                    @else
                        <span class="px-2.5 py-1 rounded-lg bg-zinc-100 text-zinc-500 text-[11px] font-medium shrink-0">Default</span>
                    @endif
                </div>
            @empty
                <div class="col-span-full bg-white rounded-2xl border border-zinc-200 p-8 text-center text-sm text-zinc-500">
                    Belum ada kategori pemasukan.
                </div>
            @endforelse
        </div>
    </section>
</div>
@endsection