@extends('layouts.app')

@section('title', 'Transaksi — Spendly')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-zinc-900 tracking-tight">Transaksi</h1>
            <p class="text-sm text-zinc-500 mt-1">Catat dan pantau pemasukan serta pengeluaranmu.</p>
        </div>
        <a href="{{ route('transactions.create') }}"
           class="inline-flex items-center justify-center gap-1.5 px-4 py-2.5 rounded-xl bg-zinc-900 hover:bg-zinc-800 text-white text-sm font-semibold transition shadow-sm">
            <i class="bi bi-plus-lg"></i>
            <span>Tambah transaksi</span>
        </a>
    </div>

    @if (session('error'))
        <div class="rounded-xl bg-rose-50 border border-rose-200 px-4 py-3 text-sm text-rose-800">
            {{ is_array(session('error')) ? json_encode(session('error'), JSON_UNESCAPED_UNICODE) : session('error') }}
        </div>
    @endif

    @if (session('excel_import_result'))
        @php $importResult = session('excel_import_result'); @endphp
        @if (($importResult['imported'] ?? 0) > 0)
            <div class="rounded-xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-800">
                <strong>Import berhasil!</strong> {{ $importResult['imported'] }} transaksi berhasil diimpor.
            </div>
        @else
            <div class="rounded-xl bg-amber-50 border border-amber-200 px-4 py-3 text-sm text-amber-800">
                Tidak ada transaksi yang berhasil diimpor.
            </div>
        @endif

        @if (!empty($importResult['errors']))
            <div class="rounded-xl bg-amber-50 border border-amber-200 px-4 py-3 text-sm text-amber-800">
                <strong>Beberapa baris gagal diimpor:</strong>
                <ul class="list-disc list-inside mt-1.5 space-y-1">
                    @foreach ($importResult['errors'] as $error)
                        <li>{{ is_array($error) ? json_encode($error, JSON_UNESCAPED_UNICODE) : $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
    @endif

    {{-- Filters --}}
    <div class="bg-white rounded-2xl border border-zinc-200 p-5 shadow-sm">
        <form action="{{ route('transactions.index') }}" method="GET">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4 items-end">
                <div>
                    <label for="type" class="block text-xs font-semibold text-zinc-600 uppercase tracking-wider mb-1.5">Jenis</label>
                    <select name="type" id="type" class="w-full rounded-xl border border-zinc-200 px-3 py-2 text-sm bg-white focus:border-zinc-500 outline-none">
                        <option value="">Semua jenis</option>
                        <option value="income" {{ request('type') === 'income' ? 'selected' : '' }}>Pemasukan</option>
                        <option value="expense" {{ request('type') === 'expense' ? 'selected' : '' }}>Pengeluaran</option>
                    </select>
                </div>

                <div>
                    <label for="category_id" class="block text-xs font-semibold text-zinc-600 uppercase tracking-wider mb-1.5">Kategori</label>
                    <select name="category_id" id="category_id" class="w-full rounded-xl border border-zinc-200 px-3 py-2 text-sm bg-white focus:border-zinc-500 outline-none">
                        <option value="">Semua kategori</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                                {{ $category->name }} ({{ $category->type === 'income' ? 'Pemasukan' : 'Pengeluaran' }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="start_date" class="block text-xs font-semibold text-zinc-600 uppercase tracking-wider mb-1.5">Dari tanggal</label>
                    <input type="date" name="start_date" id="start_date" value="{{ request('start_date') }}"
                           class="w-full rounded-xl border border-zinc-200 px-3 py-2 text-sm focus:border-zinc-500 outline-none">
                </div>

                <div>
                    <label for="end_date" class="block text-xs font-semibold text-zinc-600 uppercase tracking-wider mb-1.5">Sampai</label>
                    <input type="date" name="end_date" id="end_date" value="{{ request('end_date') }}"
                           class="w-full rounded-xl border border-zinc-200 px-3 py-2 text-sm focus:border-zinc-500 outline-none">
                </div>

                <div class="flex items-center gap-2">
                    <button type="submit" class="flex-1 inline-flex items-center justify-center gap-1.5 px-4 py-2 rounded-xl bg-zinc-900 hover:bg-zinc-800 text-white text-sm font-semibold transition">
                        <i class="bi bi-funnel"></i> Filter
                    </button>
                    <a href="{{ route('transactions.index') }}" class="px-3.5 py-2 rounded-xl bg-zinc-100 hover:bg-zinc-200 text-zinc-600 text-sm font-medium transition">
                        Reset
                    </a>
                </div>
            </div>
        </form>
    </div>

    {{-- Transaction Table --}}
    <div class="bg-white rounded-2xl border border-zinc-200 shadow-sm overflow-hidden">
        @if ($transactions->count() > 0)
            <div class="overflow-x-auto">
                <table id="transactions-table" class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-zinc-50 text-[11px] font-semibold text-zinc-500 uppercase tracking-wider border-b border-zinc-100">
                            <th class="py-3.5 px-6">Tanggal</th>
                            <th class="py-3.5 px-4">Deskripsi</th>
                            <th class="py-3.5 px-4">Kategori</th>
                            <th class="py-3.5 px-4">Jenis</th>
                            <th class="py-3.5 px-4 text-right">Nominal</th>
                            <th class="py-3.5 px-6 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-100 text-sm">
                        @foreach ($transactions as $transaction)
                            <tr class="hover:bg-zinc-50/70 transition">
                                <td data-order="{{ $transaction->date->format('Y-m-d') }}" class="py-3.5 px-6 whitespace-nowrap text-zinc-600">
                                    {{ $transaction->date->format('d/m/Y') }}
                                </td>
                                <td class="py-3.5 px-4 font-medium text-zinc-800">
                                    {{ $transaction->description ?: 'Tanpa deskripsi' }}
                                </td>
                                <td class="py-3.5 px-4">
                                    <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-medium bg-zinc-100 text-zinc-700">
                                        {{ $transaction->category->name }}
                                    </span>
                                </td>
                                <td class="py-3.5 px-4 whitespace-nowrap">
                                    @if ($transaction->type === 'income')
                                        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700">
                                            <i class="bi bi-arrow-up-right"></i> Pemasukan
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-rose-50 text-rose-700">
                                            <i class="bi bi-arrow-down-left"></i> Pengeluaran
                                        </span>
                                    @endif
                                </td>
                                <td data-order="{{ $transaction->type === 'income' ? (float) $transaction->amount : -(float) $transaction->amount }}"
                                    class="py-3.5 px-4 text-right whitespace-nowrap font-semibold {{ $transaction->type === 'income' ? 'text-emerald-600' : 'text-rose-600' }}">
                                    {{ $transaction->type === 'income' ? '+' : '-' }} Rp {{ number_format((float) $transaction->amount, 0, ',', '.') }}
                                </td>
                                <td class="py-3.5 px-6 text-right whitespace-nowrap">
                                    <div class="inline-flex items-center gap-1.5">
                                        @if ($transaction->receipt_image_path)
                                            <a href="{{ route('transactions.receipt', $transaction) }}" target="_blank" title="Lihat struk"
                                               class="p-2 rounded-lg bg-zinc-100 hover:bg-zinc-200 text-zinc-600 transition">
                                                <i class="bi bi-receipt"></i>
                                            </a>
                                        @endif
                                        <a href="{{ route('transactions.edit', $transaction) }}" title="Edit"
                                           class="p-2 rounded-lg bg-zinc-100 hover:bg-zinc-200 text-zinc-600 transition">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form action="{{ route('transactions.destroy', $transaction) }}" method="POST"
                                              onsubmit="return confirm('Yakin ingin menghapus transaksi ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" title="Hapus"
                                                    class="p-2 rounded-lg bg-zinc-100 hover:bg-rose-100 text-zinc-600 hover:text-rose-600 transition">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="p-12 text-center">
                <i class="bi bi-receipt text-3xl text-zinc-300"></i>
                <p class="text-base font-semibold text-zinc-700 mt-2">Belum ada transaksi</p>
                <p class="text-sm text-zinc-400 mt-1 mb-5">Transaksi tidak ditemukan. Coba ubah filter atau tambahkan transaksi baru.</p>
                <a href="{{ route('transactions.create') }}" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-zinc-900 text-white text-sm font-semibold hover:bg-zinc-800 transition">
                    <i class="bi bi-plus-lg"></i> Tambah transaksi
                </a>
            </div>
        @endif
    </div>

    <p class="text-xs text-zinc-400">Total {{ $transactions->count() }} transaksi.</p>

    {{-- Excel Tools --}}
    <div class="bg-white rounded-2xl border border-zinc-200 p-6 shadow-sm space-y-5">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="text-base font-bold text-zinc-900">Import &amp; Export Excel</h2>
                <p class="text-xs text-zinc-500 mt-0.5">Kelola transaksi dalam jumlah banyak melalui Excel.</p>
            </div>
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('transactions.template') }}"
                   class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl border border-zinc-200 hover:bg-zinc-50 text-zinc-700 text-xs font-semibold transition">
                    <i class="bi bi-file-earmark-arrow-down"></i> Template
                </a>
                <a href="{{ route('transactions.export') }}"
                   class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-zinc-900 hover:bg-zinc-800 text-white text-xs font-semibold transition">
                    <i class="bi bi-download"></i> Export Excel
                </a>
            </div>
        </div>

        <hr class="border-zinc-100">

        <form action="{{ route('transactions.import') }}" method="POST" enctype="multipart/form-data"
              class="flex flex-col sm:flex-row sm:items-end gap-3">
            @csrf
            <div class="flex-1">
                <label for="excel_file" class="block text-xs font-semibold text-zinc-600 uppercase tracking-wider mb-1.5">
                    Import file Excel (.xlsx)
                </label>
                <input type="file" name="file" id="excel_file" accept=".xlsx" required
                       class="w-full rounded-xl border border-zinc-200 px-3 py-2 text-sm text-zinc-600 file:mr-3 file:py-1 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-zinc-100 file:text-zinc-800 hover:file:bg-zinc-200">
            </div>
            <button type="submit"
                    class="inline-flex items-center justify-center gap-1.5 px-4 py-2.5 rounded-xl bg-zinc-900 hover:bg-zinc-800 text-white text-sm font-semibold transition">
                <i class="bi bi-upload"></i> Import Transaksi
            </button>
        </form>
        <p class="text-xs text-zinc-400">Gunakan template Spendly agar format data sesuai. Maksimal ukuran file 10 MB.</p>
    </div>
</div>
@endsection