<div class="relative">
    <div class="absolute inset-0 pointer-events-none bg-mesh-brand opacity-60"></div>
    <div class="container relative py-20 grid gap-16 lg:gap-10 lg:grid-cols-12 lg:py-24">
        <div class="lg:col-span-5 space-y-7">
            <div class="flex items-center gap-4">
                <div class="flex -space-x-3">
                    @foreach(['🧕', '👨🏽‍🌾', '👩🏽‍🍳', '🧑🏽‍🎨'] as $a)
                        <div class="w-10 h-10 rounded-2xl ring-2 ring-cream-50 bg-white shadow-md flex items-center justify-center text-lg">{{ $a }}</div>
                    @endforeach
                </div>
                <div class="eyebrow">
                    <span>✨</span> Dipercaya 200+ UMKM se-Nusantara
                </div>
            </div>

            <h1 class="heading-display">
                Jelajah <span class="gradient-text">Lokal</span>,<br>
                Temukan <span class="font-serif-display italic text-gold-700">Cerita</span> Nyata.
            </h1>

            <p class="text-lg sm:text-xl text-ink-600 leading-relaxed max-w-lg font-medium">
                Platform <strong class="text-ink-900">#BanggaBuatanLokal</strong> untuk menemukan <span class="bg-gold-100 px-2 py-0.5 rounded-lg text-gold-800 font-bold">UMKM unggulan</span>, <span class="bg-brand-100 px-2 py-0.5 rounded-lg text-brand-800 font-bold">destinasi tersembunyi</span>, dan cerita inspiratif dari seluruh penjuru Nusantara.
            </p>

            <form action="{{ route('search') }}" method="GET" class="relative max-w-xl">
                <div class="glass rounded-[28px] p-2 shadow-nusalocal-card flex items-center gap-2 ring-1 ring-white">
                    <div class="flex items-center gap-2 pl-3 text-ink-400 flex-shrink-0">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-brand-500" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z"/></svg>
                    </div>
                    <input type="text" name="q" placeholder="Cari oleh-oleh, pantai tersembunyi, resep makanan..." class="flex-1 text-base font-semibold py-3.5 px-1 border-0 focus:ring-0 placeholder:text-ink-400 bg-transparent" autocomplete="off">
                    <button type="submit" class="btn-primary">
                        Mulai Jelajah
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2.6" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
                    </button>
                </div>
            </form>

            <div class="flex flex-wrap items-center gap-3 pt-2">
                <span class="text-xs font-bold text-ink-500 uppercase tracking-wider">Lagi viral:</span>
                @foreach(['Kerajinan Perak Yogya', 'Pantai Tersembunyi Sulawesi', 'Kopi Arabika Toraja', 'Batik Tulis Pekalongan'] as $tag)
                    <a href="{{ route('search', ['q' => $tag]) }}" class="px-3.5 py-1.5 rounded-full text-xs font-bold text-ink-700 bg-white ring-1 ring-ink-200/70 shadow-sm hover:bg-brand-50 hover:ring-brand-300 hover:text-brand-700 transition-all hover:-translate-y-0.5">
                        {{ $tag }}
                    </a>
                @endforeach
            </div>
        </div>

        {{-- BENTO GRID HERO RIGHT (benar-benar beda dari kotim grid 2x2) --}}
        <div class="lg:col-span-7 relative">
            <div class="grid grid-cols-6 grid-rows-6 gap-4 h-[560px] lg:h-[620px] relative z-10">
                {{-- BIG CARD (posisi 1) --}}
                @php
                    $heroCards = [
                        ['span' => 'col-span-4 row-span-4', 'icon' => '🏪', 'count' => $stats['umkm'], 'label' => 'UMKM Terdaftar', 'sub' => 'Dari Sabang sampai Merauke', 'color' => 'bg-gradient-to-br from-brand-500 via-violet-500 to-indigo-600', 'emoji' => '🧺'],
                        ['span' => 'col-span-2 row-span-3 mt-6', 'icon' => '🌴', 'count' => $stats['tourism'], 'label' => 'Destinasi Wisata', 'sub' => 'Alam, Budaya & Kuliner', 'color' => 'bg-gradient-to-br from-jade-500 via-emerald-500 to-teal-600', 'emoji' => '🏝️'],
                        ['span' => 'col-span-2 row-span-3 -mt-2', 'icon' => '📖', 'count' => $stats['articles'], 'label' => 'Cerita Lokal', 'sub' => 'Artikel terbit', 'color' => 'bg-gradient-to-br from-gold-400 via-gold-500 to-amber-600', 'emoji' => '📰'],
                        ['span' => 'col-span-2 row-span-2 -mt-2', 'icon' => '📍', 'count' => $stats['districts'], 'label' => 'Wilayah Tercover', 'sub' => 'Kabupaten/Kota', 'color' => 'bg-gradient-to-br from-rose-400 via-pink-500 to-rose-600', 'emoji' => '🗺️'],
                        ['span' => 'col-span-2 row-span-2 -mt-2', 'icon' => '💛', 'count' => '198+', 'label' => 'Komunitas', 'sub' => 'Aktif berbagi', 'color' => 'bg-gradient-to-br from-sky-400 via-cyan-500 to-blue-600', 'emoji' => '🤝'],
                    ];
                @endphp
                @foreach($heroCards as $card)
                    <div class="relative {{ $card['span'] }} rounded-[32px] p-6 {{ $card['color'] }} text-white shadow-nusalocal-card overflow-hidden group hover:scale-[1.02] transition-transform duration-500 cursor-pointer">
                        <div class="absolute -right-8 -top-8 w-40 h-40 rounded-full bg-white/10 backdrop-blur-xl blur-2xl animate-blob-morph"></div>
                        <div class="absolute bottom-0 right-0 w-40 h-40 translate-x-1/3 translate-y-1/3 opacity-20 text-9xl animate-float-slow pointer-events-none">
                            {{ $card['emoji'] }}
                        </div>
                        <div class="relative z-10 h-full flex flex-col justify-between">
                            <div class="flex items-start justify-between">
                                <div class="w-14 h-14 rounded-2xl bg-white/20 backdrop-blur-xl flex items-center justify-center text-3xl ring-1 ring-white/30">
                                    {{ $card['icon'] }}
                                </div>
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-white/50 group-hover:text-white group-hover:translate-x-1 transition" fill="none" viewBox="0 0 24 24" stroke-width="2.4" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M17.25 8.25L21 12m0 0l-3.75 3.75M21 12H3"/></svg>
                            </div>
                            <div>
                                <div class="text-5xl lg:text-6xl font-black tracking-tight font-serif-display leading-none mb-2">
                                    {{ format_number_id($card['count']) }}
                                </div>
                                <div class="font-extrabold text-xl leading-tight">{{ $card['label'] }}</div>
                                <div class="text-sm text-white/80 mt-1 font-medium">{{ $card['sub'] }}</div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="absolute -top-8 -left-8 w-52 h-52 rounded-full bg-brand-300/30 blur-3xl"></div>
            <div class="absolute -bottom-8 -right-8 w-56 h-56 rounded-full bg-gold-300/40 blur-3xl"></div>
        </div>
    </div>
