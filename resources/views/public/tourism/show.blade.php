<x-layouts.app :seo="$seo">
    <section class="bg-gradient-to-b from-sky-50/40 via-slate-50 to-transparent">
        <div class="container py-8">
            <nav class="text-sm text-slate-600 mb-4 flex items-center gap-2">
                <a href="{{ route('home') }}" class="hover:text-primary-600 transition">Beranda</a>/
                <a href="{{ route('tourism.index') }}" class="hover:text-primary-600 transition">Pariwisata</a>/
                <span class="font-semibold text-slate-800 line-clamp-1">{{ $tourism->name }}</span>
            </nav>
        </div>
    </section>

    <section class="container pb-20">
        <div class="relative rounded-3xl overflow-hidden shadow-2xl shadow-slate-300/30 ring-1 ring-slate-100 aspect-[21/9] bg-gradient-to-br from-sky-200 via-blue-100 to-indigo-100">
            <div class="absolute inset-0 flex items-center justify-center text-[12rem] opacity-30">
                {{ $tourism->category?->icon ?? '🏖️' }}
            </div>
            <div class="absolute inset-0 bg-gradient-to-t from-slate-900/90 via-slate-900/30 to-transparent"></div>
            <div class="absolute bottom-0 left-0 right-0 p-8 sm:p-12 text-white">
                <div class="flex flex-wrap items-center gap-2 mb-4">
                    <span class="badge {{ $tourism->type_badge_color }} backdrop-blur-sm shadow-sm">
                        {{ $tourism->type_label }}
                    </span>
                    @if($tourism->category)
                        <span class="badge bg-white/10 backdrop-blur-sm border border-white/20 text-white">
                            {{ $tourism->category->icon }} {{ $tourism->category->name }}
                        </span>
                    @endif
                    @if($tourism->is_featured)
                        <span class="badge bg-amber-400 text-white shadow-sm">⭐ Unggulan</span>
                    @endif
                </div>
                <h1 class="text-3xl sm:text-5xl lg:text-6xl font-extrabold tracking-tight leading-tight text-balance max-w-4xl">
                    {{ $tourism->name }}
                </h1>
                <div class="mt-5 flex flex-wrap items-center gap-x-6 gap-y-3 text-sm">
                    <div class="flex items-center gap-2 text-lg">
                        <span>⭐</span>
                        <span class="font-bold text-2xl">{{ $tourism->avg_rating }}</span>
                        <span class="text-slate-300">({{ format_number_id($tourism->rating_count) }} ulasan)</span>
                    </div>
                    @if($tourism->ticket_price)
                        <div class="flex items-center gap-1.5">🎟️ <span class="font-semibold">{{ $tourism->ticket_price }}</span></div>
                    @endif
                    @if($tourism->opening_hours)
                        <div class="flex items-center gap-1.5">🕒 <span>{{ $tourism->opening_hours }}</span></div>
                    @endif
                    <div class="flex items-center gap-1.5">👁️ {{ format_number_id($tourism->view_count) }} dilihat</div>
                </div>
            </div>
        </div>

        <div class="grid lg:grid-cols-[1fr_340px] gap-8 lg:gap-10 mt-10">
            <div class="space-y-8">
                <div class="card p-6 lg:p-8">
                    <h2 class="font-bold text-2xl text-slate-900 mb-5">📖 Deskripsi</h2>
                    <div class="prose-content">
                        {!! str($tourism->description)->markdown() !!}
                    </div>
                </div>

                @if($tourism->facilities && count($tourism->facilities) > 0)
                    <div class="card p-6 lg:p-8">
                        <h2 class="font-bold text-2xl text-slate-900 mb-5">🏗️ Fasilitas Tersedia</h2>
                        <div class="flex flex-wrap gap-2">
                            @foreach($tourism->facilities as $f)
                                <span class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-sky-50 text-sky-800 text-sm font-semibold">
                                    ✓ {{ $f }}
                                </span>
                            @endforeach
                        </div>
                    </div>
                @endif

                @if($tourism->activities && count($tourism->activities) > 0)
                    <div class="card p-6 lg:p-8 bg-gradient-to-br from-amber-50 to-white">
                        <h2 class="font-bold text-2xl text-slate-900 mb-5">🎯 Aktivitas yang Bisa Dilakukan</h2>
                        <div class="grid sm:grid-cols-2 gap-3">
                            @foreach($tourism->activities as $a)
                                <div class="flex items-center gap-3 p-3 rounded-xl bg-white ring-1 ring-amber-100">
                                    <span class="w-10 h-10 rounded-xl bg-amber-100 text-amber-700 flex items-center justify-center text-xl">🎯</span>
                                    <span class="font-semibold text-slate-800">{{ $a }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                @if($relatedTourism->isNotEmpty())
                    <div class="pt-6">
                        <h2 class="font-bold text-2xl sm:text-3xl text-slate-900 mb-6">✨ Destinasi Lainnya</h2>
                        <div class="grid sm:grid-cols-2 xl:grid-cols-4 gap-5">
                            @foreach($relatedTourism as $item)
                                <a href="{{ route('tourism.show', $item->slug) }}" class="card-hover group overflow-hidden">
                                    <div class="relative aspect-[4/3] bg-gradient-to-br from-sky-100 to-blue-50">
                                        <div class="absolute inset-0 flex items-center justify-center text-5xl opacity-40 group-hover:scale-110 transition duration-500">
                                            {{ $item->category?->icon ?? '🏖️' }}
                                        </div>
                                        <span class="absolute top-3 left-3 badge {{ $item->type_badge_color }} backdrop-blur-sm shadow-sm">
                                            {{ $item->type_label }}
                                        </span>
                                    </div>
                                    <div class="p-4">
                                        <h3 class="font-bold text-slate-900 line-clamp-2 group-hover:text-brand-700 transition">{{ $item->name }}</h3>
                                        <p class="text-xs text-slate-500 mt-2">⭐ {{ $item->avg_rating }} · 👁️ {{ format_number_id($item->view_count) }}</p>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>

            <aside class="space-y-6 h-fit lg:sticky lg:top-24">
                <div class="card overflow-hidden">
                    <div class="p-6 bg-gradient-to-br from-sky-50 to-white border-b border-slate-100">
                        <h3 class="font-bold text-xl text-slate-900">ℹ️ Informasi Kunjungan</h3>
                    </div>
                    <div class="p-6 space-y-5 text-sm">
                        @if($tourism->ticket_price)
                            <div>
                                <div class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Harga Tiket</div>
                                <div class="mt-1 font-bold text-xl text-slate-900">{{ $tourism->ticket_price }}</div>
                            </div>
                        @endif
                        @if($tourism->opening_hours)
                            <div>
                                <div class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Jam Buka</div>
                                <div class="mt-1 font-semibold text-slate-900">{{ $tourism->opening_hours }}</div>
                            </div>
                        @endif
                        @if($tourism->phone)
                            <div>
                                <div class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Kontak</div>
                                <a href="tel:{{ $tourism->phone }}" class="mt-1 font-semibold text-brand-700 hover:underline">{{ $tourism->phone }}</a>
                            </div>
                        @endif
                        <div>
                            <div class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Lokasi</div>
                            <p class="mt-1 text-slate-700 leading-relaxed">
                                {{ $tourism->address }}
                                @if($tourism->district), Kec. {{ $tourism->district }} @endif
                                @if($tourism->village), {{ $tourism->village }} @endif
                            </p>
                        </div>
                        @if($tourism->map_link)
                            <a href="{{ $tourism->map_link }}" target="_blank" rel="noopener" class="btn-primary w-full !py-3">🧭 Lihat Rute di Maps</a>
                        @endif
                    </div>
                </div>
            </aside>
        </div>
    </section>
</x-layouts.app>
