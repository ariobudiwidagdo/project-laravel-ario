<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="text-2xl font-extrabold text-ink-900 tracking-tight flex items-center gap-3">
                    <span class="w-10 h-10 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center text-xl">📰</span>
                    Kelola Berita & Artikel
                </h2>
            </div>
            <a href="{{ route('admin.berita.create') }}" class="btn-primary">➕ Tulis Artikel</a>
        </div>
    </x-slot>

    <div class="container py-8">
        <form method="GET" class="card p-4 mb-6 flex flex-col sm:flex-row gap-3">
            <x-input name="q" :value="request('q')" placeholder="🔍 Cari judul artikel..." wrapper-class="flex-1" />
            <x-select name="status" :options="$statusFilters" :value="request('status')" wrapper-class="sm:max-w-[200px]" />
            <button class="btn-secondary sm:w-auto">Filter</button>
        </form>

        <div class="card overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-slate-50 border-b border-slate-100">
                        <tr class="text-left text-xs font-bold uppercase tracking-wider text-slate-500">
                            <th class="px-5 py-4">Artikel</th>
                            <th class="px-5 py-4">Kategori</th>
                            <th class="px-5 py-4">Penulis</th>
                            <th class="px-5 py-4 text-center">Status</th>
                            <th class="px-5 py-4 text-center">👁️ 💬</th>
                            <th class="px-5 py-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        @forelse($articles as $row)
                            <tr class="hover:bg-slate-50 transition">
                                <td class="px-5 py-4">
                                    <div class="flex items-center gap-3">
                                        <div class="w-11 h-11 rounded-xl bg-gradient-to-br from-emerald-50 to-teal-50 ring-1 ring-emerald-100 flex items-center justify-center text-2xl flex-shrink-0">
                                            {{ $row->category?->icon ?? '📄' }}
                                        </div>
                                        <div class="min-w-0 max-w-md">
                                            <div class="flex items-center gap-2">
                                                <span class="font-bold text-ink-900 truncate">{{ $row->title }}</span>
                                                @if($row->is_featured)<span class="text-amber-500 text-xs">⭐</span>@endif
                                            </div>
                                            <div class="text-xs text-slate-500 mt-0.5">
                                                {{ $row->published_at ? format_date_id($row->published_at, 'D MMM YYYY HH:mm') : 'Draft · '.$row->created_at->diffForHumans() }}
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-5 py-4"><span class="text-xs font-semibold text-slate-700">{{ $row->category?->name ?? '-' }}</span></td>
                                <td class="px-5 py-4 text-xs font-semibold text-slate-700">{{ $row->author?->name ?? '-' }}</td>
                                <td class="px-5 py-4 text-center">
                                    <span class="badge {{ $row->status === 'published' ? 'bg-brand-50 text-brand-700' : ($row->status === 'draft' ? 'bg-slate-100 text-slate-700' : 'bg-slate-400 text-white') }}">
                                        {{ $row->status === 'published' ? 'Terbit' : ucfirst($row->status) }}
                                    </span>
                                </td>
                                <td class="px-5 py-4 text-center">
                                    <div class="text-xs font-bold text-ink-900">{{ format_number_id($row->view_count) }} / {{ format_number_id($row->comment_count) }}</div>
                                </td>
                                <td class="px-5 py-4">
                                    <div class="flex items-center justify-end gap-1">
                                        <a href="{{ route('articles.show', $row->slug) }}" target="_blank" class="w-8 h-8 rounded-lg hover:bg-slate-100 text-slate-600 flex items-center justify-center" title="Lihat">👁️</a>
                                        <a href="{{ route('admin.berita.edit', $row) }}" class="w-8 h-8 rounded-lg hover:bg-sky-50 text-sky-600 flex items-center justify-center" title="Edit">✏️</a>
                                        @if($row->status === 'draft')
                                            <a href="{{ route('admin.berita.publish', $row) }}" class="w-8 h-8 rounded-lg hover:bg-brand-50 text-brand-600 flex items-center justify-center" title="Publish">📤</a>
                                        @endif
                                        <a href="{{ route('admin.berita.toggle-featured', $row) }}" class="w-8 h-8 rounded-lg hover:bg-amber-50 text-amber-600 flex items-center justify-center">⭐</a>
                                        <form method="POST" action="{{ route('admin.berita.destroy', $row) }}" onsubmit="return confirm('Hapus artikel ini?');">
                                            @csrf @method('DELETE')
                                            <button class="w-8 h-8 rounded-lg hover:bg-red-50 text-red-600 flex items-center justify-center" title="Hapus">🗑️</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-5 py-16 text-center">
                                    <div class="text-5xl mb-3">📰</div>
                                    <p class="font-semibold text-ink-900">Belum ada artikel</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($articles->hasPages())
                <div class="px-5 py-4 border-t border-slate-100">{{ $articles->links() }}</div>
            @endif
        </div>
    </div>
</x-app-layout>