</div>

{{-- === KATEGORI EXPLORER BENTO === --}}
<section class="section-padding">
    <div class="container">
        <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-6 mb-12">
            <div class="max-w-2xl">
                <div class="eyebrow mb-4">✨ Jelajah Berdasarkan Kategori</div>
                <h2 class="font-serif-display font-black text-3xl sm:text-4xl lg:text-5xl text-ink-900 leading-tight mb-3">
                    Pilih <span class="gradient-text">Petualangan</span> Kamu Hari Ini
                </h2>
                <p class="text-ink-600 text-lg font-medium">Dari kerajinan tangan tradisional sampai pantai yang belum tersentuh wisata massal.</p>
            </div>
            <div class="flex flex-wrap gap-3">
                <a href="{{ route('umkm.index') }}" class="btn-secondary">Semua UMKM →</a>
                <a href="{{ route('tourism.index') }}" class="btn-gold">Semua Wisata →</a>
            </div>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-4 mb-5">
            @foreach($umkmCategories as $cat)
                <a href="{{ route('umkm.index', ['kategori' => $cat->slug]) }}" class="group card-hover p-6 text-center min-h-[160px] flex flex-col items-center justify-center">
                    <div class="w-16 h-16 rounded-2xl bg-nusalocal-gradient flex items-center justify-center text-3xl shadow-nusalocal-card transition group-hover:scale-110 group-hover:-rotate-6">
                        {{ $cat->icon }}
                    </div>
                    <div class="mt-4 font-black text-ink-900 text-sm lg:text-base leading-tight">{{ $cat->name }}</div>
                    @if(isset($cat->umkm_count))
                        <div class="text-[11px] lg:text-xs font-bold text-ink-500 mt-1.5 badge-ink">{{ format_number_id($cat->umkm_count) }} UMKM</div>
                    @endif
                </a>
            @endforeach
        </div>

        <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-4">
            @foreach($tourismCategories as $cat)
                <a href="{{ route('tourism.index', ['kategori' => $cat->slug]) }}" class="group card-hover p-6 text-center min-h-[160px] flex flex-col items-center justify-center"
                   style="background: linear-gradient(145deg, rgba(255,255,255,0.9), rgba(255,255,255,0.7));">
                    <div class="w-16 h-16 rounded-2xl flex items-center justify-center text-3xl transition group-hover:scale-110 group-hover:rotate-6 shadow-md"
                         style="background-color: {{ $cat->color }}30;">
                        {{ $cat->icon }}
                    </div>
                    <div class="mt-4 font-black text-ink-900 text-sm lg:text-base leading-tight">{{ $cat->name }}</div>
                    @if(isset($cat->tourism_count))
                        <div class="text-[11px] lg:text-xs font-bold text-ink-500 mt-1.5 badge-ink">{{ format_number_id($cat->tourism_count) }} Tempat</div>
                    @endif
                </a>
            @endforeach
        </div>
    </div>
