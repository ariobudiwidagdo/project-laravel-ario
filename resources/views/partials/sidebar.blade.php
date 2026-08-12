{{-- Mobile toggle --}}
<button
    type="button"
    x-on:click="$store.sidebar = !$store.sidebar"
    class="lg:hidden fixed bottom-6 left-6 z-50 w-12 h-12 rounded-2xl bg-nusalocal-gradient text-white shadow-xl shadow-brand-600/40 flex items-center justify-center text-xl"
    aria-label="Toggle menu"
    x-data
    x-init="Alpine.store('sidebar', false)"
>
    ☰
</button>

{{-- Sidebar --}}
<aside
    x-data
    x-bind:class="$store.sidebar ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
    x-transition:enter="transition ease-out duration-200"
    class="fixed lg:sticky lg:top-16 bottom-0 left-0 z-40 w-64 h-[calc(100vh-4rem)] bg-white border-r border-slate-100 overflow-y-auto transition-transform pt-5 pb-8"
>
    <nav class="px-3 space-y-1" aria-label="Sidebar">
        @php
            $isAdmin = request()->routeIs('admin.*');
            $adminLinks = [
                [
                    'route' => 'admin.dashboard',
                    'label' => 'Dashboard',
                    'icon' => '📊',
                    'active' => request()->routeIs('admin.dashboard'),
                ],
                [
                    'route' => 'admin.kategori.index',
                    'label' => 'Kategori',
                    'icon' => '📁',
                    'active' => request()->routeIs('admin.kategori.*'),
                    'role' => 'admin',
                ],
                [
                    'route' => 'admin.umkm.index',
                    'label' => 'Kelola UMKM',
                    'icon' => '🏪',
                    'active' => request()->routeIs('admin.umkm.*'),
                ],
                [
                    'route' => 'admin.pariwisata.index',
                    'label' => 'Kelola Wisata',
                    'icon' => '✈️',
                    'active' => request()->routeIs('admin.pariwisata.*'),
                ],
                [
                    'route' => 'admin.berita.index',
                    'label' => 'Kelola Berita',
                    'icon' => '📰',
                    'active' => request()->routeIs('admin.berita.*'),
                ],
            ];
            $userLinks = [
                [
                    'route' => 'dashboard',
                    'label' => 'Dashboard User',
                    'icon' => '🏠',
                    'active' => request()->routeIs('dashboard'),
                ],
                [
                    'route' => 'profile.edit',
                    'label' => 'Profil Saya',
                    'icon' => '👤',
                    'active' => request()->routeIs('profile.*'),
                ],
            ];
            $links = $isAdmin ? $adminLinks : $userLinks;
        @endphp

        <div class="px-3 mb-3">
            <div class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Menu</div>
        </div>

        @foreach($links as $link)
            @isset($link['role'])
                @continue(!auth()->user()->hasRole($link['role']))
            @endisset
            <a
                href="{{ route($link['route']) }}"
                class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-semibold transition {{ $link['active'] ? 'bg-brand-50 text-brand-700 shadow-sm' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}"
            >
                <span class="text-xl">{{ $link['icon'] }}</span>
                <span class="flex-1">{{ $link['label'] }}</span>
                @if($link['active'])
                    <span class="w-1.5 h-1.5 rounded-full bg-brand-500"></span>
                @endif
            </a>
        @endforeach

        @if($isAdmin && auth()->user()->isAdminOrEditor())
            <div class="px-3 mt-6 mb-3">
                <div class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Lihat</div>
            </div>
            @foreach([
                ['route' => 'home', 'label' => 'Halaman Depan', 'icon' => '🌐'],
                ['route' => 'umkm.index', 'label' => 'Daftar UMKM', 'icon' => '🏪'],
                ['route' => 'tourism.index', 'label' => 'Daftar Wisata', 'icon' => '✈️'],
                ['route' => 'articles.index', 'label' => 'Daftar Berita', 'icon' => '📰'],
            ] as $l)
                <a href="{{ route($l['route']) }}" target="_blank" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-semibold text-slate-600 hover:bg-slate-100 hover:text-slate-900 transition">
                    <span class="text-xl">{{ $l['icon'] }}</span>
                    <span class="flex-1">{{ $l['label'] }}</span>
                    <span class="text-slate-400 text-xs">↗</span>
                </a>
            @endforeach
        @endif
    </nav>
</aside>
