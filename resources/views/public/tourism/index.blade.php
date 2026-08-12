<x-layouts.app :seo="$seo">
    <section class="bg-gradient-to-b from-sky-50/40 to-slate-50 border-b border-sky-100">
        <div class="container py-10 lg:py-14">
            <div class="flex items-center gap-2 text-sm text-slate-600 mb-4">
                <a href="{{ route('home') }}" class="hover:text-primary-600 transition">Beranda</a>
                <span>/</span>
                <span class="font-semibold text-slate-800">Destinasi Pariwisata</span>
            </div>
            <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4">
                <div>
                    <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold tracking-tight">✈️ Destinasi Wisata Tersembunyi Nusantara</h1>
                    <p class="mt-3 text-slate-600 max-w-2xl">
                        {{ format_number_id($tourism->total()) }} destinasi wisata alam, budaya, kuliner, dan sejarah terbaik dari seluruh penjuru Nusantara.
                    </p>
                </div>
            </div>

            @php($hasFilter = request('jenis') || request('kategori') || request('q'))
            <div class="mt-8 flex flex-wrap items-center gap-2">
                <a href="{{ route('tourism.index', request()->except('jenis')) }}" class="text-sm px-4 py-2 rounded-xl font-semibold transition {{ !request('jenis') ? 'bg-sky-600 text-white shadow-lg shadow-sky-600/30' : 'bg-white text-slate-700 ring-1 ring-slate-200 hover:ring-sky-300 hover:text-sky-700' }}">
                    🌍 Semua Jenis
                </a>
                @foreach($typeFilters as $typeKey => $tf)
                    <a href="{{ route('tourism.index', array_merge(request()->except('jenis'), ['jenis' => $typeKey])) }}"
                        class="text-sm px-4 py-2 rounded-xl font-semibold transition {{ request('jenis') === $typeKey ? 'bg-sky-600 text-white shadow-lg shadow-sky-600/30' : 'bg-white text-slate-700 ring-1 ring-slate-200 hover:ring-sky-300 hover:text-sky-700' }}"
                    >
                        {{ $tf['icon'] }} {{ $tf['label'] }}
                    </a>
                @endforeach
            </div>

            <form action="{{ route('tourism.index') }}" method="GET" class="mt-5">
                @foreach(request()->except('q') as $k => $v)
                    <input type="hidden" name="{{ $k }}" value="{{ $v }}">
                @endforeach
                <div class="relative max-w-xl">
                    <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama tempat wisata..."
                        class="input-base pl-12 pr-4 py-3"
                    >
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 absolute left-4 top-1/2 -translate-y-1/2 text-slate-400" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z"/></svg>
                </div>
            </form>
        </div>
    </section>

    <section class="container py-10 lg:py-12">
        <div class="grid lg:grid-cols-[260px_1fr] gap-8">
            <aside class="space-y-6">
                <div class="card p-5 sticky top-24">
                    <h3 class="font-bold text-slate-900 mb-4">📂 Kategori</h3>
                    <ul class="space-y-1">
                        <li>
                            <a href="{{ route('tourism.index', request()->except('kategori')) }}"
                                class="block px-3 py-2 rounded-lg text-sm font-semibold transition {{ !request('kategori') ? 'bg-sky-100 text-sky-700' : 'text-slate-600 hover:bg-slate-100' }}"
                            >
                                Semua Kategori
                            </a>
                        </li>
                        @foreach($categories as $cat)
                            <li>
                                <a href="{{ route('tourism.index', array_merge(request()->except('kategori'), ['kategori' => $cat->slug])) }}"
                                    class="flex items-center justify-between px-3 py-2 rounded-lg text-sm font-semibold transition {{ request('kategori') === $cat->slug ? 'text-white' : 'text-slate-600 hover:bg-slate-100' }}"
                                    style="{{ request('kategori') === $cat->slug ? "background-color: {$cat->color};" : '' }}"
                                >
                                    <span class="flex items-center gap-2"><span>{{ $cat->icon }}</span>{{ $cat->name }}</span>
                                    <span class="text-xs px-1.5 py-0.5 rounded-full {{ request('kategori') === $cat->slug ? 'bg-white/20 text-white' : 'bg-slate-100 text-slate-500' }}">
                                        {{ $cat->tourism_count ?? 0 }}
                                    </span>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </aside>

            <div>
                <div class="flex items-center justify-between mb-6 text-sm">
                    <div class="text-slate-600">
                        Menampilkan <span class="font-bold text-slate-900">{{ format_number_id($tourism->firstItem() ?? 0) }}</span>
                        - <span class="font-bold text-slate-900">{{ format_number_id($tourism->lastItem() ?? 0) }}</span>
                        dari <span class="font-bold text-slate-900">{{ format_number_id($tourism->total()) }}</span> destinasi
                    </div>
                </div>

                <div class="grid sm:grid-cols-2 xl:grid-cols-3 gap-5">
                    @forelse($tourism as $item)
                        <article class="card-hover group relative overflow-hidden">
                            <a href="{{ route('tourism.show', $item->slug) }}" class="relative block aspect-[4/3] bg-gradient-to-br from-sky-100 via-blue-50 to-indigo-100 overflow-hidden">
                                <div class="absolute inset-0 flex items-center justify-center text-7xl opacity-40 group-hover:scale-125 transition duration-500">
                                    {{ $item->category?->icon ?? '🏖️' }}
                                </div>
                                <div class="absolute inset-0 bg-gradient-to-t from-slate-900/85 via-slate-900/20 to-transparent"></div>
                                <div class="absolute top-3 left-3 flex gap-2 flex-wrap">
                                    <span class="badge {{ $item->type_badge_color }} shadow-sm backdrop-blur-sm">
                                        {{ $item->type_label }}
                                    </span>
                                </div>
                                <div class="absolute top-3 right-3">
                                    <span class="badge bg-white/95 text-slate-800 shadow-sm backdrop-blur-sm">⭐ {{ $item->avg_rating }}</span>
                                </div>
                                <div class="absolute bottom-0 left-0 right-0 p-5 text-white">
                                    <h3 class="font-bold text-xl leading-tight line-clamp-2 group-hover:text-primary-300 transition">
                                        {{ $item->name }}
                                    </h3>
                                    <div class="mt-2 flex flex-wrap items-center gap-x-3 gap-y-1 text-sm text-slate-200">
                                        @if($item->district)
                                            <span class="flex items-center gap-1"><span>📍</span>{{ $item->district }}</span>
                                        @endif
                                        @if($item->ticket_price)
                                            <span class="flex items-center gap-1"><span>🎟️</span>{{ $item->ticket_price }}</span>
                                        @endif
                                    </div>
                                </div>
                            </a>
                        </article>
                    @empty
                        <div class="col-span-full card p-16 text-center">
                            <div class="text-7xl mb-5">🏝️</div>
                            <h3 class="font-bold text-2xl text-slate-900">Tidak ada destinasi</h3>
                            <p class="text-slate-600 mt-3">Coba ganti filter lainnya.</p>
                            <a href="{{ route('tourism.index') }}" class="btn-primary mt-6">Reset</a>
                        </div>
                    @endforelse
                </div>

                @if($tourism->hasPages())
                    <div class="mt-12">
                        {{ $tourism->onEachSide(1)->links() }}
                    </div>
                @endif
            </div>
        </div>
    </section>
</x-layouts.app>
