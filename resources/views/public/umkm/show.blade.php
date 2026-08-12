<x-layouts.app :seo="$seo">
    @php
        $bgColor = $umkm->category?->color ?? '#f97316';
    @endphp

    <section class="bg-gradient-to-b from-orange-50/40 to-slate-50 border-b border-slate-100">
        <div class="container py-8">
            <div class="flex items-center gap-2 text-sm text-slate-600">
                <a href="{{ route('home') }}" class="hover:text-primary-600 transition">Beranda</a>
                <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/></svg>
                <a href="{{ route('umkm.index') }}" class="hover:text-primary-600 transition">UMKM</a>
                <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/></svg>
                @if($umkm->category)
                    <a href="{{ route('umkm.index', ['kategori' => $umkm->category->slug]) }}" class="hover:text-primary-600 transition">{{ $umkm->category->name }}</a>
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/></svg>
                @endif
                <span class="font-semibold text-slate-800 line-clamp-1">{{ $umkm->name }}</span>
            </div>
        </div>
    </section>

    <section class="container py-10 lg:py-12">
        <div class="grid lg:grid-cols-[1fr_340px] gap-8 lg:gap-10">
            <div class="space-y-8">
                {{-- HEADER --}}
                <div>
                    <div class="flex flex-wrap items-center gap-2 mb-4">
                        @if($umkm->category)
                            <span class="badge shadow-sm" style="background-color: {$bgColor}20; color: {$bgColor};">
                                <span class="mr-0.5">{{ $umkm->category->icon }}</span>{{ $umkm->category->name }}
                            </span>
                        @endif
                        @if($umkm->isVerified())
                            <span class="badge bg-primary-100 text-primary-700 shadow-sm">✓ Terverifikasi</span>
                        @else
                            <span class="badge bg-amber-100 text-amber-700">Belum Terverifikasi</span>
                        @endif
                        @if($umkm->is_featured)
                            <span class="badge bg-amber-400 text-white shadow-sm">⭐ Unggulan</span>
                        @endif
                    </div>

                    <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold tracking-tight text-slate-900 leading-[1.1] text-balance">
                        {{ $umkm->name }}
                    </h1>

                    @if($umkm->owner_name)
                        <p class="mt-3 text-slate-600 text-lg">
                            Oleh <span class="font-semibold text-slate-900">{{ $umkm->owner_name }}</span>
                            @if($umkm->city) · <span>{{ $umkm->city }}</span> @endif
                        </p>
                    @endif

                    <div class="mt-5 flex flex-wrap items-center gap-x-6 gap-y-3 text-sm">
                        <div class="flex items-center gap-2">
                            <span class="text-amber-500 text-xl">⭐</span>
                            <span class="font-bold text-slate-900 text-base">{{ $umkm->avg_rating }}</span>
                            <span class="text-slate-500">({{ format_number_id($umkm->rating_count) }} ulasan)</span>
                        </div>
                        <div class="flex items-center gap-1.5 text-slate-600">
                            <span>👁️</span> {{ format_number_id($umkm->view_count) }} dilihat
                        </div>
                        @if($umkm->price_range)
                            <div class="flex items-center gap-1.5 text-slate-600">
                                <span>💰</span> <span class="font-semibold text-slate-900">{{ $umkm->price_range }}</span>
                            </div>
                        @endif
                    </div>
                </div>

                {{-- IMAGE / HERO --}}
                <div class="relative rounded-3xl overflow-hidden shadow-2xl shadow-slate-200/40 ring-1 ring-slate-100 aspect-[16/9]" style="background: linear-gradient(135deg, {$bgColor}15, transparent);">
                    <div class="absolute inset-0 flex items-center justify-center text-9xl opacity-30">
                        {{ $umkm->category?->icon ?? '🏪' }}
                    </div>
                    @if($umkm->gallery && count($umkm->gallery) > 0)
                        <div class="absolute bottom-4 right-4 flex gap-2">
                            <span class="badge bg-black/60 text-white backdrop-blur">1/{{ count($umkm->gallery) }} Foto</span>
                        </div>
                    @endif
                </div>

                {{-- QUICK ACTIONS (mobile) --}}
                <div class="flex lg:hidden flex-wrap gap-3 -mt-4">
                    @if($umkm->whatsapp_link)
                        <a href="{{ $umkm->whatsapp_link }}" target="_blank" rel="noopener" class="btn-primary flex-1">
                            💬 WhatsApp
                        </a>
                    @endif
                    @if($umkm->phone)
                        <a href="tel:{{ $umkm->phone }}" class="btn-secondary flex-1">📞 Telepon</a>
                    @endif
                    @if($umkm->map_link)
                        <a href="{{ $umkm->map_link }}" target="_blank" rel="noopener" class="btn-secondary">
                            📍 Rute
                        </a>
                    @endif
                </div>

                {{-- DESCRIPTION --}}
                <div class="card p-6 lg:p-8">
                    <h2 class="font-bold text-xl sm:text-2xl text-slate-900 mb-5 flex items-center gap-2">
                        <span class="w-1 h-7 rounded-full inline-block" style="background-color: {$bgColor};"></span>
                        Deskripsi UMKM
                    </h2>
                    <div class="prose-content">
                        {!! str($umkm->description)->markdown() !!}
                    </div>
                </div>

                {{-- GALLERY --}}
                @if($umkm->gallery && count($umkm->gallery) > 0)
                    <div class="card p-6 lg:p-8">
                        <h2 class="font-bold text-xl sm:text-2xl text-slate-900 mb-5">📸 Galeri Foto</h2>
                        <div class="grid grid-cols-2 sm:grid-cols-3 gap-4">
                            @foreach($umkm->gallery as $idx => $photo)
                                <div class="relative aspect-square rounded-2xl bg-gradient-to-br from-slate-100 to-slate-50 ring-1 ring-slate-100 overflow-hidden">
                                    <div class="absolute inset-0 flex items-center justify-center text-4xl opacity-40">
                                        🖼️
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                {{-- RELATED --}}
                @if($relatedUmkm->isNotEmpty())
                    <div class="pt-6">
                        <h2 class="font-bold text-2xl sm:text-3xl text-slate-900 mb-6">UMKM Serupa Lainnya</h2>
                        <div class="grid sm:grid-cols-2 xl:grid-cols-4 gap-5">
                            @foreach($relatedUmkm as $item)
                                <a href="{{ route('umkm.show', $item->slug) }}" class="card-hover group">
                                    <div class="relative aspect-[4/3] bg-gradient-to-br from-orange-50 to-amber-50 overflow-hidden">
                                        <div class="absolute inset-0 flex items-center justify-center text-5xl opacity-40 group-hover:scale-110 transition duration-500">
                                            {{ $item->category?->icon ?? '🏪' }}
                                        </div>
                                    </div>
                                    <div class="p-4">
                                        @if($item->category)
                                            <span class="badge mb-2" style="background-color: {{ $item->category->color }}20; color: {{ $item->category->color }};">
                                                {{ $item->category->name }}
                                            </span>
                                        @endif
                                        <h3 class="font-bold text-slate-900 line-clamp-2 group-hover:text-brand-700 transition">{{ $item->name }}</h3>
                                        <p class="text-xs text-slate-500 mt-2">{{ $item->district }} · ⭐ {{ $item->avg_rating }}</p>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>

            {{-- SIDEBAR --}}
            <aside class="space-y-6 h-fit lg:sticky lg:top-24">
                {{-- CONTACT CARD --}}
                <div class="card overflow-hidden">
                    <div class="p-6" style="background: linear-gradient(135deg, {$bgColor}10, white);">
                        <h3 class="font-bold text-xl text-slate-900 mb-1 flex items-center gap-2">💬 Hubungi Penjual</h3>
                        <p class="text-sm text-slate-600">Tertarik? Hubungi langsung melalui kontak di bawah.</p>
                    </div>
                    <div class="p-6 space-y-4">
                        @if($umkm->whatsapp_link)
                            <a href="{{ $umkm->whatsapp_link }}" target="_blank" rel="noopener" class="btn-primary w-full !py-3.5">
                                💬 Chat via WhatsApp
                            </a>
                        @endif
                        <div class="grid grid-cols-2 gap-3">
                            @if($umkm->phone)
                                <a href="tel:{{ $umkm->phone }}" class="btn-secondary">📞 Telepon</a>
                            @endif
                            @if($umkm->email)
                                <a href="mailto:{{ $umkm->email }}" class="btn-secondary">✉️ Email</a>
                            @endif
                        </div>

                        <div class="flex flex-wrap gap-2">
                            @if($umkm->instagram)
                                <a href="https://instagram.com/{{ str_replace('@', '', $umkm->instagram) }}" target="_blank" rel="noopener"
                                    class="flex-1 min-w-[45%] text-center px-3 py-2.5 rounded-xl text-sm font-semibold text-slate-700 ring-1 ring-slate-200 hover:ring-pink-300 hover:bg-pink-50 transition">
                                    📷 IG
                                </a>
                            @endif
                            @if($umkm->tokopedia)
                                <a href="https://tokopedia.com/{{ $umkm->tokopedia }}" target="_blank" rel="noopener"
                                    class="flex-1 min-w-[45%] text-center px-3 py-2.5 rounded-xl text-sm font-semibold text-slate-700 ring-1 ring-slate-200 hover:ring-green-300 hover:bg-green-50 transition">
                                    🛒 Tokopedia
                                </a>
                            @endif
                            @if($umkm->shopee)
                                <a href="https://shopee.co.id/{{ $umkm->shopee }}" target="_blank" rel="noopener"
                                    class="flex-1 min-w-[45%] text-center px-3 py-2.5 rounded-xl text-sm font-semibold text-slate-700 ring-1 ring-slate-200 hover:ring-orange-300 hover:bg-orange-50 transition">
                                    🏪 Shopee
                                </a>
                            @endif
                            @if($umkm->website)
                                <a href="{{ $umkm->website }}" target="_blank" rel="noopener"
                                    class="flex-1 min-w-[45%] text-center px-3 py-2.5 rounded-xl text-sm font-semibold text-slate-700 ring-1 ring-slate-200 hover:ring-brand-300 hover:bg-brand-50 transition">
                                    🌐 Website
                                </a>
                            @endif
                        </div>
                    </div>
                </div>

                {{-- LOCATION --}}
                <div class="card p-6">
                    <h3 class="font-bold text-lg text-slate-900 mb-4 flex items-center gap-2">📍 Lokasi</h3>
                    <p class="text-sm text-slate-700 leading-relaxed">
                        {{ $umkm->address }}
                        @if($umkm->village), {{ $umkm->village }} @endif
                        @if($umkm->district), Kec. {{ $umkm->district }} @endif
                        @if($umkm->city), {{ $umkm->city }} @endif
                    </p>
                    @if($umkm->map_link)
                        <a href="{{ $umkm->map_link }}" target="_blank" rel="noopener" class="btn-outline-primary w-full mt-4">
                            🧭 Buka di Google Maps
                        </a>
                    @endif
                </div>

                @if($umkm->verified_at || $umkm->min_order)
                    <div class="card p-6 bg-gradient-to-br from-brand-50 via-white to-cream-50">
                        <h3 class="font-bold text-lg text-slate-900 mb-4">ℹ️ Informasi</h3>
                        <ul class="space-y-3 text-sm">
                            @if($umkm->verified_at)
                                <li class="flex items-center gap-3">
                                    <span class="w-8 h-8 rounded-lg bg-primary-100 text-primary-700 flex items-center justify-center">✓</span>
                                    <div>
                                        <div class="font-semibold text-slate-900">Terverifikasi</div>
                                        <div class="text-xs text-slate-500">Sejak {{ format_date_id($umkm->verified_at, 'D MMM YYYY') }}</div>
                                    </div>
                                </li>
                            @endif
                            @if($umkm->min_order)
                                <li class="flex items-center gap-3">
                                    <span class="w-8 h-8 rounded-lg bg-amber-100 text-amber-700 flex items-center justify-center">📦</span>
                                    <div>
                                        <div class="font-semibold text-slate-900">Min. Pemesanan</div>
                                        <div class="text-xs text-slate-500">{{ format_number_id($umkm->min_order) }} pcs/item</div>
                                    </div>
                                </li>
                            @endif
                        </ul>
                    </div>
                @endif
            </aside>
        </div>
    </section>
</x-layouts.app>
