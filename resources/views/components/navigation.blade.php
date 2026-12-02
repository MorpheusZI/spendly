<nav class="sticky top-0 z-40 bg-white/95 backdrop-blur-md border-b border-zinc-200">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex items-center gap-8">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5 group">
                    <div class="w-9 h-9 rounded-xl bg-zinc-900 text-white flex items-center justify-center font-bold text-lg group-hover:bg-zinc-700 transition">
                        S
                    </div>
                    <span class="font-bold text-lg tracking-tight text-zinc-900">Spendly</span>
                </a>

                <div class="hidden md:flex items-center gap-1">
                    @php
                        $navItems = [
                            ['route' => 'dashboard', 'label' => 'Dashboard', 'active' => 'dashboard'],
                            ['route' => 'transactions.index', 'label' => 'Transaksi', 'active' => 'transactions.*'],
                            ['route' => 'categories.index', 'label' => 'Kategori', 'active' => 'categories.*'],
                            ['route' => 'journal.index', 'label' => 'Jurnal', 'active' => 'journal.*'],
                            ['route' => 'reports.index', 'label' => 'Laporan', 'active' => 'reports.*'],
                            ['route' => 'currency.index', 'label' => 'Kurs', 'active' => 'currency.*'],
                        ];
                    @endphp

                    @foreach ($navItems as$item)
                        @if (Route::has($item['route']))
                            <a href="{{ route($item['route']) }}"
                               class="px-3.5 py-2 rounded-lg text-sm font-medium transition {{ request()->routeIs($item['active']) ? 'bg-zinc-100 text-zinc-900 font-semibold' : 'text-zinc-500 hover:text-zinc-900 hover:bg-zinc-50' }}">
                                {{ $item['label'] }}
                            </a>
                        @endif
                    @endforeach

                    @if (auth()->user()->role === 'admin' && Route::has('admin.dashboard'))
                        <a href="{{ route('admin.dashboard') }}"
                           class="px-3.5 py-2 rounded-lg text-sm font-medium transition {{ request()->routeIs('admin.*') ? 'bg-zinc-900 text-white' : 'text-zinc-700 border border-zinc-300 hover:bg-zinc-100' }}">
                            Panel Admin
                        </a>
                    @endif
                </div>
            </div>

            <div class="flex items-center gap-3">
                <a href="{{ route('profile.edit') }}" class="flex items-center gap-2.5 px-3 py-1.5 rounded-full hover:bg-zinc-100 transition">
                    <div class="w-8 h-8 rounded-full bg-zinc-200 text-zinc-800 flex items-center justify-center text-xs font-bold uppercase">
                        {{ substr(auth()->user()->name, 0, 1) }}
                    </div>
                    <div class="hidden sm:block text-left">
                        <p class="text-xs font-semibold text-zinc-800 leading-none">{{ auth()->user()->name }}</p>
                        <p class="text-[11px] text-zinc-400 mt-0.5 capitalize">{{ auth()->user()->role ?? 'user' }}</p>
                    </div>
                </a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="px-3 py-1.5 text-xs font-medium text-zinc-500 hover:text-zinc-900 hover:bg-zinc-100 rounded-lg transition">
                        Keluar
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="md:hidden border-t border-zinc-200 px-4 py-2 flex gap-2 overflow-x-auto bg-white">
        <a href="{{ route('dashboard') }}" class="px-3 py-1.5 rounded-lg text-xs font-medium whitespace-nowrap {{ request()->routeIs('dashboard') ? 'bg-zinc-100 text-zinc-900 font-semibold' : 'text-zinc-500' }}">Dashboard</a>
        <a href="{{ route('transactions.index') }}" class="px-3 py-1.5 rounded-lg text-xs font-medium whitespace-nowrap {{ request()->routeIs('transactions.*') ? 'bg-zinc-100 text-zinc-900 font-semibold' : 'text-zinc-500' }}">Transaksi</a>
        <a href="{{ route('categories.index') }}" class="px-3 py-1.5 rounded-lg text-xs font-medium whitespace-nowrap {{ request()->routeIs('categories.*') ? 'bg-zinc-100 text-zinc-900 font-semibold' : 'text-zinc-500' }}">Kategori</a>
        <a href="{{ route('journal.index') }}" class="px-3 py-1.5 rounded-lg text-xs font-medium whitespace-nowrap {{ request()->routeIs('journal.*') ? 'bg-zinc-100 text-zinc-900 font-semibold' : 'text-zinc-500' }}">Jurnal</a>
        <a href="{{ route('reports.index') }}" class="px-3 py-1.5 rounded-lg text-xs font-medium whitespace-nowrap {{ request()->routeIs('reports.*') ? 'bg-zinc-100 text-zinc-900 font-semibold' : 'text-zinc-500' }}">Laporan</a>
        @if (Route::has('currency.index'))
            <a href="{{ route('currency.index') }}" class="px-3 py-1.5 rounded-lg text-xs font-medium whitespace-nowrap {{ request()->routeIs('currency.*') ? 'bg-zinc-100 text-zinc-900 font-semibold' : 'text-zinc-500' }}">Kurs</a>
        @endif
        @if (auth()->user()->role === 'admin' && Route::has('admin.dashboard'))
            <a href="{{ route('admin.dashboard') }}" class="px-3 py-1.5 rounded-lg text-xs font-medium whitespace-nowrap bg-zinc-900 text-white">Admin</a>
        @endif
    </div>
</nav>