</section>

{{-- === BENTO: UMKM UNGGULAN (ASYMETRIC: 5 cols bento, bukan 3 col sama rata) === --}}
<section class="section-padding relative overflow-hidden">
    <div class="absolute inset-0 pointer-events-none bg-gradient-to-br from-cream-100/80 via-transparent to-brand-50/50"></div>
    <div class="container relative">
        <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-6 mb-12">
            <div class="max-w-2xl">
                <div class="badge-brand mb-4">🏪 UMKM Unggulan Nusantara</div>
                <h2 class="font-serif-display font-black text-3xl sm:text-4xl lg:text-5xl text-ink-900 leading-tight mb-3">
                    Karya <span class="gradient-text">Tangan</span> Terbaik
                </h2>
                <p class="text-ink-600 text-lg font-medium">Produk pilihan yang sudah melewati kurasi dan verifikasi tim kami.</p>
            </div>
            <a href="{{ route('umkm.index') }}" class="btn-primary self-start sm:self-end">Lihat Semua →</a>
        </div>

        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-5 lg:gap-6">
            @forelse($featuredUmkm as $i => $item)
                <article class="card-hover group relative flex flex-col overflow-hidden @if($i === 0) lg:col-span-2 lg:row-span-2 @endif">
                    <a href="{{ route('umkm.show', $item->slug) }}" class="relative block aspect-[4/3] @if($i === 0) lg:aspect-[16/12] @endif overflow-hidden bg-gradient-to-br from-cream-100 via-gold-50 to-brand-50">
                        <div class="absolute inset-0 flex items-center justify-center text-7xl @if($i === 0) lg:text-9xl @endif opacity-30 group-hover:scale-110 transition duration-700">
                            {{ $item->category?->icon ?? '🏪' }}
                        </div>
                        <div class="absolute inset-0 bg-gradient-to-t from-ink-950/50 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition"></div>
                        <div class="absolute top-4 left-4 flex flex-wrap gap-2">
                            <span class="glass rounded-full px-3 py-1.5 text-[11px] font-black uppercase tracking-wide text-ink-900 shadow-md flex items-center gap-1.5">
                                <span class="mr-0.5">{{ $item->category?->icon }}</span>{{ $item->category?->name }}
                            </span>
                            @if($item->isVerified())
                                <span class="rounded-full px-3 py-1.5 text-[11px] font-black bg-nusalocal-gradient text-white shadow-nusalocal-card uppercase tracking-wide flex items-center gap-1">✓ Verified</span>
                            @endif
                        </div>
                        <div class="absolute top-4 right-4">
                            <span class="rounded-2xl px-3.5 py-1.5 text-xs font-black bg-gold-400 text-gold-950 shadow-nusalocal-gold flex items-center gap-1">
                                ⭐ <span class="tabular-nums">{{ $item->avg_rating }}</span>
                            </span>
                        </div>
                    </a>
                    <div class="p-5 lg:p-6 flex flex-col flex-1">
                        <h3 class="font-black text-lg lg:text-xl text-ink-900 group-hover:text-brand-700 transition leading-tight line-clamp-2">
                            <a href="{{ route('umkm.show', $item->slug) }}">{{ $item->name }}</a>
                        </h3>
                        @if($item->district)
                            <div class="flex items-center gap-1.5 mt-2.5 text-sm font-semibold text-ink-500">
                                <span>📍</span>{{ $item->district }}
                            </div>
                        @endif
                        <p class="mt-3 text-ink-600 font-medium line-clamp-2 flex-1">{{ $item->short_description ?? truncate_words($item->description, 20) }}</p>
                        <div class="mt-5 pt-5 border-t border-ink-200/60 flex items-center justify-between">
                            @if($item->price_range)
                                <div class="font-black text-brand-700">{{ $item->price_range }}</div>
                            @else
                                <div class="text-xs font-bold text-ink-500">Harga bertanya</div>
                            @endif
                            <div class="flex items-center gap-1.5 text-xs font-bold text-ink-500">
                                <span>👁️</span> <span class="tabular-nums">{{ format_number_id($item->view_count) }}</span>
                            </div>
                        </div>
                    </div>
                </article>
            @empty
                <div class="col-span-full card p-12 text-center">
                    <div class="text-6xl mb-4">🥲</div>
                    <h3 class="font-black text-xl text-ink-900">Belum ada UMKM unggulan</h3>
                    <p class="text-ink-600 mt-2">Ayo kembali lagi nanti.</p>
                </div>
            @endforelse
        </div>
    </div>
