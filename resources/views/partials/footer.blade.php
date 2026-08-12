<div class="relative border-t border-ink-200/60 overflow-hidden">
    <div class="absolute inset-0 pointer-events-none bg-mesh-brand opacity-70"></div>
    <div class="container relative py-20 grid gap-14 lg:grid-cols-12 lg:gap-10">
        <div class="lg:col-span-5 space-y-6">
            <div class="flex items-center gap-3">
                <div class="relative w-14 h-14 rounded-[22px] bg-nusalocal-gradient flex items-center justify-center text-3xl shadow-nusalocal-card overflow-hidden">
                    <span class="relative z-10">🪶</span>
                </div>
                <div>
                    <div class="font-black text-ink-900 leading-none tracking-tight text-2xl font-serif-display">
                        Nusa<span class="gradient-text">Local</span>
                    </div>
                    <div class="text-[11px] font-bold text-ink-500 mt-1 tracking-wider uppercase">Jelajah Lokal Nusantara</div>
                </div>
            </div>
            <p class="text-ink-600 leading-relaxed max-w-lg font-medium">
                Platform temukan UMKM unggulan, destinasi wisata tersembunyi, dan cerita inspiratif dari penjuru Nusantara.
                <strong class="text-ink-900">#BanggaBuatanLokal</strong> sejak 2025.
            </p>
            <div class="flex flex-wrap items-center gap-3 pt-1">
                @foreach(['instagram' => '📸', 'tiktok' => '🎵', 'twitter' => '🐦', 'youtube' => '📺', 'facebook' => '📘'] as $social => $icon)
                    <a href="{{ config("site.socials.$social", '#') }}" target="_blank" rel="noopener"
                       class="w-12 h-12 rounded-2xl bg-white ring-1 ring-ink-200/60 text-ink-600 hover:text-brand-700 hover:ring-brand-300 hover:bg-brand-50 hover:-translate-y-0.5 hover:shadow-nusalocal-card transition-all flex items-center justify-center"
                       aria-label="{{ ucfirst($social) }}">
                        <span class="text-xl">{{ $icon }}</span>
                    </a>
                @endforeach
            </div>
            <div class="card p-5 bg-white/60">
                <div class="flex items-start gap-4">
                    <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-gold-300 to-gold-500 flex items-center justify-center text-2xl shadow-nusalocal-gold flex-shrink-0">💌</div>
                    <div class="flex-1 min-w-0">
                        <div class="font-black text-ink-900">Newsletter Cerita Lokal</div>
                        <div class="text-sm text-ink-500 font-semibold mt-0.5">Kirim 1x/minggu, TANPA SPAM.</div>
                    </div>
                </div>
                <form class="mt-4 flex gap-2" onsubmit="event.preventDefault(); alert('✨ Berhasil subscribe! Nantikan cerita lokal menarik di inbox kamu.');">
                    <input type="email" placeholder="email@kamu.com" class="flex-1 input-base !py-3 !text-sm min-w-0">
                    <button type="submit" class="btn-primary !py-3 whitespace-nowrap">Gabung</button>
                </form>
            </div>
        </div>

        <div class="lg:col-span-3">
            <h4 class="font-black text-lg text-ink-900 mb-5 tracking-tight">Jelajahi</h4>
            <ul class="space-y-3.5">
                <li><a href="{{ route('home') }}" class="text-ink-600 hover:text-brand-700 transition font-semibold text-sm inline-flex items-center gap-2 group"><span class="w-1.5 h-1.5 rounded-full bg-ink-300 group-hover:bg-brand-500 transition"></span>Beranda</a></li>
                <li><a href="{{ route('umkm.index') }}" class="text-ink-600 hover:text-brand-700 transition font-semibold text-sm inline-flex items-center gap-2 group"><span class="w-1.5 h-1.5 rounded-full bg-ink-300 group-hover:bg-brand-500 transition"></span>Direktori UMKM</a></li>
                <li><a href="{{ route('tourism.index') }}" class="text-ink-600 hover:text-brand-700 transition font-semibold text-sm inline-flex items-center gap-2 group"><span class="w-1.5 h-1.5 rounded-full bg-ink-300 group-hover:bg-brand-500 transition"></span>Destinasi Wisata</a></li>
                <li><a href="{{ route('articles.index') }}" class="text-ink-600 hover:text-brand-700 transition font-semibold text-sm inline-flex items-center gap-2 group"><span class="w-1.5 h-1.5 rounded-full bg-ink-300 group-hover:bg-brand-500 transition"></span>Cerita &amp; Artikel</a></li>
                <li><a href="{{ route('search') }}" class="text-ink-600 hover:text-brand-700 transition font-semibold text-sm inline-flex items-center gap-2 group"><span class="w-1.5 h-1.5 rounded-full bg-ink-300 group-hover:bg-brand-500 transition"></span>Pencarian Global</a></li>
                <li><a href="{{ route('login') }}" class="text-ink-600 hover:text-brand-700 transition font-semibold text-sm inline-flex items-center gap-2 group"><span class="w-1.5 h-1.5 rounded-full bg-ink-300 group-hover:bg-brand-500 transition"></span>Mitra &amp; Login</a></li>
            </ul>
        </div>

        <div class="lg:col-span-2">
            <h4 class="font-black text-lg text-ink-900 mb-5 tracking-tight">Kategori Populer</h4>
            <ul class="space-y-3.5">
                @php
                    $footerUmkmCats = \App\Models\Category::ofType('umkm')->ordered()->limit(5)->get();
                @endphp
                @foreach($footerUmkmCats as $cat)
                    <li>
                        <a href="{{ route('umkm.index', ['kategori' => $cat->slug]) }}" class="text-ink-600 hover:text-brand-700 transition font-semibold text-sm inline-flex items-center gap-2 group">
                            <span class="text-base">{{ $cat->icon }}</span>
                            {{ $cat->name }}
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>

        <div class="lg:col-span-2">
            <h4 class="font-black text-lg text-ink-900 mb-5 tracking-tight">Kantor</h4>
            <ul class="space-y-4 text-ink-600 text-sm font-semibold">
                <li class="flex items-start gap-3">
                    <span class="text-xl flex-shrink-0">📍</span>
                    <span class="leading-relaxed">{{ config('site.contact.address') }}</span>
                </li>
                <li class="flex items-center gap-3">
                    <span class="text-xl flex-shrink-0">📧</span>
                    <a href="mailto:{{ config('site.contact.email') }}" class="hover:text-brand-700 transition break-all">
                        {{ config('site.contact.email') }}
                    </a>
                </li>
                <li class="flex items-center gap-3">
                    <span class="text-xl flex-shrink-0">📞</span>
                    <a href="tel:{{ config('site.contact.phone') }}" class="hover:text-brand-700 transition">
                        {{ config('site.contact.phone') }}
                    </a>
                </li>
                <li class="flex items-center gap-3">
                    <span class="text-xl flex-shrink-0">💬</span>
                    <a href="#" class="hover:text-brand-700 transition">
                        WhatsApp CS
                    </a>
                </li>
            </ul>
        </div>
    </div>

    <div class="relative border-t border-ink-200/60">
        <div class="container py-6 flex flex-col sm:flex-row items-center justify-between gap-5 text-xs font-bold text-ink-500">
            <p>&copy; {{ date('Y') }} NusaLocal — <span class="gradient-text">Jelajah Lokal Nusantara</span>. Dibuat dengan 🪶 untuk Indonesia.</p>
            <div class="flex flex-wrap items-center gap-x-6 gap-y-2">
                <a href="#" class="hover:text-brand-700 transition">Kebijakan Privasi</a>
                <a href="#" class="hover:text-brand-700 transition">Syarat &amp; Ketentuan</a>
                <a href="#" class="hover:text-brand-700 transition">Dokumentasi API</a>
                <span class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-jade-500/10 text-jade-600 ring-1 ring-jade-500/20">
                    <span class="w-2 h-2 rounded-full bg-jade-500 animate-pulse"></span>
                    All systems operational
                </span>
            </div>
        </div>
    </div>
</div>
