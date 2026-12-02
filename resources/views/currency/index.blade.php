@extends('layouts.app')
@section('title', 'Konversi Mata Uang — Spendly')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-zinc-900 tracking-tight">Konversi Mata Uang</h1>
        <p class="text-sm text-zinc-500 mt-1">Hitung nilai tukar Rupiah (IDR) ke mata uang asing secara cepat</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 bg-white rounded-2xl border border-zinc-200 p-6 shadow-sm">
            <form method="GET" action="{{ route('currency.index') }}" class="space-y-4">
                <div>
                    <label class="block text-xs font-semibold text-zinc-600 uppercase tracking-wider mb-1.5">Nominal</label>
                    <input type="number" step="any" name="amount" value="{{ $amount }}" required
                           class="w-full rounded-xl border border-zinc-200 px-4 py-2.5 text-base font-semibold text-zinc-900 focus:border-zinc-500 focus:ring-2 focus:ring-zinc-200 outline-none">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-zinc-600 uppercase tracking-wider mb-1.5">Dari Mata Uang</label>
                        <select name="from" class="w-full rounded-xl border border-zinc-200 px-3.5 py-2.5 text-sm font-medium bg-white focus:border-zinc-500 outline-none">
                            @foreach (['IDR', 'USD', 'EUR', 'JPY', 'SGD', 'GBP', 'MYR'] as $curr)
                                <option value="{{ $curr }}" @selected($from === $curr)>{{ $curr }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-zinc-600 uppercase tracking-wider mb-1.5">Ke Mata Uang</label>
                        <select name="to" class="w-full rounded-xl border border-zinc-200 px-3.5 py-2.5 text-sm font-medium bg-white focus:border-zinc-500 outline-none">
                            @foreach (['USD', 'IDR', 'EUR', 'JPY', 'SGD', 'GBP', 'MYR'] as $curr)
                                <option value="{{ $curr }}" @selected($to === $curr)>{{ $curr }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <button type="submit"
                        class="w-full bg-zinc-900 hover:bg-zinc-800 text-white font-semibold text-sm py-2.5 rounded-xl transition">
                    Hitung Konversi
                </button>
            </form>

            <div class="mt-6 p-5 rounded-xl bg-zinc-50 border border-zinc-200">
                <p class="text-xs text-zinc-500">Hasil Konversi:</p>
                <p class="text-2xl font-bold text-zinc-900 mt-1">
                    {{ number_format($amount, 2, ',', '.') }} {{ $from }}
                    <span class="text-zinc-400 mx-1">=</span>
                    {{ number_format($conversion['result'], 4, ',', '.') }} {{ $to }}
                </p>
                <p class="text-xs text-zinc-400 mt-2">
                    Kurs: 1 {{ $from }} = {{ number_format($conversion['rate'], 6, ',', '.') }} {{ $to }}
                    ({{ $conversion['source'] === 'live' ? 'Data Live' : 'Kurs Referensi' }} • {{ $conversion['date'] ?? date('Y-m-d') }})
                </p>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-zinc-200 p-6 shadow-sm">
            <h2 class="text-sm font-bold text-zinc-900 mb-1">Acuan Nilai Tukar</h2>
            <p class="text-xs text-zinc-400 mb-4">Setara dengan Rp 100.000</p>

            <div class="divide-y divide-zinc-100">
                @foreach ($rateData['rates'] as $code => $rate)
                    <div class="py-3 flex items-center justify-between">
                        <span class="text-sm font-semibold text-zinc-700">{{ $code }}</span>
                        <span class="text-sm font-medium text-zinc-600">
                            {{ number_format(100000 * $rate, 2, ',', '.') }}
                        </span>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection