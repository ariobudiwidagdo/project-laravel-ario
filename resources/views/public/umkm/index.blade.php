<x-layouts.app :seo="$seo">
    <section class="bg-gradient-to-b from-orange-50/50 to-slate-50 border-b border-orange-100">
        <div class="container py-10 lg:py-14">
            <div class="flex items-center gap-2 text-sm text-slate-600 mb-4">
                <a href="{{ route('home') }}" class="hover:text-brand-700 transition">Beranda</a>
                <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/></svg>
                <span class="font-semibold text-slate-800">Direktori UMKM</span>
                @if($selectedCategory)
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/></svg>
                    <span class="font-semibold text-primary-700">{{ $selectedCategory->icon }} {{ $selectedCategory->name }}</span>
                @endif
            </div>
            <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4">
                <div>
                    <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold tracking-tight">
                        @if($selectedCategory)
                            <span style="color: {{ $selectedCategory->color }};">{{ $selectedCategory->icon }}</span> UMKM {{ $selectedCategory->name }}
                        @else
                            🏪 UMKM Unggulan Nusantara
                        @endif
                    </h1>
                    <p class="mt-3 text-slate-600 max-w-2xl">
                        Jelajahi {{ format_number_id($umkm->total()) }} Usaha Mikro, Kecil, dan Menengah unggulan dari seluruh penjuru Nusantara.
                    </p>
                </div>
                <form action="{{ route('umkm.index') }}" method="GET" class="w-full sm:w-auto sm:min-w-[300px]">
                    <div class="relative">
                        <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama UMKM..."
                            class="input-base pl-12 pr-4 py-3 bg-white"
                        >
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 absolute left-4 top-1/2 -translate-y-1/2 text-slate-400" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z"/></svg>
                    </div>
                </form>
            </div>
        </div>
    </section>

    <section class="container py-10 lg:py-12">
        <div class="grid lg:grid-cols-[260px_1fr] gap-8">
            <aside class="space-y-6">
                <div class="card p-5 sticky top-24">
                    <h3 class="font-bold text-slate-900 mb-4 flex items-center gap-2">
                        📂 Kategori
                    </h3>
                    <ul class="space-y-1">
                        <li>
                            <a href="{{ route('umkm.index', request()->except('kategori')) }}"
                                class="block px-3 py-2 rounded-lg text-sm font-semibold transition {{ !request('kategori') ? 'bg-primary-100 text-primary-700' : 'text-slate-600 hover:bg-slate-100' }}"
                            >
                                Semua Kategori
                            </a>
                        </li>
                        @foreach($categories as $cat)
                            <li>
                                <a href="{{ route('umkm.index', array_merge(request()->except('kategori'), ['kategori' => $cat->slug])) }}"
                                    class="flex items-center justify-between px-3 py-2 rounded-lg text-sm font-semibold transition {{ request('kategori') === $cat->slug ? 'text-white' : 'text-slate-600 hover:bg-slate-100' }}"
                                    style="{{ request('kategori') === $cat->slug ? "background-color: {$cat->color};" : '' }}"
                                >
                                    <span class="flex items-center gap-2">
                                        <span>{{ $cat->icon }}</span>{{ $cat->name }}
                                    </span>
                                    <span class="text-xs px-1.5 py-0.5 rounded-full {{ request('kategori') === $cat->slug ? 'bg-white/20 text-white' : 'bg-slate-100 text-slate-500' }}">
                                        {{ $cat->umkm_count ?? 0 }}
                                    </span>
                                </a>
                            </li>
                        @endforeach
                    </ul>

                    @if($districts->isNotEmpty())
                        <div class="my-5 border-t border-slate-100"></div>
                        <h3 class="font-bold text-slate-900 mb-4 flex items-center gap-2">
                            📍 Kecamatan
                        </h3>
                        <div class="flex flex-wrap gap-1.5">
                            @foreach($districts as $district)
                                <a href="{{ request('kecamatan') === $district
                                        ? route('umkm.index', request()->except('kecamatan'))
                                        : route('umkm.index', array_merge(request()->except('kecamatan'), ['kecamatan' => $district])) }}"
                                    class="text-xs font-semibold px-3 py-1.5 rounded-lg transition {{ request('kecamatan') === $district
                                        ? 'bg-nusalocal-gradient text-white'
                                        : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}"
                                >
                                    {{ $district }}
                                </a>
                            @endforeach
                        </div>
                    @endif

                    <div class="my-5 border-t border-slate-100"></div>
                    <h3 class="font-bold text-slate-900 mb-4 flex items-center gap-2">
                        ↕️ Urutkan
                    </h3>
                    <div class="flex flex-col gap-2">
                        @foreach([
                            '' => 'Default',
                            'terbaru' => 'Terbaru',
                            'terpopuler' => 'Terpopuler',
                            'tertinggi' => 'Rating Tertinggi',
                        ] as $val => $label)
                            <a href="{{ route('umkm.index', array_merge(request()->except('urut'), $val ? ['urut' => $val] : [])) }}"
                                class="text-sm px-3 py-2 rounded-lg font-medium transition {{ request('urut') === $val
                                    ? 'bg-brand-50 text-brand-700 ring-1 ring-brand-200'
                                    : 'text-slate-600 hover:bg-slate-50' }}"
                            >
                                {{ $label }}
                            </a>
                        @endforeach
                    </div>
                </div>
            </aside>

            <div>
                <div class="flex items-center justify-between mb-6 text-sm">
                    <div class="text-slate-600">
                        Menampilkan <span class="font-bold text-slate-900">{{ format_number_id($umkm->firstItem() ?? 0) }}</span>
                        - <span class="font-bold text-slate-900">{{ format_number_id($umkm->lastItem() ?? 0) }}</span>
                        dari <span class="font-bold text-slate-900">{{ format_number_id($umkm->total()) }}</span> hasil
                    </div>
                </div>

                <div class="grid sm:grid-cols-2 xl:grid-cols-3 gap-5">
                    @forelse($umkm as $item)
                        <article class="card-hover group flex flex-col">
                            <a href="{{ route('umkm.show', $item->slug) }}" class="relative block aspect-[4/3] bg-gradient-to-br from-orange-50 via-amber-50 to-yellow-50 overflow-hidden">
                                <div class="absolute inset-0 flex items-center justify-center text-6xl opacity-40 group-hover:scale-110 transition duration-500">
                                    {{ $item->category?->icon ?? '🏪' }}
                                </div>
                                <div class="absolute top-3 left-3 flex gap-2 flex-wrap">
                                    @if($item->category)
                                        <span class="badge shadow-sm" style="background-color: {{ $item->category->color }}20; color: {{ $item->category->color }};">
                                            <span class="mr-0.5">{{ $item->category->icon }}</span>{{ $item->category->name }}
                                        </span>
                                    @endif
                                    @if($item->isVerified())
                                        <span class="badge bg-primary-100 text-primary-700">✓</span>
                                    @endif
                                </div>
                                <div class="absolute top-3 right-3">
                                    <span class="badge bg-white/95 backdrop-blur-sm text-amber-700 shadow-sm">⭐ {{ $item->avg_rating }}</span>
                                </div>
                            </a>
                            <div class="p-5 flex flex-col flex-1">
                                <h3 class="font-bold text-lg text-slate-900 line-clamp-2 group-hover:text-brand-700 transition">
                                    <a href="{{ route('umkm.show', $item->slug) }}">{{ $item->name }}</a>
                                </h3>
                                @if($item->district || $item->owner_name)
                                    <div class="mt-2 flex flex-wrap items-center gap-x-3 gap-y-1 text-sm text-slate-600">
                                        @if($item->district)
                                            <span class="flex items-center gap-1"><span>📍</span>{{ $item->district }}</span>
                                        @endif
                                        @if($item->owner_name)
                                            <span class="flex items-center gap-1"><span>👤</span>{{ $item->owner_name }}</span>
                                        @endif
                                    </div>
                                @endif
                                <p class="mt-3 text-sm text-slate-600 line-clamp-2 flex-1">
                                    {{ $item->short_description ?? truncate_words($item->description, 18) }}
                                </p>
                                <div class="mt-4 pt-4 border-t border-slate-100 flex items-center justify-between">
                                    <span class="text-sm font-bold text-primary-700">
                                        {{ $item->price_range ?? 'Harga variatif' }}
                                    </span>
                                    <span class="text-xs text-slate-500">👁️ {{ format_number_id($item->view_count) }}</span>
                                </div>
                            </div>
                        </article>
                    @empty
                        <div class="col-span-full card p-16 text-center">
                            <div class="text-7xl mb-5">🔍</div>
                            <h3 class="font-bold text-2xl text-slate-900">Tidak ada UMKM yang ditemukan</h3>
                            <p class="text-slate-600 mt-3">Coba ubah kata kunci atau filter pencarian Anda.</p>
                            <a href="{{ route('umkm.index') }}" class="btn-primary mt-6">
                                Reset Pencarian
                            </a>
                        </div>
                    @endforelse
                </div>

                @if($umkm->hasPages())
                    <div class="mt-12">
                        {{ $umkm->onEachSide(1)->links() }}
                    </div>
                @endif
            </div>
        </div>
    </section>
</x-layouts.app>
