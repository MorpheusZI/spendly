@extends('layouts.app')

@section('title', 'Dashboard — Spendly')

@section('content')
<div class="space-y-8">
    {{-- Header & Month Filter --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 bg-white rounded-2xl border border-zinc-200 p-6 shadow-sm">
        <div>
            <span class="text-xs font-semibold uppercase tracking-wider text-zinc-400">Ringkasan Keuangan</span>
            <h1 class="text-2xl font-bold text-zinc-900 tracking-tight mt-0.5">
                {{ $currentMonth->translatedFormat('F Y') }}
            </h1>
            <p class="text-sm text-zinc-500 mt-1">Pantau arus keuanganmu, biar nggak boncos.</p>
        </div>

        <form action="{{ route('dashboard') }}" method="GET" class="flex items-center gap-2.5">
            <input type="month" name="month" value="{{ $currentMonth->format('Y-m') }}"
                   aria-label="Pilih bulan"
                   class="rounded-xl border border-zinc-200 px-3.5 py-2 text-sm text-zinc-700 bg-white focus:border-zinc-500 focus:ring-2 focus:ring-zinc-200 outline-none transition">

            <button type="submit"
                    class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-zinc-900 hover:bg-zinc-800 text-white text-sm font-semibold transition shadow-sm">
                <i class="bi bi-funnel"></i>
                <span>Filter</span>
            </button>
        </form>
    </div>

    {{-- Financial Summary Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
        <div class="bg-white rounded-2xl border border-zinc-200 p-5 shadow-sm">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-semibold text-zinc-500">Saldo bulan ini</span>
                <span class="w-9 h-9 rounded-xl bg-zinc-100 text-zinc-800 flex items-center justify-center text-base">
                    <i class="bi bi-wallet2"></i>
                </span>
            </div>
            <p class="text-xl font-bold text-zinc-900 tracking-tight">
                Rp {{ number_format($balance, 0, ',', '.') }}
            </p>
            <p class="text-xs text-zinc-400 mt-1.5">Selisih pemasukan dan pengeluaran</p>
        </div>

        <div class="bg-white rounded-2xl border border-zinc-200 p-5 shadow-sm">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-semibold text-zinc-500">Pemasukan</span>
                <span class="w-9 h-9 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-base">
                    <i class="bi bi-arrow-down-left"></i>
                </span>
            </div>
            <p class="text-xl font-bold text-emerald-600 tracking-tight">
                Rp {{ number_format($income, 0, ',', '.') }}
            </p>
            <p class="text-xs text-zinc-400 mt-1.5">Total uang masuk bulan ini</p>
        </div>

        <div class="bg-white rounded-2xl border border-zinc-200 p-5 shadow-sm">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-semibold text-zinc-500">Pengeluaran</span>
                <span class="w-9 h-9 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center text-base">
                    <i class="bi bi-arrow-up-right"></i>
                </span>
            </div>
            <p class="text-xl font-bold text-rose-600 tracking-tight">
                Rp {{ number_format($expense, 0, ',', '.') }}
            </p>
            <p class="text-xs text-zinc-400 mt-1.5">Total uang keluar bulan ini</p>
        </div>

        <div class="bg-white rounded-2xl border border-zinc-200 p-5 shadow-sm">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-semibold text-zinc-500">Transaksi</span>
                <span class="w-9 h-9 rounded-xl bg-zinc-100 text-zinc-700 flex items-center justify-center text-base">
                    <i class="bi bi-receipt"></i>
                </span>
            </div>
            <p class="text-xl font-bold text-zinc-900 tracking-tight">
                {{ number_format($transactionCount, 0, ',', '.') }}
            </p>
            <p class="text-xs text-zinc-400 mt-1.5">Transaksi bulan ini</p>
        </div>
    </div>

    {{-- Charts Section --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <div class="lg:col-span-5 bg-white rounded-2xl border border-zinc-200 p-6 shadow-sm flex flex-col">
            <div class="mb-4">
                <h2 class="text-base font-bold text-zinc-900">Pemasukan vs Pengeluaran</h2>
                <p class="text-xs text-zinc-400 mt-0.5">Perbandingan keuangan bulan ini</p>
            </div>
            <div class="relative flex-1 min-h-[260px]">
                <canvas id="incomeExpenseChart"></canvas>
            </div>
        </div>

        <div class="lg:col-span-7 bg-white rounded-2xl border border-zinc-200 p-6 shadow-sm flex flex-col">
            <div class="mb-4">
                <h2 class="text-base font-bold text-zinc-900">Pengeluaran berdasarkan kategori</h2>
                <p class="text-xs text-zinc-400 mt-0.5">Distribusi pengeluaran bulan ini</p>
            </div>

            @if ($expenseCategoryChart->isEmpty())
                <div class="flex-1 flex flex-col items-center justify-center text-center py-10 border border-dashed border-zinc-200 rounded-xl">
                    <i class="bi bi-pie-chart text-2xl text-zinc-300 mb-2"></i>
                    <p class="text-sm font-semibold text-zinc-600">Belum ada pengeluaran</p>
                    <p class="text-xs text-zinc-400 mt-0.5">Pengeluaran berdasarkan kategori akan muncul di sini.</p>
                </div>
            @else
                <div class="relative flex-1 min-h-[260px]">
                    <canvas id="expenseCategoryChart"></canvas>
                </div>
            @endif
        </div>
    </div>

    {{-- Currency Widget & Recent Transactions --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <div class="lg:col-span-4 bg-white rounded-2xl border border-zinc-200 p-6 shadow-sm flex flex-col justify-between">
            <div>
                <div class="flex items-start justify-between mb-4">
                    <div>
                        <h2 class="text-base font-bold text-zinc-900">Kurs Mata Uang</h2>
                        <p class="text-xs text-zinc-400 mt-0.5">Referensi dari IDR</p>
                    </div>
                    <span class="w-9 h-9 rounded-xl bg-zinc-100 text-zinc-700 flex items-center justify-center">
                        <i class="bi bi-currency-exchange"></i>
                    </span>
                </div>

                @if (!empty($currencyRates['rates']))
                    @php
                        $currencySymbols = ['USD' => '$', 'EUR' => '€', 'JPY' => '¥', 'SGD' => 'S$', 'GBP' => '£', 'MYR' => 'RM'];
                        $currencyNames = ['USD' => 'US Dollar', 'EUR' => 'Euro', 'JPY' => 'Japanese Yen', 'SGD' => 'Singapore Dollar', 'GBP' => 'British Pound', 'MYR' => 'Malaysian Ringgit'];
                    @endphp

                    <div class="divide-y divide-zinc-100">
                        @foreach ($currencyRates['rates'] as $code => $rate)
                            <div class="py-3 flex items-center justify-between">
                                <div>
                                    <p class="text-sm font-bold text-zinc-800">{{ $code }}</p>
                                    <p class="text-[11px] text-zinc-400">{{ $currencyNames[$code] ?? $code }}</p>
                                </div>
                                <span class="text-sm font-semibold text-zinc-900">
                                    {{ $currencySymbols[$code] ?? '' }} {{ number_format(1000000 * $rate, 2, ',', '.') }}
                                </span>
                            </div>
                        @endforeach
                    </div>

                    @if (!empty($currencyRates['date']))
                        <p class="text-[11px] text-zinc-400 mt-3">
                            <i class="bi bi-clock me-1"></i>
                            Data per {{ \Carbon\Carbon::parse($currencyRates['date'])->format('d M Y') }}
                        </p>
                    @endif
                @else
                    <div class="text-center py-8 text-zinc-400">
                        <i class="bi bi-cloud-slash text-2xl"></i>
                        <p class="text-xs mt-2">Kurs mata uang sementara tidak tersedia.</p>
                    </div>
                @endif
            </div>

            <div class="mt-5 pt-4 border-t border-zinc-100 space-y-2">
                <p class="text-[11px] text-zinc-400 leading-relaxed">
                    <i class="bi bi-info-circle me-1"></i>
                    Nilai di atas merupakan referensi untuk Rp1.000.000, bukan kurs transaksi aktual.
                </p>
                @if (Route::has('currency.index'))
                    <a href="{{ route('currency.index') }}" class="inline-block text-xs font-semibold text-zinc-900 hover:underline">
                        Buka Kalkulator Konversi &rarr;
                    </a>
                @endif
            </div>
        </div>

        <div class="lg:col-span-8 bg-white rounded-2xl border border-zinc-200 shadow-sm overflow-hidden flex flex-col">
            <div class="p-6 border-b border-zinc-100 flex items-center justify-between gap-3">
                <div>
                    <h2 class="text-base font-bold text-zinc-900">Transaksi terbaru</h2>
                    <p class="text-xs text-zinc-400 mt-0.5">Aktivitas keuangan terakhir</p>
                </div>
                <a href="{{ route('transactions.index') }}"
                   class="px-3.5 py-1.5 rounded-xl border border-zinc-200 text-zinc-700 hover:bg-zinc-50 text-xs font-semibold transition">
                    Lihat semua &rarr;
                </a>
            </div>

            <div class="overflow-x-auto flex-1">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-zinc-50 text-[11px] font-semibold text-zinc-500 uppercase tracking-wider border-b border-zinc-100">
                            <th class="py-3 px-6">Transaksi</th>
                            <th class="py-3 px-4">Kategori</th>
                            <th class="py-3 px-4">Tanggal</th>
                            <th class="py-3 px-6 text-right">Jumlah</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-100 text-sm">
                        @forelse ($recentTransactions as $transaction)
                            <tr class="hover:bg-zinc-50/70 transition">
                                <td class="py-3.5 px-6 font-medium text-zinc-800">
                                    {{ $transaction->description ?: 'Transaksi' }}
                                </td>
                                <td class="py-3.5 px-4">
                                    <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-medium bg-zinc-100 text-zinc-700">
                                        {{ $transaction->category->name ?? 'Tanpa kategori' }}
                                    </span>
                                </td>
                                <td class="py-3.5 px-4 text-xs text-zinc-500">
                                    {{ \Illuminate\Support\Carbon::parse($transaction->date)->translatedFormat('d M Y') }}
                                </td>
                                <td class="py-3.5 px-6 text-right font-semibold {{ $transaction->type === 'income' ? 'text-emerald-600' : 'text-rose-600' }}">
                                    {{ $transaction->type === 'income' ? '+' : '-' }}
                                    Rp {{ number_format($transaction->amount, 0, ',', '.') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="py-12 text-center">
                                    <p class="text-sm font-semibold text-zinc-600">Belum ada transaksi</p>
                                    <p class="text-xs text-zinc-400 mt-1">Transaksi yang kamu catat akan muncul di sini.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const ChartLib = window.Chart;
        if (!ChartLib) return;

        const incomeExpenseCanvas = document.getElementById('incomeExpenseChart');
        if (incomeExpenseCanvas) {
            new ChartLib(incomeExpenseCanvas, {
                type: 'bar',
                data: {
                    labels: ['Pemasukan', 'Pengeluaran'],
                    datasets: [{
                        label: 'Jumlah (Rp)',
                        data: [
                            {{ $incomeExpenseChart['income'] }},
                            {{ $incomeExpenseChart['expense'] }}
                        ],
                        backgroundColor: ['#16A34A', '#DC2626'],
                        borderRadius: 8,
                        borderSkipped: false,
                        maxBarThickness: 65
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            callbacks: {
                                label: function (context) {
                                    return 'Rp ' + new Intl.NumberFormat('id-ID').format(context.raw);
                                }
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                callback: function (value) {
                                    return 'Rp ' + new Intl.NumberFormat('id-ID', { notation: 'compact' }).format(value);
                                }
                            },
                            grid: { color: '#F4F4F5' }
                        },
                        x: { grid: { display: false } }
                    }
                }
            });
        }

        const expenseCategoryCanvas = document.getElementById('expenseCategoryChart');
        if (expenseCategoryCanvas) {
            new ChartLib(expenseCategoryCanvas, {
                type: 'doughnut',
                data: {
                    labels: {!! json_encode($expenseCategoryChart->keys()->values()) !!},
                    datasets: [{
                        data: {!! json_encode($expenseCategoryChart->values()->values()) !!},
                        backgroundColor: [
                            '#18181B', '#52525B', '#71717A', '#A1A1AA',
                            '#475569', '#64748B', '#94A3B8', '#334155', '#CBD5E1'
                        ],
                        borderWidth: 0,
                        hoverOffset: 6
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '65%',
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: { padding: 16, usePointStyle: true, pointStyle: 'circle' }
                        },
                        tooltip: {
                            callbacks: {
                                label: function (context) {
                                    const label = context.label || '';
                                    const amount = new Intl.NumberFormat('id-ID').format(context.raw);
                                    return label + ': Rp ' + amount;
                                }
                            }
                        }
                    }
                }
            });
        }
    });
</script>
@endpush