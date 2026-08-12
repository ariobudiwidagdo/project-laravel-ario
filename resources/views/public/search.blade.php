<x-layouts.app :seo="$seo">
    <section class="bg-gradient-to-b from-slate-100/60 to-slate-50">
        <div class="container py-10 lg:py-14">
            <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold tracking-tight">🔍 Pencarian</h1>
            <form action="{{ route('search') }}" method="GET" class="mt-6 max-w-3xl">
                <div class="card p-2 flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 ml-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z"/></svg>
                    <input type="text" name="q" value="{{ $query }}" placeholder="Cari apa saja..." autofocus
                        class="flex-1 py-3 px-2 border-0 focus:ring-0 text-base"
                    >
                    @if($type !== 'semua')<input type="hidden" name="tipe" value="{{ $type }}">@endif
                    <button type="submit" class="btn-primary">Cari</button>
                </div>
                <div class="mt-4 flex flex-wrap items-center gap-2">
                    <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Filter:</span>
                    @foreach(['semua' => '🌍 Semua', 'umkm' => '🏪 UMKM', 'pariwisata' => '✈️ Wisata', 'berita' => '📰 Berita'] as $key => $label)
                        <a href="{{ route('search', ['q' => $query, 'tipe' => $key]) }}"
                            class="text-xs px-3 py-1.5 rounded-xl font-semibold transition {{ $type === $key ? 'bg-nusalocal-gradient text-white shadow-sm' : 'bg-white text-slate-700 ring-1 ring-slate-200 hover:ring-primary-300' }}"
                        >{{ $label }}
                            @if($counts[$key] > 0 || $query)
                                <span class="ml-1 {{ $type === $key ? 'text-white/80' : 'text-slate-400' }}">({{ $counts[$key] }})</span>
                            @endif
                        </a>
                    @endforeach
                </div>
            </form>
        </div>
    </section>

    <section class="container py-10 lg:py-12">
        @if($query)
            <div class="mb-6 text-slate-600">
                Hasil pencarian untuk "<strong class="text-slate-900">{{ $query }}</strong>:
                <strong class="text-primary-700">{{ format_number_id($counts['semua']) }}</strong> ditemukan
            </div>
        @endif

        @if($results->isEmpty())
            <div class="card p-16 text-center">
            <div class="text-7xl mb-5">🔎</div>
            <h2 class="font-bold text-2xl text-slate-900">
                @if($query) Tidak ada hasil yang cocok @else Mulai pencarian Anda @endif
            </h2>
            <p class="text-slate-600 mt-3 max-w-xl mx-auto">
                @if($query) Coba gunakan kata kunci yang berbeda atau hapus filter yang diterapkan. @else Cari UMKM, pariwisata, atau berita di atas. @endif
            </p>
            @if($query)
                <a href="{{ route('search') }}" class="btn-primary mt-6">Reset Pencarian</a>
            @endif
        </div>
        @else
            <div class="grid sm:grid-cols-2 xl:grid-cols-3 gap-5">
                @foreach($results as $r)
                    <a href="{{ $r->url }}" class="card-hover group flex flex-col">
                        <div class="relative aspect-[16/10] bg-gradient-to-br {{ $r->type === 'umkm' ? 'from-orange-50 to-amber-50' : ($r->type === 'pariwisata' ? 'from-sky-50 to-blue-50' : 'from-emerald-50 to-teal-50') }}">
                            <div class="absolute inset-0 flex items-center justify-center text-6xl opacity-40 group-hover:scale-110 transition">{{ $r->category?->icon ?? '📄' }}</div>
                            <div class="absolute top-3 left-3">
                                <span class="badge backdrop-blur-sm shadow-sm {{ $r->type === 'umkm' ? 'bg-gold-100 text-gold-700' : ($r->type === 'pariwisata' ? 'bg-sky-100 text-sky-700' : 'bg-emerald-100 text-emerald-700') }}">
                                    {{ $r->type === 'umkm' ? '🏪 UMKM' : ($r->type === 'pariwisata' ? '✈️ Wisata' : '📰 Berita' }}
                                </span>
                            </div>
                        </div>
                        <div class="p-5 flex-1 flex flex-col">
                            @if($r->category)
                                <span class="badge mb-3 self-start" style="background-color: {{ $r->category->color }}20; color: {{ $r->category->color }};">
                                    {{ $r->category->icon }} {{ $r->category->name }}
                                </span>
                            @endif
                            <h3 class="font-bold text-lg text-slate-900 line-clamp-2 group-hover:text-brand-700 transition">{{ $r->title }}</h3>
                            <p class="mt-3 text-sm text-slate-600 line-clamp-3 flex-1">{{ $r->description }}</p>
                            <div class="mt-4 pt-4 border-t border-slate-100 flex items-center justify-between text-xs text-slate-500">
                                <span>{{ $r->meta }}</span>
                                @if(isset($r->rating) && $r->rating > 0)
                                    <span>⭐ {{ $r->rating }}</span>
                                @elseif(isset($r->view_count))
                                    <span>👁️ {{ format_number_id($r->view_count) }}</span>
                                @endif
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>

            @if($results->hasPages())
                <div class="mt-12">
                    {{ $results->onEachSide(1)->links() }}
                </div>
            @endif
        @endif
    </section>
</x-layouts.app>
