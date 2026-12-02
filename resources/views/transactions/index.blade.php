@extends('layouts.app')

@section('title', 'Transaksi')

@section('content')
<div class="container-fluid px-4 px-lg-5 py-4 transaction-page">

    {{-- Page header --}}
    <x-page-header title="Transactions" subtitle="Manage and keep track of your money.">
        <a href="{{ route('transactions.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i> Add transaction
        </a>
    </x-page-header>

    {{-- Import feedback --}}
    @if (session('error'))
        <div class="alert alert-danger mb-3" role="alert">
            @if (is_array(session('error')))
                {{ json_encode(session('error'), JSON_UNESCAPED_UNICODE) }}
            @else
                {{ session('error') }}
            @endif
        </div>
    @endif

    @if (session('excel_import_result'))
        @php
            $importResult = session('excel_import_result');
        @endphp

        @if (($importResult['imported'] ?? 0) > 0)
            <div class="alert alert-success mb-3" role="alert">
                <i class="bi bi-check-circle me-2"></i>
                <strong>Import successful!</strong>
                {{ $importResult['imported'] }} transactions imported.
            </div>
        @else
            <div class="alert alert-warning mb-3" role="alert">
                No transactions were imported.
            </div>
        @endif

        @if (!empty($importResult['errors']))
            <div class="alert alert-warning mb-3" role="alert">
                <strong>Some rows could not be imported:</strong>
                <ul class="mb-0 mt-2">
                    @foreach ($importResult['errors'] as $error)
                        <li>
                            @if (is_array($error))
                                {{ json_encode($error, JSON_UNESCAPED_UNICODE) }}
                            @else
                                {{ $error }}
                            @endif
                        </li>
                    @endforeach
                </ul>
            </div>
        @endif
    @endif

    {{-- Filters --}}
    <div class="card transaction-filter-card mb-4">
        <div class="card-body">
            <form action="{{ route('transactions.index') }}" method="GET">
                <div class="row g-3 align-items-end">

                    <div class="col-12 col-md-6 col-xl-2">
                        <label for="type" class="form-label">Transaction type</label>
                        <select name="type" id="type" class="form-select">
                            <option value="">All types</option>
                            <option value="income" {{ request('type') === 'income' ? 'selected' : '' }}>
                                Income
                            </option>
                            <option value="expense" {{ request('type') === 'expense' ? 'selected' : '' }}>
                                Expense
                            </option>
                        </select>
                    </div>

                    <div class="col-12 col-md-6 col-xl-3">
                        <label for="category_id" class="form-label">Category</label>
                        <select name="category_id" id="category_id" class="form-select">
                            <option value="">All categories</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}"
                                    {{ request('category_id') == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                    ({{ $category->type === 'income' ? 'Income' : 'Expense' }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-12 col-md-6 col-xl-2">
                        <label for="start_date" class="form-label">Start date</label>
                        <input type="date" name="start_date" id="start_date"
                            class="form-control" value="{{ request('start_date') }}">
                    </div>

                    <div class="col-12 col-md-6 col-xl-2">
                        <label for="end_date" class="form-label">End date</label>
                        <input type="date" name="end_date" id="end_date"
                            class="form-control" value="{{ request('end_date') }}">
                    </div>

                    <div class="col-12 col-xl-3 d-flex gap-2">
                        <button type="submit" class="btn btn-primary flex-grow-1">
                            <i class="bi bi-funnel me-1"></i> Apply filters
                        </button>

                        <a href="{{ route('transactions.index') }}"
                            class="btn btn-light transaction-reset-btn">
                            Reset
                        </a>
                    </div>

                </div>
            </form>
        </div>
    </div>

    {{-- Transaction history --}}
    <div class="card transaction-list-card mb-4">

        <div class="transaction-list-heading">
            <div>
                <h5 class="mb-1">Transaction history</h5>
                <p class="text-muted small mb-0">
                    A record of your income and expenses.
                </p>
            </div>

            <span class="transaction-count">
                {{ $transactions->count() }} transactions
            </span>
        </div>

        @if ($transactions->count() > 0)

            <div class="table-responsive">
                <table id="transactions-table"
                    class="table transaction-table align-middle mb-0">

                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Description</th>
                            <th>Category</th>
                            <th>Type</th>
                            <th class="text-end">Amount</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($transactions as $transaction)
                            <tr>
                                <td data-order="{{ $transaction->date->format('Y-m-d') }}"
                                    class="text-nowrap">
                                    <span class="transaction-date">
                                        {{ $transaction->date->format('d M Y') }}
                                    </span>
                                </td>

                                <td>
                                    <div class="transaction-description">
                                        {{ $transaction->description ?: 'No description' }}
                                    </div>
                                </td>

                                <td>
                                    <span class="category-pill">
                                        {{ $transaction->category->name }}
                                    </span>
                                </td>

                                <td>
                                    @if ($transaction->type === 'income')
                                        <span class="transaction-type income-type">
                                            <i class="bi bi-arrow-up-right"></i>
                                            Income
                                        </span>
                                    @else
                                        <span class="transaction-type expense-type">
                                            <i class="bi bi-arrow-down-left"></i>
                                            Expense
                                        </span>
                                    @endif
                                </td>

                                <td data-order="{{ $transaction->type === 'income' ? (float) $transaction->amount : -(float) $transaction->amount }}"
                                    class="text-end text-nowrap">
                                    <span class="{{ $transaction->type === 'income' ? 'amount-income' : 'amount-expense' }}">
                                        {{ $transaction->type === 'income' ? '+' : '-' }}
                                        Rp {{ number_format((float) $transaction->amount, 0, ',', '.') }}
                                    </span>
                                </td>

                                <td class="text-end">
                                    <div class="d-inline-flex gap-1 transaction-actions">

                                        @if ($transaction->receipt_image_path)
                                            <a href="{{ route('transactions.receipt', $transaction) }}"
                                                class="btn btn-sm btn-light"
                                                target="_blank"
                                                aria-label="View receipt"
                                                title="View receipt">
                                                <i class="bi bi-receipt"></i>
                                            </a>
                                        @endif

                                        <a href="{{ route('transactions.edit', $transaction) }}"
                                            class="btn btn-sm btn-light"
                                            aria-label="Edit transaction"
                                            title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>

                                        <form action="{{ route('transactions.destroy', $transaction) }}"
                                            method="POST"
                                            onsubmit="return confirm('Are you sure you want to delete this transaction?')">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                class="btn btn-sm btn-light text-danger"
                                                aria-label="Delete transaction"
                                                title="Delete">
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

            <div class="p-4 p-lg-5">
                <x-empty-state
                    icon="bi-receipt"
                    title="No transactions yet"
                    message="Your transactions will appear here. Start by adding your first transaction.">
                    <a href="{{ route('transactions.create') }}" class="btn btn-primary mt-3">
                        <i class="bi bi-plus-lg me-1"></i> Add transaction
                    </a>
                </x-empty-state>
            </div>

        @endif

    </div>

    {{-- Excel tools --}}
    <details class="excel-tools">
        <summary class="excel-tools-summary">
            <div class="d-flex align-items-center gap-3">
                <div class="excel-tools-icon">
                    <i class="bi bi-file-earmark-spreadsheet"></i>
                </div>
                <div>
                    <h6 class="mb-1">Import & Export</h6>
                    <p class="text-muted small mb-0">
                        Manage your transactions using Excel files.
                    </p>
                </div>
            </div>

            <i class="bi bi-chevron-down excel-chevron"></i>
        </summary>

        <div class="excel-tools-content">

            <div class="d-flex flex-wrap gap-2 mb-4">
                <a href="{{ route('transactions.template') }}"
                    class="btn btn-outline-secondary">
                    <i class="bi bi-file-earmark-arrow-down me-1"></i>
                    Download template
                </a>

                <a href="{{ route('transactions.export') }}"
                    class="btn btn-outline-primary">
                    <i class="bi bi-download me-1"></i>
                    Export Excel
                </a>
            </div>

            <form action="{{ route('transactions.import') }}"
                method="POST"
                enctype="multipart/form-data">
                @csrf

                <label for="excel_file" class="form-label">
                    Import Excel file (.xlsx)
                </label>

                <div class="row g-2 align-items-center">
                    <div class="col-12 col-md">
                        <input type="file"
                            class="form-control"
                            name="file"
                            id="excel_file"
                            accept=".xlsx"
                            required>
                    </div>

                    <div class="col-12 col-md-auto">
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="bi bi-upload me-1"></i>
                            Import transactions
                        </button>
                    </div>
                </div>

                <small class="text-muted d-block mt-2">
                    Use the Spendly template to ensure the correct format.
                    Maximum file size: 10 MB.
                </small>
            </form>

        </div>
    </details>

</div>
@endsection
