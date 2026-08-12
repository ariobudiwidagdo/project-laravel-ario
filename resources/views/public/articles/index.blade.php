<x-layouts.app :seo="$seo">
    <section class="bg-gradient-to-b from-emerald-50/40 to-slate-50 border-b border-emerald-100">
        <div class="container py-10 lg:py-14">
            <div class="flex items-center gap-2 text-sm text-slate-600 mb-4">
                <a href="{{ route('home') }}" class="hover:text-primary-600 transition">Beranda</a>/
                <span class="font-semibold text-slate-800">Berita & Artikel</span>
            </div>
            <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold tracking-tight">📰 Cerita & Artikel Lokal Nusantara</h1>
            <p class="mt-3 text-slate-600 max-w-2xl">Informasi, berita, dan artikel terbaru seputar pembangunan, UMKM, pariwisata, dan budaya Kabupaten Kutai Timur.</p>
        </div>
    </section>

    <section class="container py-10 lg:py-12">
        <div class="grid lg:grid-cols-[1fr_320px] gap-8 lg:gap-10">
            <div class="space-y-5">
                <form action="{{ route('articles.index') }}" method="GET" class="card p-3 flex items-center gap-2">
                    <div class="flex items-center gap-2 px-4 text-slate-400">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z"/></svg>
                    </div>
                    @foreach(request()->except('q') as $k => $v)
                        <input type="hidden" name="{{ $k }}" value="{{ $v }}">
                    @endforeach
                    <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari berita atau artikel..."
                        class="flex-1 py-2.5 px-2 border-0 focus:ring-0 text-base"
                    >
                    <button type="submit" class="btn-primary">Cari</button>
                </form>

                @if($articles->isEmpty())
                    <div class="card p-16 text-center">
                        <div class="text-7xl mb-5">📭</div>
                        <h3 class="font-bold text-2xl text-slate-900">Belum ada artikel</h3>
                        <p class="text-slate-600 mt-3">Kembali lagi nanti untuk update terbaru.</p>
                    </div>
                @else
                    @foreach($articles as $article)
                        <article class="card-hover group p-4 sm:p-5 flex flex-col sm:flex-row gap-5">
                            <a href="{{ route('articles.show', $article->slug) }}" class="relative block sm:w-72 sm:flex-shrink-0 aspect-[16/10] sm:aspect-auto sm:h-48 rounded-2xl bg-gradient-to-br from-emerald-100 via-teal-50 to-cyan-50 overflow-hidden">
                                <div class="absolute inset-0 flex items-center justify-center text-6xl opacity-40 group-hover:scale-110 transition duration-500">
                                    {{ $article->category?->icon ?? '📰' }}
                                </div>
                                @if($article->is_featured)
                                    <span class="absolute top-3 left-3 badge bg-amber-400 text-white shadow-sm">⭐ Featured</span>
                                @endif
                            </a>
                            <div class="flex-1 min-w-0 flex flex-col">
                                <div class="flex flex-wrap items-center gap-2 mb-3">
                                    @if($article->category)
                                        <a href="{{ route('articles.index', ['kategori' => $article->category->slug]) }}"
                                            class="badge shadow-sm hover:opacity-80 transition"
                                            style="background-color: {{ $article->category->color }}20; color: {{ $article->category->color }};"
                                        >
                                            {{ $article->category->icon }} {{ $article->category->name }}
                                        </a>
                                    @endif
                                    <span class="text-xs text-slate-500 flex items-center gap-1">
                                        🕒 {{ $article->reading_time }} menit · {{ format_date_id($article->published_at, 'D MMMM YYYY') }}
                                    </span>
                                </div>
                                <h2 class="font-bold text-xl sm:text-2xl text-slate-900 leading-tight group-hover:text-primary-700 transition line-clamp-2">
                                    <a href="{{ route('articles.show', $article->slug) }}">{{ $article->title }}</a>
                                </h2>
                                <p class="mt-3 text-slate-600 text-sm sm:text-base line-clamp-3 flex-1">
                                    {{ $article->excerpt ?? truncate_words($article->content, 28) }}
                                </p>
                                <div class="mt-4 flex items-center justify-between pt-3 border-t border-slate-100">
                                    <div class="flex items-center gap-3">
                                        <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-brand-500 via-violet-500 to-jade-500 flex items-center justify-center text-white text-sm font-bold">
                                            {{ mb_substr($article->author?->name ?? 'A', 0, 1) }}
                                        </div>
                                        <div>
                                            <div class="text-sm font-semibold text-slate-900">{{ $article->author?->name ?? 'Admin' }}</div>
                                        </div>
                                    </div>
                                    <div class="flex items-center gap-4 text-xs text-slate-500">
                                        <span class="flex items-center gap-1">👁️ {{ format_number_id($article->view_count) }}</span>
                                        <span class="flex items-center gap-1">💬 {{ format_number_id($article->comment_count) }}</span>
                                    </div>
                                </div>
                            </div>
                        </article>
                    @endforeach
                @endif

                @if($articles->hasPages())
                    <div class="pt-8">
                        {{ $articles->onEachSide(1)->links() }}
                    </div>
                @endif
            </div>

            <aside class="space-y-6 h-fit lg:sticky lg:top-24">
                <div class="card p-6">
                    <h3 class="font-bold text-lg text-slate-900 mb-5">📂 Kategori</h3>
                    <ul class="space-y-1">
                        <li>
                            <a href="{{ route('articles.index', request()->except('kategori')) }}"
                                class="block px-3 py-2 rounded-lg text-sm font-semibold transition {{ !request('kategori') ? 'bg-emerald-100 text-emerald-700' : 'text-slate-600 hover:bg-slate-100' }}"
                            >Semua Kategori</a>
                        </li>
                        @foreach($categories as $cat)
                            <li>
                                <a href="{{ route('articles.index', array_merge(request()->except('kategori'), ['kategori' => $cat->slug])) }}"
                                    class="flex items-center justify-between px-3 py-2 rounded-lg text-sm font-semibold transition"
                                >
                                    <span class="flex items-center gap-2"><span>{{ $cat->icon }}</span>{{ $cat->name }}</span>
                                    <span class="text-xs px-1.5 py-0.5 rounded-full bg-slate-100 text-slate-500">
                                        {{ $cat->articles_count ?? 0 }}
                                    </span>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <div class="card p-6">
                    <h3 class="font-bold text-lg text-slate-900 mb-5">🔥 Terpopuler</h3>
                    <div class="space-y-4">
                        @foreach($popularPosts as $post)
                            <a href="{{ route('articles.show', $post->slug) }}" class="flex gap-3 group">
                                <div class="relative w-20 h-20 flex-shrink-0 rounded-xl bg-gradient-to-br from-emerald-50 to-teal-50 overflow-hidden ring-1 ring-slate-100">
                                    <div class="absolute inset-0 flex items-center justify-center text-2xl opacity-50">📄</div>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <h4 class="font-bold text-sm text-slate-900 group-hover:text-primary-700 transition line-clamp-3 leading-snug">
                                        {{ $post->title }}
                                    </h4>
                                    <div class="mt-2 flex items-center gap-2 text-xs text-slate-500">
                                        <span>{{ format_date_id($post->published_at, 'D MMM YY') }}</span>
                                        <span>·</span>
                                        <span>👁️ {{ format_number_id($post->view_count) }}</span>
                                    </div>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>

                @if($tags->isNotEmpty())
                    <div class="card p-6">
                        <h3 class="font-bold text-lg text-slate-900 mb-5">🏷️ Tag Populer</h3>
                        <div class="flex flex-wrap gap-2">
                            @foreach($tags as $tag)
                                <span class="text-xs font-semibold px-3 py-1.5 rounded-lg bg-slate-100 text-slate-700 hover:bg-primary-100 hover:text-primary-700 cursor-pointer transition">
                                    #{{ $tag->name }}
                                </span>
                            @endforeach
                        </div>
                    </div>
                @endif
            </aside>
        </div>
    </section>
</x-layouts.app>