</section>

{{-- === DESTINASI WISATA BENTO FULL COVER === --}}
<section class="section-padding">
    <div class="container">
        <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-6 mb-12">
            <div class="max-w-2xl">
                <div class="badge-jade mb-4">🌴 Destinasi Tersembunyi</div>
                <h2 class="font-serif-display font-black text-3xl sm:text-4xl lg:text-5xl text-ink-900 leading-tight mb-3">
                    <span class="italic text-jade-600">Surgawi</span>, Yang Belum Banyak Yang Tahu
                </h2>
                <p class="text-ink-600 text-lg font-medium">Dari ujung barat sampai timur, alam Nusantara selalu punya cerita indah.</p>
            </div>
            <a href="{{ route('tourism.index') }}" class="btn-secondary self-start sm:self-end">Lihat Semua Wisata →</a>
        </div>

        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-5 lg:gap-6">
            @forelse($featuredTourism as $item)
                <article class="card-hover group relative overflow-hidden">
                    <a href="{{ route('tourism.show', $item->slug) }}" class="relative block aspect-[4/5] lg:aspect-[3/4] overflow-hidden bg-gradient-to-br from-brand-50 via-cream-100 to-jade-500/10">
                        <div class="absolute inset-0 flex items-center justify-center text-8xl opacity-40 group-hover:scale-125 transition duration-700">
                            {{ $item->category?->icon ?? '🏖️' }}
                        </div>
                        <div class="absolute inset-0 bg-gradient-to-t from-ink-950 via-ink-950/50 to-transparent"></div>
                        <div class="absolute top-5 left-5 flex flex-wrap gap-2">
                            <span class="rounded-full px-3 py-1.5 text-[11px] font-black uppercase tracking-wide bg-white/90 backdrop-blur-xl text-ink-900 shadow-lg ring-1 ring-white/40">
                                {{ $item->type_label }}
                            </span>
                            @if($item->ticket_price)
                                <span class="rounded-full px-3 py-1.5 text-[11px] font-black bg-gold-400 text-gold-950 shadow-nusalocal-gold uppercase tracking-wide flex items-center gap-1">
                                    🎟️ {{ $item->ticket_price }}
                                </span>
                            @endif
                        </div>
                        <div class="absolute top-5 right-5">
                            <span class="rounded-full px-3 py-1.5 text-xs font-black bg-white/20 backdrop-blur-xl text-white ring-1 ring-white/30 flex items-center gap-1 shadow-lg">
                                ⭐ {{ $item->avg_rating }}
                            </span>
                        </div>
                        <div class="absolute bottom-0 left-0 right-0 p-6 lg:p-7 text-white">
                            <div class="eyebrow !bg-white/15 !ring-white/20 !text-white mb-3">📍 {{ $item->district ?? 'Tersembunyi' }}</div>
                            <h3 class="font-black text-2xl lg:text-3xl text-white leading-[1.05] mb-2 group-hover:text-gold-300 transition font-serif-display">
                                {{ $item->name }}
                            </h3>
                            <p class="text-sm text-white/80 font-medium line-clamp-2 mb-4">
                                {{ $item->short_description ?? truncate_words($item->description, 15) }}
                            </p>
                            <div class="inline-flex items-center gap-2 text-sm font-black text-white group-hover:gap-3 transition-all">
                                Lihat lokasi
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2.6" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
                            </div>
                        </div>
                    </a>
                </article>
            @empty
                <div class="col-span-full card p-12 text-center">
                    <div class="text-6xl mb-4">🏝️</div>
                    <h3 class="font-black text-xl text-ink-900">Belum ada destinasi</h3>
                </div>
            @endforelse
        </div>
    </div>
