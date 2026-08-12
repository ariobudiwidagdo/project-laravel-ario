<nav class="flex items-center justify-between h-16 lg:h-20">
    <a href="{{ route('home') }}" class="flex items-center gap-3 group">
        <div class="relative w-11 h-11 rounded-2xl bg-nusalocal-gradient flex items-center justify-center text-white text-2xl shadow-nusalocal-card group-hover:scale-110 group-hover:-rotate-3 transition-all duration-300 overflow-hidden">
            <span class="relative z-10">🪶</span>
            <span class="absolute inset-0 bg-white/20 translate-x-[-120%] skew-x-[-12deg] group-hover:animate-shine"></span>
        </div>
        <div class="hidden sm:block">
            <div class="font-black text-ink-900 leading-none tracking-tight text-xl font-serif-display">
                Nusa<span class="gradient-text">Local</span>
            </div>
            <div class="text-[11px] font-semibold text-ink-500 mt-1 tracking-wide uppercase">Jelajah Lokal Nusantara</div>
        </div>
    </a>

    <div class="hidden lg:flex items-center gap-1 p-1.5 rounded-2xl bg-white/50 ring-1 ring-ink-200/50 backdrop-blur-xl">
        <x-nav-link :href="route('home')" :active="request()->routeIs('home')">Beranda</x-nav-link>
        <x-nav-link :href="route('umkm.index')" :active="request()->routeIs('umkm.*')">UMKM</x-nav-link>
        <x-nav-link :href="route('tourism.index')" :active="request()->routeIs('tourism.*')">Wisata</x-nav-link>
        <x-nav-link :href="route('articles.index')" :active="request()->routeIs('articles.*')">Cerita</x-nav-link>
    </div>

    <div class="flex items-center gap-2 sm:gap-3">
        <button
            type="button"
            x-on:click="searchOpen = true; $nextTick(() => $refs.searchInput.focus())"
            class="w-11 h-11 rounded-2xl bg-white ring-1 ring-ink-200/80 hover:ring-brand-300 hover:bg-brand-50 text-ink-600 hover:text-brand-700 transition flex items-center justify-center shadow-sm"
            aria-label="Cari"
        >
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196-5.196a7.5 7.5 0 0010.607 10.607z"/></svg>
        </button>

        @auth
            <x-dropdown align="right" width="56">
                <x-slot name="trigger">
                    <button class="flex items-center gap-2.5 px-2.5 py-2 rounded-2xl hover:bg-white ring-1 hover:ring-ink-200 transition">
                        <div class="w-10 h-10 rounded-2xl bg-nusalocal-gradient flex items-center justify-center text-white font-black shadow-nusalocal-card">
                            {{ auth()->user()->name ? mb_substr(auth()->user()->name, 0, 1) : 'U' }}
                        </div>
                        <span class="hidden md:block text-sm font-bold text-ink-800">{{ auth()->user()->name }}</span>
                        <svg class="w-4 h-4 text-ink-400 hidden md:block" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.3"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                    </button>
                </x-slot>
                <x-slot name="content">
                    <div class="px-4 py-3.5 border-b border-ink-100 bg-mesh-brand">
                        <div class="font-bold text-ink-900 text-sm">{{ auth()->user()->name }}</div>
                        <div class="text-xs text-ink-500 font-medium">{{ auth()->user()->email }}</div>
                        <div class="mt-2">
                            @php
                                $roleBadge = match(auth()->user()->role) {
                                    'admin' => '<span class="badge-gold">Admin</span>',
                                    'editor' => '<span class="badge-brand">Editor</span>',
                                    default => '<span class="badge-ink">User</span>',
                                };
                            @endphp
                            {!! $roleBadge !!}
                        </div>
                    </div>
                    <x-dropdown-link :href="route('dashboard')">🏡 Dashboard</x-dropdown-link>
                    @if(auth()->user()->isAdminOrEditor())
                    <x-dropdown-link :href="route('admin.dashboard')">⚙️ Panel Admin</x-dropdown-link>
                    @endif
                    <x-dropdown-link :href="route('profile.edit')">👤 Pengaturan Profil</x-dropdown-link>
                    <div class="border-t border-ink-100 my-1"></div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <x-dropdown-link :href="route('logout')"
                            onclick="event.preventDefault(); this.closest('form').submit();"
                            class="!text-rose-600 hover:!bg-rose-50 hover:!text-rose-700"
                        >🚪 Keluar</x-dropdown-link>
                    </form>
                </x-slot>
            </x-dropdown>
        @else
            <a href="{{ route('login') }}" class="btn-secondary hidden sm:inline-flex">Masuk</a>
            <a href="{{ route('register') }}" class="btn-primary">Daftar</a>
        @endauth

        <button
            x-on:click="mobileMenuOpen = !mobileMenuOpen"
            class="lg:hidden w-11 h-11 rounded-2xl bg-white ring-1 ring-ink-200/70 flex items-center justify-center text-ink-600 hover:bg-cream-100 transition shadow-sm"
            aria-label="Menu"
        >
            <svg x-show="!mobileMenuOpen" x-cloak xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5"/></svg>
            <svg x-show="mobileMenuOpen" xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>
    </div>
