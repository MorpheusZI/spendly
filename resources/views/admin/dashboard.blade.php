@extends('layouts.app')
@section('title', 'Panel Administrator — Spendly')

@section('content')
<div class="mb-6">
    <span class="inline-block px-2.5 py-1 rounded-md bg-zinc-900 text-white text-xs font-semibold mb-2">
        Mode Administrator
    </span>
    <h1 class="text-2xl font-bold text-zinc-900 tracking-tight">Manajemen Pengguna &amp; Sistem</h1>
    <p class="text-sm text-zinc-500 mt-1">Pantau aktivitas pengguna terdaftar dan kelola hak akses akun</p>
</div>

<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
    <div class="bg-white rounded-2xl border border-zinc-200 p-5">
        <p class="text-xs font-medium text-zinc-400">Total Pengguna</p>
        <p class="text-2xl font-bold text-zinc-900 mt-1">{{ $stats['total_users'] }}</p>
    </div>
    <div class="bg-white rounded-2xl border border-zinc-200 p-5">
        <p class="text-xs font-medium text-zinc-400">Administrator</p>
        <p class="text-2xl font-bold text-zinc-900 mt-1">{{ $stats['total_admins'] }}</p>
    </div>
    <div class="bg-white rounded-2xl border border-zinc-200 p-5">
        <p class="text-xs font-medium text-zinc-400">Total Transaksi</p>
        <p class="text-2xl font-bold text-zinc-900 mt-1">{{ $stats['total_transactions'] }}</p>
    </div>
    <div class="bg-white rounded-2xl border border-zinc-200 p-5">
        <p class="text-xs font-medium text-zinc-400">Total Jurnal</p>
        <p class="text-2xl font-bold text-zinc-900 mt-1">{{ $stats['total_journals'] }}</p>
    </div>
</div>

<div class="bg-white rounded-2xl border border-zinc-200 overflow-hidden shadow-sm">
    <div class="px-6 py-4 border-b border-zinc-100">
        <h2 class="text-base font-bold text-zinc-900">Daftar Akun Terdaftar</h2>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-zinc-50 text-xs font-semibold text-zinc-500 uppercase tracking-wider border-b border-zinc-100">
                    <th class="py-3.5 px-6">Pengguna</th>
                    <th class="py-3.5 px-4">Role</th>
                    <th class="py-3.5 px-4 text-center">Transaksi</th>
                    <th class="py-3.5 px-4 text-center">Jurnal</th>
                    <th class="py-3.5 px-6 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-zinc-100 text-sm">
                @foreach ($users as $user)
                    <tr class="hover:bg-zinc-50/70 transition">
                        <td class="py-3.5 px-6">
                            <p class="font-semibold text-zinc-900">{{ $user->name }}</p>
                            <p class="text-xs text-zinc-400">{{ $user->email }}</p>
                        </td>
                        <td class="py-3.5 px-4">
                            <span class="px-2.5 py-1 rounded-full text-xs font-semibold {{ $user->role === 'admin' ? 'bg-zinc-900 text-white' : 'bg-zinc-100 text-zinc-600' }}">
                                {{ ucfirst($user->role) }}
                            </span>
                        </td>
                        <td class="py-3.5 px-4 text-center font-medium text-zinc-600">{{ $user->transactions_count }}</td>
                        <td class="py-3.5 px-4 text-center font-medium text-zinc-600">{{ $user->journal_entries_count }}</td>
                        <td class="py-3.5 px-6 text-right">
                            @if ($user->id !== auth()->id())
                                <div class="inline-flex items-center gap-2">
                                    <form method="POST" action="{{ route('admin.users.toggle-role', $user->id) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="px-3 py-1.5 rounded-lg border border-zinc-200 text-xs font-medium text-zinc-600 hover:bg-zinc-100">
                                            Ubah Role
                                        </button>
                                    </form>
                                    <form method="POST" action="{{ route('admin.users.destroy', $user->id) }}" onsubmit="return confirm('Yakin hapus pengguna ini beserta seluruh datanya?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-3 py-1.5 rounded-lg bg-zinc-100 text-xs font-medium text-zinc-700 hover:bg-rose-50 hover:text-rose-600">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            @else
                                <span class="text-xs text-zinc-400 italic">Akun Anda</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="px-6 py-4 border-t border-zinc-100">
        {{ $users->links() }}
    </div>
</div>
@endsection