</section>

{{-- === CERITA / ARTIKEL: BENTO 1 + 4 !== --}}
<section class="section-padding relative overflow-hidden">
    <div class="absolute inset-0 pointer-events-none bg-gradient-to-br from-gold-50/60 via-transparent to-brand-50/40"></div>
    <div class="container relative">
        <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-6 mb-12">
            <div class="max-w-2xl">
                <div class="badge-gold mb-4">📖 Cerita & Artikel</div>
                <h2 class="font-serif-display font-black text-3xl sm:text-4xl lg:text-5xl text-ink-900 leading-tight mb-3">
                    Bacaan <span class="italic text-gold-700">Menginspirasi</span> Hari Ini
                </h2>
                <p class="text-ink-600 text-lg font-medium">Kisah perjalanan, wawasan budaya, sampai tips backpacker dari tim editorial kami.</p>
            </div>
            <a href="{{ route('articles.index') }}" class="btn-gold self-start sm:self-end">Semua Cerita →</a>
        </div>

        <div class="grid lg:grid-cols-12 gap-5 lg:gap-6">
            @if($featuredArticles->isNotEmpty())
                @php($mainArticle = $featuredArticles->first())
                <article class="lg:col-span-7 card-hover group overflow-hidden lg:min-h-[480px] relative">
                    <a href="{{ route('articles.show', $mainArticle->slug) }}" class="absolute inset-0 bg-gradient-to-br from-jade-500/15 via-cream-100 to-brand-500/20">
                        <div class="absolute inset-0 flex items-center justify-center text-[14rem] opacity-20 group-hover:scale-110 transition duration-700">
                            {{ $mainArticle->category?->icon ?? '📖' }}
                        </div>
                        <div class="absolute inset-0 bg-gradient-to-t from-ink-950/85 via-ink-950/30 to-transparent"></div>
                    </a>
                    <div class="relative h-full min-h-[480px] flex flex-col p-6 lg:p-10 text-white">
                        <div class="flex items-center gap-3 flex-wrap">
                            <span class="rounded-full px-4 py-1.5 text-[11px] font-black bg-gold-400 text-gold-950 uppercase tracking-wide shadow-nusalocal-gold">⭐ Featured Story</span>
                            @if($mainArticle->category)
                                <span class="rounded-full px-4 py-1.5 text-[11px] font-black bg-white/20 backdrop-blur-xl ring-1 ring-white/30 uppercase tracking-wide">
                                    {{ $mainArticle->category->name }}
                                </span>
                            @endif
                        </div>
                        <div class="mt-auto">
                            <div class="flex items-center gap-4 text-xs font-bold text-white/75">
                                @if($mainArticle->published_at)
                                    <span>📅 {{ format_date_id($mainArticle->published_at) }}</span>
                                    <span>·</span>
                                @endif
                                <span>⏱️ {{ $mainArticle->reading_time }} menit membaca</span>
                                <span>·</span>
                                <span>👁️ {{ format_number_id($mainArticle->view_count) }}x dibaca</span>
                            </div>
                            <h3 class="mt-4 font-serif-display font-black text-3xl sm:text-4xl lg:text-5xl leading-[1.02] tracking-tight group-hover:text-gold-300 transition line-clamp-3">
                                <a href="{{ route('articles.show', $mainArticle->slug) }}">{{ $mainArticle->title }}</a>
                            </h3>
                            <p class="mt-4 text-white/80 font-medium max-w-2xl line-clamp-3">
                                {{ $mainArticle->excerpt ?? truncate_words($mainArticle->content, 30) }}
                            </p>
                            <div class="mt-6 flex items-center gap-4 flex-wrap">
                                <div class="flex items-center gap-3">
                                    <div class="w-12 h-12 rounded-2xl bg-nusalocal-gradient flex items-center justify-center text-white font-black shadow-nusalocal-card">
                                        {{ mb_substr($mainArticle->author?->name ?? 'A', 0, 1) }}
                                    </div>
                                    <div>
                                        <div class="font-black text-white">{{ $mainArticle->author?->name ?? 'Tim Editorial' }}</div>
                                        <div class="text-xs text-white/65 font-semibold">Penulis</div>
                                    </div>
                                </div>
                                <div class="ml-auto">
                                    <a href="{{ route('articles.show', $mainArticle->slug) }}" class="inline-flex items-center gap-2 px-6 py-3 rounded-2xl bg-white text-ink-900 font-black shadow-xl hover:shadow-nusalocal-lg hover:-translate-y-0.5 transition">
                                        Baca Selengkapnya →
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </article>

                <div class="lg:col-span-5 flex flex-col gap-5 lg:gap-6">
                    @foreach($featuredArticles->skip(1)->take(3) as $article)
                        <a href="{{ route('articles.show', $article->slug) }}" class="card-hover group flex gap-4 lg:gap-5 p-5">
                            <div class="relative w-28 h-28 sm:w-36 sm:h-36 flex-shrink-0 rounded-2xl bg-gradient-to-br from-brand-50 via-gold-50 to-jade-500/20 overflow-hidden ring-1 ring-ink-200/40">
                                <div class="absolute inset-0 flex items-center justify-center text-5xl opacity-50 group-hover:scale-110 transition">
                                    {{ $article->category?->icon ?? '📄' }}
                                </div>
                            </div>
                            <div class="flex-1 min-w-0 flex flex-col py-1">
                                <div class="flex items-center gap-2 flex-wrap">
                                    @if($article->category)
                                        <span class="badge-brand">{{ $article->category->name }}</span>
                                    @endif
                                    <span class="text-[11px] font-black text-ink-500">⏱ {{ $article->reading_time }}m</span>
                                </div>
                                <h4 class="mt-3 font-black text-lg text-ink-900 group-hover:text-brand-700 transition leading-[1.2] line-clamp-2">
                                    {{ $article->title }}
                                </h4>
                                <div class="mt-auto pt-3 flex items-center justify-between text-xs font-bold text-ink-500">
                                    <span>{{ format_date_id($article->published_at) }}</span>
                                    <span class="inline-flex items-center gap-1">👁️ {{ format_number_id($article->view_count) }}</span>
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>
            @endif
        </div>

        @if($recentArticles->isNotEmpty())
            <div class="mt-20 border-t border-ink-200/60 pt-12">
                <div class="flex items-center justify-between mb-8">
                    <h3 class="font-serif-display font-black text-2xl sm:text-3xl text-ink-900">
                        📚 Bacaan Terbaru Lainnya
                    </h3>
                </div>
                <div class="grid sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-5">
                    @foreach($recentArticles as $article)
                        <a href="{{ route('articles.show', $article->slug) }}" class="group space-y-3">
                            <div class="relative aspect-[4/3] rounded-[24px] bg-gradient-to-br from-cream-100 via-white to-brand-50/60 overflow-hidden ring-1 ring-ink-200/50 shadow-sm hover:shadow-nusalocal-card hover:-translate-y-1 transition">
                                <div class="absolute inset-0 flex items-center justify-center text-5xl opacity-30 group-hover:scale-110 transition duration-500">
                                    {{ $article->category?->icon ?? '📄' }}
                                </div>
                            </div>
                            <div class="flex items-center gap-2 text-[11px] font-bold text-ink-500 uppercase tracking-wider">
                                @if($article->category)
                                    <span class="text-brand-700">{{ $article->category->name }}</span>
                                    <span>·</span>
                                @endif
                                <span>{{ format_date_id($article->published_at, 'D MMM YYYY') }}</span>
                            </div>
                            <h4 class="font-black text-sm lg:text-base text-ink-900 group-hover:text-brand-700 transition leading-[1.25] line-clamp-2">
                                {{ $article->title }}
                            </h4>
                        </a>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</section>

