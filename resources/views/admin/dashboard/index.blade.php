<x-app-layout>
    <x-slot name="header">
        <h2 class="text-2xl font-extrabold text-ink-900 tracking-tight flex items-center gap-3">
            <span class="w-10 h-10 rounded-xl bg-brand-50 text-brand-700 flex items-center justify-center text-xl">⚙️</span>
            Dashboard Admin
        </h2>
    </x-slot>

    <div class="container py-10">
        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-10">
            @foreach($stats as $stat)
                <a href="{{ $stat['route'] }}" class="card hover:shadow-xl hover:-translate-y-1 transition group p-5 relative overflow-hidden">
                    <div class="absolute -right-6 -top-6 w-24 h-24 rounded-full bg-gradient-to-br {{ $stat['color'] }} opacity-10 group-hover:opacity-20 transition"></div>
                    <div class="relative">
                        <div class="w-12 h-12 rounded-2xl bg-gradient-to-br {{ $stat['color'] }} flex items-center justify-center text-white text-2xl shadow-lg mb-4">
                            {{ $stat['icon'] }}
                        </div>
                        <div class="text-xs font-bold uppercase tracking-wider text-slate-500">{{ $stat['label'] }}</div>
                        <div class="mt-2 flex items-baseline gap-3">
                            <div class="text-3xl font-extrabold text-ink-900">{{ format_number_id($stat['value']) }}</div>
                            <div class="text-xs font-bold text-brand-600">Aktif {{ format_number_id($stat['active']) }}</div>
                        </div>
                    </div>
                </a>
            @endforeach
        </div>

        <div class="grid xl:grid-cols-3 gap-6">
            <div class="xl:col-span-2 space-y-6">
                <div class="card p-6">
                    <div class="flex items-center justify-between mb-5">
                        <h3 class="font-bold text-xl text-ink-900">🏪 UMKM Terpopuler</h3>
                        <a href="{{ route('admin.umkm.index') }}" class="text-sm font-semibold text-brand-600 hover:text-brand-700">Lihat semua →</a>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead>
                                <tr class="text-left text-xs font-bold uppercase tracking-wider text-slate-500 border-b border-slate-100">
                                    <th class="py-3 pl-2">UMKM</th>
                                    <th class="py-3">Kategori</th>
                                    <th class="py-3">Kecamatan</th>
                                    <th class="py-3 text-right">👁️ Views</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($topUmkm as $item)
                                    <tr class="border-b border-slate-50 last:border-0 hover:bg-slate-50 transition">
                                        <td class="py-3 pl-2">
                                            <a href="{{ route('umkm.show', $item->slug) }}" class="font-semibold text-ink-900 hover:text-brand-700 flex items-center gap-2">
                                                {!! $item->isVerified() ? '<span class="text-brand-500">✓</span>' : '' !!}
                                                {{ $item->name }}
                                            </a>
                                        </td>
                                        <td class="py-3"><span class="text-xs font-semibold text-slate-700">{{ $item->category?->name }}</span></td>
                                        <td class="py-3 text-slate-600">{{ $item->district }}</td>
                                        <td class="py-3 text-right font-bold text-ink-900">{{ format_number_id($item->view_count) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="card p-6">
                    <div class="flex items-center justify-between mb-5">
                        <h3 class="font-bold text-xl text-ink-900">🆕 UMKM Terbaru</h3>
                    </div>
                    <div class="space-y-3">
                        @foreach($recentUmkm as $item)
                            <div class="flex items-center gap-4 p-3 rounded-xl hover:bg-slate-50 transition">
                                <div class="w-11 h-11 rounded-xl bg-gradient-to-br from-gold-100 to-amber-100 flex items-center justify-center text-xl flex-shrink-0">
                                    {{ $item->category?->icon ?? '🏪' }}
                                </div>
                                <div class="flex-1 min-w-0">
                                    <div class="font-semibold text-ink-900 truncate">{{ $item->name }}</div>
                                    <div class="text-xs text-slate-500 flex items-center gap-2 mt-0.5">
                                        <span>👤 {{ $item->owner?->name ?? '-' }}</span>
                                        <span>·</span>
                                        <span>{{ $item->created_at->diffForHumans() }}</span>
                                    </div>
                                </div>
                                <span class="badge {{ $item->status === 'active' ? 'bg-brand-50 text-brand-700' : ($item->status === 'draft' ? 'bg-slate-100 text-slate-700' : 'bg-red-100 text-red-700') }}">
                                    {{ ucfirst($item->status) }}
                                </span>
                                <div class="flex items-center gap-1">
                                    @if($item->status === 'draft' && auth()->user()->isAdminOrEditor())
                                        <a href="{{ route('admin.umkm.verify', $item) }}" class="w-8 h-8 rounded-lg bg-brand-50 text-brand-700 hover:bg-brand-100 flex items-center justify-center text-sm" title="Verifikasi">✓</a>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="space-y-6">
                <div class="card p-6 bg-gradient-to-br from-slate-50 to-white">
                    <h3 class="font-bold text-lg text-ink-900 mb-5">📊 Status Overview</h3>
                    <div class="space-y-5">
                        <div>
                            <div class="flex items-center justify-between mb-2 text-sm">
                                <span class="font-semibold text-slate-700">UMKM</span>
                            </div>
                            <div class="h-2.5 bg-slate-200 rounded-full overflow-hidden flex">
                                <div class="bg-brand-500" style="width: {{ $statusCounts['umkm']['active'] / max(1, array_sum($statusCounts['umkm'])) * 100 }}%" title="Active"></div>
                                <div class="bg-amber-500" style="width: {{ $statusCounts['umkm']['draft'] / max(1, array_sum($statusCounts['umkm'])) * 100 }}%" title="Draft"></div>
                            </div>
                            <div class="mt-2 flex gap-3 text-xs font-semibold">
                                <span class="flex items-center gap-1"><span class="w-2 h-2 rounded-full bg-brand-500"></span>Aktif {{ $statusCounts['umkm']['active'] }}</span>
                                <span class="flex items-center gap-1"><span class="w-2 h-2 rounded-full bg-amber-500"></span>Draft {{ $statusCounts['umkm']['draft'] }}</span>
                            </div>
                        </div>

                        <div class="pt-4 border-t border-slate-100">
                            <div class="flex items-center justify-between mb-2 text-sm">
                                <span class="font-semibold text-slate-700">Artikel</span>
                            </div>
                            <div class="h-2.5 bg-slate-200 rounded-full overflow-hidden flex">
                                <div class="bg-emerald-500" style="width: {{ $statusCounts['articles']['published'] / max(1, array_sum($statusCounts['articles'])) * 100 }}%"></div>
                                <div class="bg-slate-400" style="width: {{ $statusCounts['articles']['draft'] / max(1, array_sum($statusCounts['articles'])) * 100 }}%"></div>
                            </div>
                            <div class="mt-2 flex gap-3 text-xs font-semibold">
                                <span class="flex items-center gap-1"><span class="w-2 h-2 rounded-full bg-emerald-500"></span>Terbit {{ $statusCounts['articles']['published'] }}</span>
                                <span class="flex items-center gap-1"><span class="w-2 h-2 rounded-full bg-slate-400"></span>Draft {{ $statusCounts['articles']['draft'] }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card p-6">
                    <div class="flex items-center justify-between mb-5">
                        <h3 class="font-bold text-lg text-ink-900">🔥 Artikel Terpopuler</h3>
                    </div>
                    <div class="space-y-4">
                        @foreach($topArticles as $article)
                            <a href="{{ route('articles.show', $article->slug) }}" class="flex gap-3 group">
                                <div class="w-14 h-14 flex-shrink-0 rounded-xl bg-gradient-to-br from-emerald-100 via-teal-50 to-cyan-100 flex items-center justify-center text-2xl opacity-70">
                                    {{ $article->category?->icon ?? '📄' }}
                                </div>
                                <div class="flex-1 min-w-0">
                                    <h4 class="font-bold text-sm text-ink-900 group-hover:text-brand-700 line-clamp-3 leading-snug transition">{{ $article->title }}</h4>
                                    <div class="mt-1.5 flex items-center gap-2 text-[11px] text-slate-500">
                                        <span class="font-semibold text-slate-700">{{ $article->author?->name ?? '-' }}</span>
                                        <span>·</span>
                                        <span>👁️ {{ format_number_id($article->view_count) }}</span>
                                    </div>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>

                <div class="card p-6">
                    <h3 class="font-bold text-lg text-ink-900 mb-5 flex items-center gap-2">👥 Top Kontributor</h3>
                    <div class="space-y-4">
                        @foreach($topContributors as $u)
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-brand-500 to-teal-500 flex items-center justify-center text-white font-bold flex-shrink-0">
                                    {{ mb_substr($u->name, 0, 1) }}
                                </div>
                                <div class="flex-1 min-w-0">
                                    <div class="font-semibold text-sm text-ink-900 truncate">{{ $u->name }}</div>
                                    <div class="text-xs text-slate-500">📰 {{ $u->articles_count }} · 🏪 {{ $u->umkm_count }} · ✈️ {{ $u->tourism_count }}</div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                @if($pendingComments->isNotEmpty())
                    <div class="card p-6 border-l-4 border-l-amber-400">
                        <h3 class="font-bold text-lg text-ink-900 mb-5">💬 Komentar Menunggu</h3>
                        <div class="space-y-3">
                            @foreach($pendingComments as $c)
                                <div class="p-3 rounded-xl bg-amber-50 ring-1 ring-amber-100">
                                    <div class="flex items-center gap-2 mb-1 text-xs font-semibold">
                                        <span class="text-ink-900">{{ $c->display_name }}</span>
                                        <span class="text-amber-700">on</span>
                                        <a href="{{ route('articles.show', $c->article?->slug) }}" class="text-brand-600 hover:underline truncate">
                                            {{ $c->article?->title ?? '-' }}
                                        </a>
                                    </div>
                                    <p class="text-xs text-slate-700 line-clamp-2">{{ $c->content }}</p>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
