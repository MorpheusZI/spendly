@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="container-fluid dashboard-page px-4 px-lg-5 py-4">

    <x-page-header
        title="Dashboard"
        subtitle="Pantau dan kelola kondisi keuanganmu."
    />

    {{-- Filter bulan --}}
    <div class="dashboard-toolbar mb-4">
        <div>
            <span class="text-muted small">Ringkasan keuangan</span>
            <h5 class="mb-0 mt-1">
                {{ $currentMonth->translatedFormat('F Y') }}
            </h5>
        </div>

        <form action="{{ route('dashboard') }}" method="GET"
            class="d-flex gap-2">
            <input
                type="month"
                name="month"
                value="{{ $currentMonth->format('Y-m') }}"
                class="form-control"
                aria-label="Pilih bulan"
            >

            <button class="btn btn-primary" type="submit">
                <i class="bi bi-calendar-check me-1"></i>
                Terapkan
            </button>
        </form>
    </div>

    {{-- Ringkasan keuangan --}}
    <div class="row g-3 mb-4">

        {{-- Saldo --}}
        <div class="col-12 col-md-6 col-xl-3">
            <div class="dashboard-card dashboard-card-balance h-100">
                <div class="dashboard-card-top">
                    <span class="dashboard-card-label">Saldo</span>
                    <span class="dashboard-icon dashboard-icon-balance">
                        <i class="bi bi-wallet2"></i>
                    </span>
                </div>

                <h3 class="dashboard-card-amount">
                    Rp {{ number_format($balance, 0, ',', '.') }}
                </h3>

                <p class="dashboard-card-description mb-0">
                    Saldo bulan ini
                </p>
            </div>
        </div>

        {{-- Pemasukan --}}
        <div class="col-12 col-md-6 col-xl-3">
            <div class="dashboard-card h-100">
                <div class="dashboard-card-top">
                    <span class="dashboard-card-label">Pemasukan</span>
                    <span class="dashboard-icon dashboard-icon-income">
                        <i class="bi bi-arrow-down-left"></i>
                    </span>
                </div>

                <h3 class="dashboard-card-amount text-income">
                    Rp {{ number_format($income, 0, ',', '.') }}
                </h3>

                <p class="dashboard-card-description mb-0">
                    Total uang masuk
                </p>
            </div>
        </div>

        {{-- Pengeluaran --}}
        <div class="col-12 col-md-6 col-xl-3">
            <div class="dashboard-card h-100">
                <div class="dashboard-card-top">
                    <span class="dashboard-card-label">Pengeluaran</span>
                    <span class="dashboard-icon dashboard-icon-expense">
                        <i class="bi bi-arrow-up-right"></i>
                    </span>
                </div>

                <h3 class="dashboard-card-amount text-expense">
                    Rp {{ number_format($expense, 0, ',', '.') }}
                </h3>

                <p class="dashboard-card-description mb-0">
                    Total uang keluar
                </p>
            </div>
        </div>

        {{-- Transaksi --}}
        <div class="col-12 col-md-6 col-xl-3">
            <div class="dashboard-card h-100">
                <div class="dashboard-card-top">
                    <span class="dashboard-card-label">Transaksi</span>
                    <span class="dashboard-icon dashboard-icon-transactions">
                        <i class="bi bi-receipt"></i>
                    </span>
                </div>

                <h3 class="dashboard-card-amount">
                    {{ number_format($transactionCount, 0, ',', '.') }}
                </h3>

                <p class="dashboard-card-description mb-0">
                    Jumlah transaksi bulan ini
                </p>
            </div>
        </div>

    </div>

    {{-- Grafik keuangan --}}
    <div class="row g-3 mb-4">

        {{-- Pemasukan vs Pengeluaran --}}
        <div class="col-12 col-lg-5">
            <div class="card dashboard-section-card h-100">
                <div class="card-body p-4">
                    <div class="dashboard-section-heading">
                        <h6>Pemasukan vs Pengeluaran</h6>
                        <p>Perbandingan keuangan bulan ini</p>
                    </div>

                    <div class="dashboard-chart-container dashboard-chart-bar">
                        <canvas id="incomeExpenseChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        {{-- Pengeluaran berdasarkan kategori --}}
        <div class="col-12 col-lg-7">
            <div class="card dashboard-section-card h-100">
                <div class="card-body p-4">
                    <div class="dashboard-section-heading">
                        <h6>Pengeluaran per Kategori</h6>
                        <p>Distribusi pengeluaran bulan ini</p>
                    </div>

                    @if ($expenseCategoryChart->isEmpty())

                        <x-empty-state
                            icon="bi-pie-chart"
                            title="Belum ada pengeluaran"
                            message="Rincian pengeluaran berdasarkan kategori akan muncul di sini."
                        />

                    @else

                        <div class="dashboard-chart-container dashboard-chart-doughnut">
                            <canvas id="expenseCategoryChart"></canvas>
                        </div>

                    @endif
                </div>
            </div>
        </div>

    </div>


