
@extends('layouts.app')

@section('content')

<div class="container py-4">

    {{-- Page Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1">Admin Dashboard</h2>
            <p class="text-muted mb-0">
                Manage Spendly registered users.
            </p>
        </div>

        <span class="badge bg-dark p-2">
            Administrator
        </span>
    </div>

    {{-- Success Message --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button"
                class="btn-close"
                data-bs-dismiss="alert">
            </button>
        </div>
    @endif

    {{-- Error Message --}}
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
            <button type="button"
                class="btn-close"
                data-bs-dismiss="alert">
            </button>
        </div>
    @endif

    {{-- Statistics --}}
    <div class="row g-3 mb-4">

        <div class="col-md-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <p class="text-muted mb-2">Total Users</p>
                    <h3 class="fw-bold mb-0">
                        {{ $totalUsers }}
                    </h3>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <p class="text-muted mb-2">Active Users</p>
                    <h3 class="fw-bold text-success mb-0">
                        {{ $activeUsers }}
                    </h3>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <p class="text-muted mb-2">Inactive Users</p>
                    <h3 class="fw-bold text-danger mb-0">
                        {{ $inactiveUsers }}
                    </h3>
                </div>
            </div>
        </div>

    </div>

    {{-- User Management --}}
    <div class="card shadow-sm border-0">

        <div class="card-header bg-white py-3">
            <h5 class="fw-bold mb-0">User Management</h5>
        </div>

        <div class="card-body">

            {{-- Search --}}
            <form method="GET"
                action="{{ route('admin.dashboard') }}"
                class="mb-4">

                <div class="input-group">

                    <input
                        type="text"
                        name="search"
                        class="form-control"
                        placeholder="Search by name or email..."
                        value="{{ $search }}"
                    >

                    <button class="btn btn-primary" type="submit">
                        Search
                    </button>

                    @if($search)
                        <a href="{{ route('admin.dashboard') }}"
                            class="btn btn-outline-secondary">
                            Clear
                        </a>
                    @endif

                </div>
            </form>

            {{-- Users Table --}}
            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <thead class="table-light">
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Registered</th>
                            <th>Status</th>
                            <th class="text-end">Action</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($users as $user)

                            <tr>

                                <td class="fw-semibold">
                                    {{ $user->name }}
                                </td>

                                <td>
                                    {{ $user->email }}
                                </td>

                                <td>
                                    {{ $user->created_at->format('d M Y') }}
                                </td>

                                <td>
                                    @if($user->is_active)
                                        <span class="badge bg-success">
                                            Active
                                        </span>
                                    @else
                                        <span class="badge bg-danger">
                                            Inactive
                                        </span>
                                    @endif
                                </td>

                                <td class="text-end">

                                    <form
                                        method="POST"
                                        action="{{ route(
                                            'admin.users.toggle-status',
                                            $user
                                        ) }}"
                                        onsubmit="return confirm(
                                            'Are you sure you want to change this user account status?'
                                        )"
                                        class="d-inline">

                                        @csrf
                                        @method('PATCH')

                                        @if($user->is_active)

                                            <button
                                                type="submit"
                                                class="btn btn-sm btn-outline-danger">
                                                Deactivate
                                            </button>

                                        @else

                                            <button
                                                type="submit"
                                                class="btn btn-sm btn-outline-success">
                                                Activate
                                            </button>

                                        @endif

                                    </form>

                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="5"
                                    class="text-center text-muted py-4">
                                    No users found.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            {{-- Pagination --}}
            <div class="mt-3">
                {{ $users->links() }}
            </div>

        </div>

    </div>

</div>

@endsection

