<x-layouts.app :seo="$seo">
    <article>
        @php($color = $article->category?->color ?? '#059669')
        <section class="bg-gradient-to-b from-emerald-50/40 to-slate-50">
            <div class="container py-8">
                <nav class="text-sm text-slate-600 mb-6 flex items-center gap-2 flex-wrap">
                    <a href="{{ route('home') }}" class="hover:text-primary-600 transition">Beranda</a>/
                    <a href="{{ route('articles.index') }}" class="hover:text-primary-600 transition">Berita</a>/
                    @if($article->category)
                        <a href="{{ route('articles.index', ['kategori' => $article->category->slug]) }}" class="hover:text-primary-600 transition">{{ $article->category->name }}</a>/
                    @endif
                    <span class="font-semibold text-slate-800 line-clamp-1">{{ $article->title }}</span>
                </nav>
            </div>
        </section>

        <section class="container">
            <div class="max-w-4xl mx-auto text-center mb-12">
                <div class="flex flex-wrap items-center justify-center gap-2 mb-5">
                    @if($article->category)
                        <span class="badge shadow-sm" style="background-color: {$color}20; color: {$color};">
                            {{ $article->category->icon }} {{ $article->category->name }}
                        </span>
                    @endif
                    @if($article->is_featured)
                        <span class="badge bg-amber-400 text-white shadow-sm">⭐ Featured</span>
                    @endif
                    <span class="badge bg-slate-100 text-slate-700">
                        🕒 {{ $article->reading_time }} menit baca
                    </span>
                </div>
                <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold tracking-tight leading-[1.1] text-balance">
                    {{ $article->title }}
                </h1>
                <div class="mt-6 flex items-center justify-center gap-4">
                    <div class="flex items-center gap-3">
                        <div class="w-11 h-11 rounded-2xl bg-gradient-to-br from-brand-500 via-violet-500 to-jade-500 flex items-center justify-center text-white font-bold">
                            {{ mb_substr($article->author?->name ?? 'A', 0, 1) }}
                        </div>
                        <div class="text-left">
                            <div class="font-semibold text-slate-900 text-sm">{{ $article->author?->name ?? 'Admin' }}</div>
                            <div class="text-xs text-slate-500">{{ format_date_id($article->published_at) }} · 👁️ {{ format_number_id($article->view_count) }}x dibaca</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="max-w-5xl mx-auto rounded-3xl overflow-hidden shadow-2xl shadow-slate-200/40 ring-1 ring-slate-100 aspect-[21/9]" style="background: linear-gradient(135deg, {$color}15, transparent);">
                <div class="absolute inset-0 flex items-center justify-center text-[10rem] opacity-25">
                    {{ $article->category?->icon ?? '📰' }}
                </div>
            </div>

            <div class="max-w-3xl mx-auto mt-12 grid lg:grid-cols-[1fr_260px] gap-10 lg:gap-12">
                <div class="space-y-8">
                    <div class="card p-6 lg:p-8">
                        <div class="prose-content">
                            {!! str($article->content)->markdown() !!}
                        </div>
                    </div>

                    <div class="flex items-center justify-between pt-6 border-t border-slate-100 flex-wrap gap-4">
                        <div class="flex items-center gap-2 flex-wrap">
                            <span class="text-sm font-semibold text-slate-600">Bagikan:</span>
                            <button class="w-9 h-9 rounded-xl bg-[#1877F2] text-white hover:scale-110 transition" title="Facebook">f</button>
                            <button class="w-9 h-9 rounded-xl bg-slate-900 text-white hover:scale-110 transition" title="X">𝕏</button>
                            <button class="w-9 h-9 rounded-xl bg-[#25D366] text-white hover:scale-110 transition" title="WhatsApp">💬</button>
                        </div>
                    </div>

                    @if($article->author)
                        <div class="card p-6 flex items-center gap-5 bg-gradient-to-r from-primary-50/50 to-white">
                            <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-brand-500 via-violet-500 to-jade-500 flex items-center justify-center text-white text-2xl font-bold flex-shrink-0">
                                {{ mb_substr($article->author->name, 0, 1) }}
                            </div>
                            <div class="flex-1 min-w-0">
                                <div class="text-xs font-bold uppercase tracking-wider text-primary-700">Penulis</div>
                                <div class="font-extrabold text-xl text-slate-900 mt-1">{{ $article->author->name }}</div>
                                @if($article->author->bio)
                                    <p class="text-sm text-slate-600 mt-1">{{ $article->author->bio }}</p>
                                @endif
                            </div>
                        </div>
                    @endif

                    @if($relatedArticles->isNotEmpty())
                        <div class="pt-6">
                            <h2 class="font-bold text-2xl text-slate-900 mb-6">📚 Baca Juga</h2>
                            <div class="grid sm:grid-cols-2 gap-5">
                                @foreach($relatedArticles as $related)
                                    <a href="{{ route('articles.show', $related->slug) }}" class="card-hover p-4 group">
                                        @if($related->category)
                                            <span class="badge mb-2" style="background-color: {{ $related->category->color }}20; color: {{ $related->category->color }};">
                                                {{ $related->category->name }}
                                            </span>
                                        @endif
                                        <h3 class="font-bold text-slate-900 line-clamp-3 group-hover:text-brand-700 transition">{{ $related->title }}</h3>
                                        <p class="mt-3 text-xs text-slate-500">{{ format_date_id($related->published_at, 'D MMM YY') }} · {{ $related->reading_time }}m · 👁️ {{ format_number_id($related->view_count) }}</p>
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>

                <aside class="space-y-6 h-fit lg:sticky lg:top-24">
                    <div class="card p-6">
                        <h3 class="font-bold text-lg text-slate-900 mb-5">🔥 Terpopuler</h3>
                        <div class="space-y-4">
                            @foreach($popularPosts as $post)
                                <a href="{{ route('articles.show', $post->slug) }}" class="flex gap-3 group">
                                    <div class="w-14 h-14 flex-shrink-0 rounded-lg bg-gradient-to-br from-emerald-50 to-teal-50 ring-1 ring-slate-100 flex items-center justify-center text-xl opacity-60">📄</div>
                                    <div class="flex-1 min-w-0">
                                        <h4 class="font-bold text-xs sm:text-sm text-slate-900 group-hover:text-brand-700 transition line-clamp-3 leading-snug">{{ $post->title }}</h4>
                                        <p class="mt-1 text-[11px] text-slate-500">👁️ {{ format_number_id($post->view_count) }}</p>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    </div>
                </aside>
            </div>
        </section>
    </article>
</x-layouts.app>