{{-- Saldo dalam mata uang asing --}}
<div class="card currency-card mb-4">
    <div class="card-body p-4">

        @php
            $currencyNames = [
                'USD' => 'Dolar Amerika',
                'EUR' => 'Euro',
                'JPY' => 'Yen Jepang',
                'SGD' => 'Dolar Singapura',
                'GBP' => 'Poundsterling Inggris',
            ];

            $currencyFlags = [
                'USD' => '🇺🇸',
                'EUR' => '🇪🇺',
                'JPY' => '🇯🇵',
                'SGD' => '🇸🇬',
                'GBP' => '🇬🇧',
            ];
        @endphp

        <div class="dashboard-section-heading mb-3">
            <h6>Saldo dalam Mata Uang Asing</h6>
            <p>
                Estimasi nilai saldo bulan {{ $currentMonth->translatedFormat('F Y') }}
                dalam mata uang asing.
            </p>
        </div>

        @if (!empty($currencyRates['rates']))

            <div class="currency-balance-summary">
                <div class="currency-balance-header">
                    <span class="currency-balance-label">Saldo bulan ini</span>
                    <span class="currency-balance-idr">
                        Rp {{ number_format($balance, 0, ',', '.') }}
                    </span>
                </div>

                <div class="currency-balance-list">
                    @foreach ($currencyRates['rates'] as $code => $rate)

                        @if ($rate > 0)
                            <div class="currency-balance-item">
                                <div class="currency-balance-info">
                                    <span class="currency-balance-flag">
                                        {{ $currencyFlags[$code] ?? '🌐' }}
                                    </span>

                                    <div>
                                        <span class="currency-balance-code">
                                            {{ $code }}
                                        </span>
                                        <span class="currency-balance-name">
                                            {{ $currencyNames[$code] ?? $code }}
                                        </span>
                                    </div>
                                </div>

                                <span class="currency-balance-value">
                                    {{ number_format(
                                        $balance * $rate,
                                        $code === 'JPY' ? 0 : 2,
                                        ',',
                                        '.'
                                    ) }}
                                    {{ $code }}
                                </span>
                            </div>
                        @endif

                    @endforeach
                </div>
            </div>

            <div class="currency-disclaimer mt-3">
                <i class="bi bi-info-circle me-1"></i>
                Nilai merupakan estimasi berdasarkan kurs referensi, bukan kurs transaksi aktual.
                @if (!empty($currencyRates['date']))
                    Data per {{ \Carbon\Carbon::parse($currencyRates['date'])->format('d M Y') }}.
                @endif
            </div>

        @else

            <p class="text-muted small mb-0">
                <i class="bi bi-cloud-slash me-1"></i>
                Data kurs mata uang sementara tidak tersedia.
            </p>

        @endif

    </div>
</div>

    {{-- Transaksi terbaru --}}
    <div class="card dashboard-section-card">

        <div class="dashboard-table-heading">
            <div>
                <h6>Transaksi Terbaru</h6>
                <p>Aktivitas keuangan terakhirmu</p>
            </div>

            <a href="#" class="btn btn-sm btn-outline-secondary">
                Lihat Semua <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>

        <div class="table-responsive">
            <table class="table dashboard-table align-middle mb-0">

                <thead>
                    <tr>
                        <th class="ps-4">Transaksi</th>
                        <th>Kategori</th>
                        <th>Tanggal</th>
                        <th class="text-end pe-4">Jumlah</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($recentTransactions as $transaction)

                        <tr>
                            <td class="ps-4">
                                <div class="transaction-name">
                                    {{ $transaction->description ?: 'Transaksi' }}
                                </div>
                            </td>

                            <td>
                                <span class="category-badge">
                                    {{ $transaction->category->name ?? 'Tanpa kategori' }}
                                </span>
                            </td>

                            <td>
                                <span class="text-muted small">
                                    {{ \Illuminate\Support\Carbon::parse($transaction->date)->translatedFormat('d M Y') }}
                                </span>
                            </td>

                            <td class="text-end pe-4">
                                <span class="fw-semibold {{ $transaction->type === 'income' ? 'text-income' : 'text-expense' }}">
                                    {{ $transaction->type === 'income' ? '+' : '-' }}
                                    Rp {{ number_format($transaction->amount, 0, ',', '.') }}
                                </span>
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="4" class="p-0">
                                <x-empty-state
                                    icon="bi-wallet2"
                                    title="Belum ada transaksi"
                                    message="Transaksi yang kamu catat akan muncul di sini."
                                />
                            </td>
                        </tr>

                    @endforelse

                </tbody>
            </table>
        </div>

    </div>

</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const Chart = window.Chart;

        if (!Chart) return;

        // Income vs Expense Chart
        const incomeExpenseCanvas = document.getElementById('incomeExpenseChart');

        if (incomeExpenseCanvas) {
            new Chart(incomeExpenseCanvas, {
                type: 'bar',
                data: {
                    labels: ['Pemasukan', 'Pengeluaran'],
                    datasets: [{
                        label: 'Jumlah (Rp)',
                        data: [
                            {{ $incomeExpenseChart['income'] }},
                            {{ $incomeExpenseChart['expense'] }}
                        ],
                        backgroundColor: [
                            '#16A36A',
                            '#E65C5C'
                        ],
                        borderRadius: 8,
                        borderSkipped: false,
                        maxBarThickness: 70
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        },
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
                                    return 'Rp ' + new Intl.NumberFormat('id-ID', {
                                        notation: 'compact'
                                    }).format(value);
                                }
                            },
                            grid: {
                                color: '#E8EAF0'
                            }
                        },
                        x: {
                            grid: {
                                display: false
                            }
                        }
                    }
                }
            });
        }

        // Expense by Category Chart
        const expenseCategoryCanvas = document.getElementById('expenseCategoryChart');

        if (expenseCategoryCanvas) {
            new Chart(expenseCategoryCanvas, {
                type: 'doughnut',
                data: {
                    labels: {!! json_encode($expenseCategoryChart->keys()->values()) !!},
                    datasets: [{
                        data: {!! json_encode($expenseCategoryChart->values()->values()) !!},
                        backgroundColor: [
                            '#536DFE',
                            '#16A36A',
                            '#E65C5C',
                            '#F4B740',
                            '#8B5CF6',
                            '#14B8A6',
                            '#F97316',
                            '#64748B',
                            '#EC4899'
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
                            labels: {
                                padding: 16,
                                usePointStyle: true,
                                pointStyle: 'circle'
                            }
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
