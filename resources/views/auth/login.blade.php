<x-guest-layout>
    <div class="mb-7 text-center sm:text-left">
        <div class="eyebrow mb-4">
            <span>🪶</span> Selamat datang kembali
        </div>
        <h1 class="font-serif-display font-black text-3xl sm:text-4xl text-ink-900 leading-tight mb-2">
            Ayo lanjutkan <span class="gradient-text">petualangan</span>mu
        </h1>
        <p class="text-ink-600 font-medium">Masuk ke akun NusaLocal — Jelajah Lokal Nusantara.</p>
    </div>

    @session('status')
        <div class="mb-6 p-4 rounded-2xl bg-brand-50 text-brand-700 text-sm font-bold ring-1 ring-brand-200/70 flex items-center gap-3">
            <span class="text-xl">✨</span>
            <span>{{ $value }}</span>
        </div>
    @endsession

    <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf
        <x-input label="Alamat Email" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
        <x-input label="Kata Sandi" type="password" name="password" required autocomplete="current-password" />
        <div class="flex items-center justify-between pt-1">
            <x-checkbox name="remember" label="Ingat saya di perangkat ini" />
            @if (Route::has('password.request'))
                <a class="text-sm font-black text-brand-700 hover:text-brand-800 transition inline-flex items-center gap-1" href="{{ route('password.request') }}">
                    Lupa sandi?
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2.6" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
                </a>
            @endif
        </div>
        <button type="submit" class="btn-primary w-full !py-4 text-base">
            Masuk ke Akun
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4.5 h-4.5" fill="none" viewBox="0 0 24 24" stroke-width="2.6" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M17.25 8.25L21 12m0 0l-3.75 3.75M21 12H3"/></svg>
        </button>
    </form>

    <div class="relative my-8 flex items-center">
        <div class="flex-grow border-t border-ink-200/70"></div>
        <span class="mx-4 text-xs font-black uppercase tracking-widest text-ink-500">Atau</span>
        <div class="flex-grow border-t border-ink-200/70"></div>
    </div>

    <div class="grid grid-cols-2 gap-3 mb-6">
        @foreach([['e' => '🔵', 'l' => 'Google'], ['e' => '⚫', 'l' => 'Apple ID']] as $p)
            <button type="button" class="inline-flex items-center justify-center gap-2.5 px-4 py-3 rounded-2xl bg-white ring-1 ring-ink-200/80 hover:ring-brand-300 hover:bg-brand-50/60 hover:text-brand-700 hover:-translate-y-0.5 transition-all text-sm font-black text-ink-800 shadow-sm">
                <span>{{ $p['e'] }}</span> {{ $p['l'] }}
            </button>
        @endforeach
    </div>

    <div class="text-center text-sm text-ink-600 font-semibold">
        Belum menjadi bagian dari NusaLocal?
        <a href="{{ route('register') }}" class="font-black gradient-text hover:opacity-80 transition ml-1">Daftar sekarang →</a>
    </div>
</x-guest-layout>
