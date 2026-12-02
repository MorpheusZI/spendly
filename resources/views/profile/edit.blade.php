@extends('layouts.app')

@section('title', 'Profil — Spendly')

@section('content')
<div class="max-w-xl mx-auto">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-zinc-900 tracking-tight">Profil</h1>
        <p class="text-sm text-zinc-500 mt-1">Kelola informasi akun dan foto profilmu.</p>
    </div>

    <div class="bg-white rounded-2xl border border-zinc-200 p-6 sm:p-8 shadow-sm space-y-6">
        <div class="flex items-center gap-4 pb-6 border-b border-zinc-100">
            @if ($user->profile_photo_path)
                <img src="{{ asset('storage/' . $user->profile_photo_path) }}" alt="Foto profil"
                     class="w-16 h-16 rounded-full object-cover border border-zinc-200">
            @else
                <div class="w-16 h-16 rounded-full bg-zinc-200 text-zinc-800 flex items-center justify-center text-xl font-bold">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>
            @endif
            <div>
                <h2 class="text-lg font-bold text-zinc-900">{{ $user->name }}</h2>
                <p class="text-sm text-zinc-500">{{ $user->email }}</p>
            </div>
        </div>

        <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label for="name" class="block text-xs font-semibold text-zinc-600 uppercase tracking-wider mb-1.5">Nama</label>
                <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}" required maxlength="255"
                       class="w-full rounded-xl border border-zinc-200 px-3.5 py-2.5 text-sm focus:border-zinc-500 focus:ring-2 focus:ring-zinc-200 outline-none">
                @error('name') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="email" class="block text-xs font-semibold text-zinc-600 uppercase tracking-wider mb-1.5">Email</label>
                <input type="email" name="email" id="email" value="{{ old('email', $user->email) }}" required maxlength="255"
                       class="w-full rounded-xl border border-zinc-200 px-3.5 py-2.5 text-sm focus:border-zinc-500 focus:ring-2 focus:ring-zinc-200 outline-none">
                @error('email') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="profile_photo" class="block text-xs font-semibold text-zinc-600 uppercase tracking-wider mb-1.5">Foto profil</label>
                <input type="file" name="profile_photo" id="profile_photo" accept=".jpg,.jpeg,.png,.webp"
                       class="w-full rounded-xl border border-zinc-200 px-3 py-2 text-sm text-zinc-600 file:mr-3 file:py-1 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-zinc-100 file:text-zinc-800">
                <p class="text-xs text-zinc-400 mt-1">JPG, PNG, WEBP — maksimal 2 MB.</p>
                @error('profile_photo') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="pt-4 border-t border-zinc-100 flex flex-wrap justify-end gap-2.5">
                @if ($user->profile_photo_path)
                    <button type="submit" form="remove-photo-form"
                            class="px-4 py-2.5 rounded-xl bg-zinc-100 hover:bg-rose-50 text-zinc-700 hover:text-rose-600 text-sm font-semibold transition">
                        Hapus foto
                    </button>
                @endif

                <button type="submit"
                        class="inline-flex items-center gap-1.5 px-5 py-2.5 rounded-xl bg-zinc-900 hover:bg-zinc-800 text-white text-sm font-semibold transition shadow-sm">
                    <i class="bi bi-check-lg"></i> Simpan profil
                </button>
            </div>
        </form>

        @if ($user->profile_photo_path)
            <form id="remove-photo-form" action="{{ route('profile.remove-photo') }}" method="POST"
                  onsubmit="return confirm('Yakin ingin menghapus foto profil?')">
                @csrf
                @method('DELETE')
            </form>
        @endif
    </div>
</div>
@endsection