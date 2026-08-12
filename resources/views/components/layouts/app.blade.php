<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $seo['title'] ?? config('app.name') }}</title>
    <meta name="description" content="{{ $seo['description'] ?? config('site.description') }}">
    <meta name="keywords" content="{{ $seo['keywords'] ?? config('site.seo.keywords') }}">
    <meta name="author" content="{{ $seo['author'] ?? config('site.seo.author') }}">
    <meta property="og:type" content="website">
    <meta property="og:locale" content="id_ID">
    <meta property="og:title" content="{{ $seo['title'] ?? config('app.name') }}">
    <meta property="og:description" content="{{ $seo['description'] ?? '' }}">
    <meta property="og:url" content="{{ $seo['url'] ?? url()->current() }}">
    <meta property="og:image" content="{{ $seo['image'] ?? '' }}">
    <meta property="og:site_name" content="{{ config('app.name') }}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $seo['title'] ?? config('app.name') }}">
    <meta name="twitter:description" content="{{ $seo['description'] ?? '' }}">
    <meta name="twitter:image" content="{{ $seo['image'] ?? '' }}">
    <link rel="canonical" href="{{ url()->current() }}">
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 100 100%22><text y=%22.9em%22 font-size=%2290%22>🪶</text></svg>">
    <script>
        (function() {
            try {
                const theme = (typeof localStorage !== 'undefined') ? (localStorage.getItem('theme') ?? 'light') : 'light';
                if (theme === 'dark') document.documentElement.classList.add('dark');
            } catch (e) {}
        })();
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body x-data="site" class="min-h-screen flex flex-col">
    <a href="#main-content" class="sr-only focus:not-sr-only focus:fixed focus:top-4 focus:left-4 focus:z-[100] focus:px-6 focus:py-3 focus:rounded-2xl focus:bg-nusalocal-gradient focus:text-white focus:shadow-nusalocal-lg">Lewati ke konten utama</a>

    @include('partials.flash-banner')

    <header class="sticky top-0 z-50 nav-blur">
        <div class="container">
            @include('partials.navigation')
        </div>
    </header>

    <main id="main-content" class="flex-1">
        {{ $slot }}
    </main>

    <footer class="relative mt-24 overflow-hidden border-t border-ink-200/60">
        @include('partials.footer')
    </footer>

    <button
        x-data="{ show: false }"
        x-on:scroll.window="show = window.scrollY > 500"
        x-show="show"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 translate-y-4"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-on:click="window.scrollTo({ top: 0, behavior: 'smooth' })"
        class="fixed bottom-6 right-6 z-40 w-14 h-14 rounded-2xl bg-nusalocal-gradient text-white shadow-nusalocal-lg hover:-translate-y-0.5 transition flex items-center justify-center"
        aria-label="Kembali ke atas"
        x-cloak
    >
        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 15l7-7 7 7"/></svg>
    </button>

    <div
        x-show="toast.show"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:translate-x-4"
        x-transition:enter-end="opacity-100 translate-y-0 sm:translate-x-0"
        class="fixed bottom-6 left-6 z-50 max-w-sm"
        x-cloak
    >
        <div class="glass rounded-2xl p-4 flex items-start gap-3 shadow-nusalocal-card ring-1"
            :class="toast.type === 'error' ? 'ring-rose-300 border-l-4 border-rose-500' : 'ring-brand-200 border-l-4 border-brand-500'"
        >
            <span class="text-2xl flex-shrink-0" x-text="toast.type === 'error' ? '❌' : '✨'"></span>
            <div class="flex-1">
                <p class="font-bold text-ink-900 text-sm" x-text="toast.message"></p>
            </div>
        </div>
    </div>

    @stack('scripts')
</body>
</html>
