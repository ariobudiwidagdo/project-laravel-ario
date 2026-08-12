<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? config('app.name') }}</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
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
</head>
<body class="min-h-screen antialiased relative overflow-x-hidden bg-cream-50">
    <div class="absolute inset-0 pointer-events-none bg-mesh-brand opacity-80"></div>
    <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 relative">
        <div class="w-full max-w-5xl px-4 sm:px-6 grid lg:grid-cols-5 lg:gap-10 items-center py-6">
            <div class="lg:col-span-2 hidden lg:flex flex-col gap-8 pr-6">
                <a href="{{ route('home') }}" class="flex items-center gap-3 group">
                    <div class="relative w-14 h-14 rounded-[22px] bg-nusalocal-gradient flex items-center justify-center text-white text-3xl shadow-nusalocal-card overflow-hidden group-hover:scale-110 transition">
                        🪶
                    </div>
                    <div>
                        <div class="font-black text-ink-900 leading-none tracking-tight text-2xl font-serif-display">
                            Nusa<span class="gradient-text">Local</span>
                        </div>
                        <div class="text-[11px] font-bold text-ink-500 mt-1 tracking-wider uppercase">Jelajah Lokal Nusantara</div>
                    </div>
                </a>

                <div class="rounded-[32px] p-7 lg:p-8 bg-nusalocal-gradient text-white shadow-nusalocal-lg relative overflow-hidden">
                    <div class="absolute -top-14 -right-14 w-52 h-52 rounded-full bg-white/10 blur-3xl animate-blob-morph"></div>
                    <div class="absolute -bottom-20 -left-16 w-60 h-60 rounded-full bg-gold-300/40 blur-3xl animate-blob-morph"></div>
                    <div class="relative z-10">
                        <div class="flex -space-x-3 mb-6">
                            @foreach(['🧕', '👨🏽‍🌾', '👩🏽‍🍳', '🧑🏽‍🎨'] as $u)
                                <div class="w-11 h-11 rounded-2xl ring-2 ring-brand-500/40 bg-white/90 shadow-md flex items-center justify-center text-lg">{{ $u }}</div>
                            @endforeach
                        </div>
                        <h2 class="font-serif-display font-black text-3xl lg:text-4xl leading-tight mb-4">
                            Gabung komunitas <span class="italic text-gold-300">pendukung lokal</span>
                        </h2>
                        <p class="text-white/85 font-medium text-sm leading-relaxed mb-8">
                            Bergabunglah dengan 198+ UMKM, pencinta wisata, dan pembaca cerita lokal inspiratif dari seluruh Nusantara.
                        </p>
                        <div class="grid grid-cols-2 gap-3 text-sm">
                            <div class="rounded-2xl bg-white/10 backdrop-blur-xl ring-1 ring-white/20 p-4">
                                <div class="text-2xl mb-1">🏪</div>
                                <div class="font-black">UMKM Terkurasi</div>
                            </div>
                            <div class="rounded-2xl bg-white/10 backdrop-blur-xl ring-1 ring-white/20 p-4 mt-5">
                                <div class="text-2xl mb-1">🌴</div>
                                <div class="font-black">Wisata Tersembunyi</div>
                            </div>
                            <div class="rounded-2xl bg-white/10 backdrop-blur-xl ring-1 ring-white/20 p-4">
                                <div class="text-2xl mb-1">📖</div>
                                <div class="font-black">Cerita Inspiratif</div>
                            </div>
                            <div class="rounded-2xl bg-white/10 backdrop-blur-xl ring-1 ring-white/20 p-4 mt-5">
                                <div class="text-2xl mb-1">🤝</div>
                                <div class="font-black">100% Gratis</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-3 w-full">
                <div class="sm:hidden mb-8">
                    <a href="{{ route('home') }}" class="flex items-center gap-3 justify-center">
                        <div class="w-11 h-11 rounded-[20px] bg-nusalocal-gradient flex items-center justify-center text-white text-2xl shadow-nusalocal-card">🪶</div>
                        <div class="font-black text-ink-900 text-xl font-serif-display">Nusa<span class="gradient-text">Local</span></div>
                    </a>
                </div>
                <div class="w-full sm:max-w-md lg:max-w-lg mx-auto p-6 sm:p-8 lg:p-10 glass shadow-nusalocal-card ring-1 ring-white/80 rounded-[32px]">
                    {{ $slot }}
                </div>
            </div>
        </div>
    </div>
</body>
</html>