</nav>

<div x-show="mobileMenuOpen"
    x-transition:enter="transition ease-out duration-200"
    x-transition:enter-start="opacity-0 transform -translate-y-2"
    x-transition:enter-end="opacity-100 transform translate-y-0"
    x-on:click.away="mobileMenuOpen = false"
    class="lg:hidden border-t border-ink-200/40 bg-cream-50/95 backdrop-blur-2xl py-5"
    x-cloak
>
    <div class="flex flex-col gap-1">
        <x-mobile-nav-link :href="route('home')" :active="request()->routeIs('home')">🏡 Beranda</x-mobile-nav-link>
        <x-mobile-nav-link :href="route('umkm.index')" :active="request()->routeIs('umkm.*')">🏪 UMKM Lokal</x-mobile-nav-link>
        <x-mobile-nav-link :href="route('tourism.index')" :active="request()->routeIs('tourism.*')">🌴 Destinasi</x-mobile-nav-link>
        <x-mobile-nav-link :href="route('articles.index')" :active="request()->routeIs('articles.*')">📖 Cerita &amp; Artikel</x-mobile-nav-link>
        <x-mobile-nav-link :href="route('search')">🔍 Pencarian</x-mobile-nav-link>
        @auth
            <div class="my-2 border-t border-ink-200/40"></div>
            <x-mobile-nav-link :href="route('dashboard')">📊 Dashboard</x-mobile-nav-link>
            @if(auth()->user()->isAdminOrEditor())
                <x-mobile-nav-link :href="route('admin.dashboard')">⚙️ Panel Admin</x-mobile-nav-link>
            @endif
        @endauth
    </div>
</div>

<div x-show="searchOpen"
    x-transition.opacity
    class="fixed inset-0 z-[80] bg-ink-900/70 backdrop-blur-xl flex items-start justify-center p-4 pt-24 sm:pt-32"
    x-on:keydown.escape.window="searchOpen = false"
    x-cloak
>
    <div x-show="searchOpen"
        x-on:click.away="searchOpen = false"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 scale-90 -translate-y-6"
        x-transition:enter-end="opacity-100 scale-100 translate-y-0"
        class="w-full max-w-3xl card shadow-nusalocal-lg overflow-hidden"
    >
        <form action="{{ route('search') }}" method="GET">
            <div class="flex items-center gap-2 px-5 py-4">
                <div class="w-10 h-10 rounded-xl bg-nusalocal-gradient flex items-center justify-center shadow-nusalocal-card flex-shrink-0">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-white" fill="none" viewBox="0 0 24 24" stroke-width="2.4" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z"/></svg>
                </div>
                <input
                    x-ref="searchInput"
                    type="text"
                    name="q"
                    placeholder="Jelajahi UMKM, destinasi wisata, cerita lokal Nusantara..."
                    class="flex-1 text-lg font-semibold py-3 px-3 border-0 focus:ring-0 placeholder:text-ink-400 bg-transparent"
                    autocomplete="off"
                >
                <button type="button" x-on:click="searchOpen = false" class="w-10 h-10 rounded-xl hover:bg-ink-100 flex items-center justify-center text-ink-500">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            <div class="border-t border-ink-200/60 px-5 py-4 flex flex-wrap items-center gap-3 justify-between bg-gradient-to-br from-brand-50/60 to-gold-50/40">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="text-xs font-bold text-ink-500 uppercase tracking-wider">Cepat:</span>
                    <button type="submit" name="tipe" value="umkm" class="badge-brand hover:bg-brand-200">🏪 UMKM</button>
                    <button type="submit" name="tipe" value="pariwisata" class="badge-jade hover:opacity-90">🌴 Wisata</button>
                    <button type="submit" name="tipe" value="berita" class="badge-gold">📖 Cerita</button>
                </div>
                <kbd class="hidden sm:inline-flex text-[11px] font-mono font-bold px-2.5 py-1.5 rounded-xl bg-white ring-1 ring-ink-200/80 text-ink-500">↵ Enter</kbd>
            </div>
        </form>
    </div>
</div>
