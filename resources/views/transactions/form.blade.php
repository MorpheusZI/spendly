@extends('layouts.app')

@section('title', ($transaction->exists ? 'Edit Transaksi' : 'Tambah Transaksi') . ' — Spendly')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-zinc-900 tracking-tight">
                {{ $transaction->exists ? 'Edit Transaksi' : 'Tambah Transaksi' }}
            </h1>
            <p class="text-sm text-zinc-500 mt-1">Catat uang masuk atau uang keluar.</p>
        </div>
        <a href="{{ route('transactions.index') }}"
           class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-white border border-zinc-200 hover:bg-zinc-50 text-zinc-600 text-xs font-semibold transition">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>

    <div class="bg-white rounded-2xl border border-zinc-200 p-6 sm:p-8 shadow-sm">
        <form action="{{ $transaction->exists ? route('transactions.update', $transaction) : route('transactions.store') }}"
              method="POST" enctype="multipart/form-data" class="space-y-5">
            @csrf
            @if ($transaction->exists)
                @method('PUT')
            @endif

            <div>
                <label class="block text-xs font-semibold text-zinc-600 uppercase tracking-wider mb-2">Jenis transaksi</label>
                <div class="grid grid-cols-2 gap-3">
                    <label class="cursor-pointer">
                        <input type="radio" name="type" value="income" class="peer sr-only"
                               {{ old('type', $transaction->type) === 'income' ? 'checked' : '' }} required>
                        <div class="flex items-center justify-center gap-2 py-3 px-4 rounded-xl border border-zinc-200 text-sm font-semibold text-zinc-600 peer-checked:border-emerald-600 peer-checked:bg-emerald-50 peer-checked:text-emerald-700 transition">
                            <i class="bi bi-arrow-up-right"></i> Pemasukan
                        </div>
                    </label>

                    <label class="cursor-pointer">
                        <input type="radio" name="type" value="expense" class="peer sr-only"
                               {{ old('type', $transaction->type ?: 'expense') === 'expense' ? 'checked' : '' }} required>
                        <div class="flex items-center justify-center gap-2 py-3 px-4 rounded-xl border border-zinc-200 text-sm font-semibold text-zinc-600 peer-checked:border-rose-600 peer-checked:bg-rose-50 peer-checked:text-rose-700 transition">
                            <i class="bi bi-arrow-down-left"></i> Pengeluaran
                        </div>
                    </label>
                </div>
                @error('type') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="amount" class="block text-xs font-semibold text-zinc-600 uppercase tracking-wider mb-1.5">Nominal</label>
                <div class="flex rounded-xl border border-zinc-200 overflow-hidden focus-within:border-zinc-500 focus-within:ring-2 focus-within:ring-zinc-200">
                    <span class="px-4 py-2.5 bg-zinc-50 text-zinc-500 text-sm font-semibold border-r border-zinc-200">Rp</span>
                    <input type="number" name="amount" id="amount" value="{{ old('amount', $transaction->amount) }}"
                           placeholder="0" min="0.01" step="0.01" max="9999999999999.99" required
                           class="w-full px-3.5 py-2.5 text-sm font-semibold text-zinc-900 outline-none">
                </div>
                <p class="text-xs text-zinc-400 mt-1">Masukkan nominal transaksi dalam Rupiah.</p>
                @error('amount') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="category_id" class="block text-xs font-semibold text-zinc-600 uppercase tracking-wider mb-1.5">Kategori</label>
                <select name="category_id" id="category_id" required
                        class="w-full rounded-xl border border-zinc-200 px-3.5 py-2.5 text-sm bg-white focus:border-zinc-500 focus:ring-2 focus:ring-zinc-200 outline-none">
                    <option value="">Pilih kategori</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" data-category-type="{{ $category->type }}"
                            {{ (string) old('category_id', $transaction->category_id) === (string) $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
                @error('category_id') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="date" class="block text-xs font-semibold text-zinc-600 uppercase tracking-wider mb-1.5">Tanggal transaksi</label>
                <input type="date" name="date" id="date"
                       value="{{ old('date', $transaction->date?->format('Y-m-d') ?? now()->toDateString()) }}" required
                       class="w-full rounded-xl border border-zinc-200 px-3.5 py-2.5 text-sm focus:border-zinc-500 focus:ring-2 focus:ring-zinc-200 outline-none">
                @error('date') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="description" class="block text-xs font-semibold text-zinc-600 uppercase tracking-wider mb-1.5">
                    Deskripsi <span class="text-zinc-400 font-normal lowercase">(opsional)</span>
                </label>
                <textarea name="description" id="description" rows="3"
                          placeholder="Contoh: makan siang, beli kopi, gaji bulanan..."
                          class="w-full rounded-xl border border-zinc-200 px-3.5 py-2.5 text-sm focus:border-zinc-500 focus:ring-2 focus:ring-zinc-200 outline-none">{{ old('description', $transaction->description) }}</textarea>
                @error('description') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="receipt" class="block text-xs font-semibold text-zinc-600 uppercase tracking-wider mb-1.5">
                    Foto struk <span class="text-zinc-400 font-normal lowercase">(opsional)</span>
                </label>
                <input type="file" name="receipt" id="receipt" accept=".jpg,.jpeg,.png,.webp"
                       class="w-full rounded-xl border border-zinc-200 px-3 py-2 text-sm text-zinc-600 file:mr-3 file:py-1 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-zinc-100 file:text-zinc-800">
                <p class="text-xs text-zinc-400 mt-1">JPG, PNG, WEBP — maksimal 5 MB.</p>
                @error('receipt') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror

                @if ($transaction->receipt_image_path)
                    <div class="mt-2.5">
                        <a href="{{ route('transactions.receipt', $transaction) }}" target="_blank"
                           class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-zinc-100 hover:bg-zinc-200 text-xs font-medium text-zinc-700">
                            <i class="bi bi-image"></i> Lihat struk saat ini
                        </a>
                    </div>
                @endif
            </div>

            <div class="pt-4 border-t border-zinc-100 flex justify-end gap-2.5">
                <a href="{{ route('transactions.index') }}"
                   class="px-4 py-2.5 rounded-xl bg-zinc-100 hover:bg-zinc-200 text-zinc-600 text-sm font-semibold transition">
                    Batal
                </a>
                <button type="submit"
                        class="inline-flex items-center gap-1.5 px-5 py-2.5 rounded-xl bg-zinc-900 hover:bg-zinc-800 text-white text-sm font-semibold transition shadow-sm">
                    <i class="bi bi-check-lg"></i>
                    {{ $transaction->exists ? 'Simpan perubahan' : 'Simpan transaksi' }}
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const typeInputs = document.querySelectorAll('input[name="type"]');
        const categorySelect = document.getElementById('category_id');

        function updateCategories() {
            const selectedType = document.querySelector('input[name="type"]:checked')?.value;
            Array.from(categorySelect.options).forEach(function (option) {
                if (!option.value) {
                    option.hidden = false;
                    return;
                }
                option.hidden = option.dataset.categoryType !== selectedType;
            });

            const selectedOption = categorySelect.selectedOptions[0];
            if (selectedOption && selectedOption.value && selectedOption.dataset.categoryType !== selectedType) {
                categorySelect.value = '';
            }
        }

        typeInputs.forEach(input => input.addEventListener('change', updateCategories));
        updateCategories();
    });
</script>
@endpush