{{-- === CTA: BENTO SPLIT (TIDAK ADA RED, FULL LAVENDER GOLD) === --}}
<section class="section-padding">
    <div class="container">
        <div class="relative rounded-[40px] p-8 sm:p-12 lg:p-16 overflow-hidden shadow-nusalocal-lg">
            <div class="absolute inset-0 bg-mesh-brand"></div>
            <div class="absolute inset-0 bg-nusalocal-gradient opacity-92"></div>
            <div class="absolute inset-0 bg-nusalocal-grain mix-blend-overlay opacity-30 pointer-events-none"></div>
            <div class="relative z-10 grid lg:grid-cols-12 gap-12 items-center text-white">
                <div class="lg:col-span-6">
                    <div class="rounded-full inline-flex items-center gap-2 px-4 py-2 bg-white/15 backdrop-blur-xl ring-1 ring-white/30 text-xs font-black uppercase tracking-widest mb-6">
                        <span>🚀</span> Ayo Mulai Petualanganmu
                    </div>
                    <h2 class="font-serif-display font-black text-4xl sm:text-5xl lg:text-6xl leading-[0.98] mb-6">
                        Jadilah Bagian dari<br>
                        <span class="italic text-gold-300">#BanggaBuatanLokal</span>
                    </h2>
                    <p class="text-lg lg:text-xl text-white/85 leading-relaxed max-w-xl font-medium mb-8">
                        Daftarkan UMKM-mu, ceritakan sejarahnya, dan biarkan seluruh Nusantara menikmati karyamu. Atau sekadar jadi pembaca setia cerita-cerita lokal inspiratif.
                    </p>
                    <div class="flex flex-wrap gap-4">
                        @auth
                            <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-2.5 px-7 py-4 rounded-[22px] bg-white text-brand-800 font-black shadow-nusalocal-gold hover:shadow-[0_30px_60px_-15px_rgba(0,0,0,0.4)] hover:-translate-y-0.5 transition-all">
                                🚀 Buka Dashboard
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2.6" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
                            </a>
                        @else
                            <a href="{{ route('register') }}" class="inline-flex items-center gap-2.5 px-7 py-4 rounded-[22px] bg-white text-brand-800 font-black shadow-nusalocal-gold hover:shadow-[0_30px_60px_-15px_rgba(0,0,0,0.4)] hover:-translate-y-0.5 transition-all">
                                🎯 Daftarkan UMKM-mu
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2.6" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
                            </a>
                        @endif
                        <a href="{{ route('umkm.index') }}" class="inline-flex items-center gap-2.5 px-7 py-4 rounded-[22px] bg-white/10 backdrop-blur-xl ring-1 ring-white/30 text-white font-black hover:bg-white/20 hover:-translate-y-0.5 transition-all">
                            🧭 Jelajahi Dulu
                        </a>
                    </div>
                </div>

                <div class="lg:col-span-6 grid grid-cols-2 gap-5">
                    @foreach([
                        ['e' => '🏪', 't' => 'Pendaftaran Gratis', 'd' => 'Ya, SELAMANYA tidak dipungut biaya', 'c' => 'from-white/15 to-white/5'],
                        ['e' => '📸', 't' => 'Upload Galeri', 'd' => 'Foto produk & video profil', 'c' => 'from-white/10 to-white/0', 'm' => 'mt-6'],
                        ['e' => '📊', 't' => 'Dashboard Analitik', 'd' => 'Pantau views & interaksi calon pembeli', 'c' => 'from-white/10 to-white/0'],
                        ['e' => '🤝', 't' => 'Networking Luas', 'd' => 'Terhubung ke 198+ komunitas', 'c' => 'from-white/15 to-white/5', 'm' => 'mt-6'],
                    ] as $f)
                        <div class="rounded-[28px] p-6 lg:p-7 bg-gradient-to-br {{ $f['c'] }} ring-1 ring-white/20 backdrop-blur-xl {{ $f['m'] ?? '' }} hover:bg-white/15 hover:-translate-y-1 transition-all">
                            <div class="w-14 h-14 rounded-2xl bg-white/20 flex items-center justify-center text-3xl ring-1 ring-white/30 mb-4">
                                {{ $f['e'] }}
                            </div>
                            <div class="font-black text-xl mb-1">{{ $f['t'] }}</div>
                            <div class="text-sm text-white/75 font-medium">{{ $f['d'] }}</div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>
