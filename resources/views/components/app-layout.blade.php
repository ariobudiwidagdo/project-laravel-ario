<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ isset($header) ? '' : 'Dashboard' }} - {{ config('app.name') }}</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 100 100%22><text y=%22.9em%22 font-size=%2290%22>🪶</text></svg>">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body x-data="site" class="min-h-screen bg-cream-50 flex flex-col">
    @include('partials.flash-banner')

    <header class="bg-white/80 backdrop-blur-xl border-b border-ink-100/60 sticky top-0 z-40">
        <div class="container">
            <div class="flex items-center justify-between h-16">
                <a href="{{ request()->routeIs('admin.*') ? route('admin.dashboard') : route('dashboard') }}" class="flex items-center gap-2.5">
                    <div class="w-9 h-9 rounded-xl bg-nusalocal-gradient flex items-center justify-center text-white shadow-nusalocal-card">🪶</div>
                    <div class="hidden sm:block">
                        <div class="font-extrabold text-ink-900 text-sm leading-none tracking-tight" style="font-family: 'Fraunces', serif;">NusaLocal</div>
                        <div class="text-[11px] text-ink-500 font-medium mt-0.5">{{ request()->routeIs('admin.*') ? 'Panel Admin' : 'Dashboard' }}</div>
                    </div>
                </a>

                <div class="flex items-center gap-2 sm:gap-3">
                    <a href="{{ route('home') }}" target="_blank" class="btn-secondary !px-3 !py-2 text-xs">
                        🌐 Lihat Situs
                    </a>
                    @includeWhen(auth()->check(), 'partials.user-dropdown')
                </div>
            </div>
        </div>
    </header>

    <div class="flex flex-1 w-full">
        @if(auth()->check())
            @include('partials.sidebar')
        @endif

        <main class="flex-1 min-w-0">
            @if (isset($header))
                <div class="bg-white/60 backdrop-blur border-b border-ink-100/60">
                    <div class="container py-6">
                        {{ $header }}
                    </div>
                </div>
            @endif

            <div class="page-content">
                {{ $slot }}
            </div>
        </main>
    </div>

    <footer class="bg-white border-t border-ink-100/60 mt-auto">
        <div class="container py-4 text-xs text-ink-500 text-center">
            © {{ date('Y') }} NusantaraLocal · Jelajah Lokal Nusantara · Dibuat dengan ✨
        </div>
    </footer>

    @stack('scripts')
</body>
</html>
