<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="text-2xl font-extrabold text-ink-900 tracking-tight flex items-center gap-3">
                    <span class="w-10 h-10 rounded-xl bg-sky-100 text-sky-700 flex items-center justify-center text-xl">📁</span>
                    Kategori
                </h2>
                <p class="mt-1 text-sm text-slate-600">Kelola semua kategori untuk UMKM, wisata, dan berita.</p>
            </div>
            <a href="{{ route('admin.kategori.create', ['type' => $type]) }}" class="btn-primary">➕ Tambah Kategori</a>
        </div>
    </x-slot>

    <div class="container py-8">
        <div class="mb-5 inline-flex p-1 rounded-2xl bg-white ring-1 ring-slate-200 shadow-sm">
            @foreach(['umkm' => '🏪 UMKM', 'tourism' => '✈️ Pariwisata', 'article' => '📰 Artikel'] as $key => $label)
                <a href="{{ route('admin.kategori.index', ['type' => $key]) }}"
                    class="px-4 py-2 rounded-xl text-sm font-semibold transition {{ $type === $key ? 'bg-nusalocal-gradient text-white shadow-sm' : 'text-slate-600 hover:bg-slate-50' }}"
                >{{ $label }}</a>
            @endforeach
        </div>

        <div class="card overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-slate-50 border-b border-slate-100">
                        <tr class="text-left text-xs font-bold uppercase tracking-wider text-slate-500">
                            <th class="px-6 py-4">Nama</th>
                            <th class="px-6 py-4">Icon</th>
                            <th class="px-6 py-4 text-center">Unggulan</th>
                            <th class="px-6 py-4 text-center">Urutan</th>
                            <th class="px-6 py-4 text-center">Total Data</th>
                            <th class="px-6 py-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        @forelse($categories as $cat)
                            <tr class="hover:bg-slate-50 transition">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 rounded-xl flex items-center justify-center text-xl" style="background-color: {$cat->color}20;">{{ $cat->icon }}</div>
                                        <div>
                                            <div class="font-bold text-ink-900">{{ $cat->name }}</div>
                                            <div class="text-xs text-slate-500">/{{ $cat->slug }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-xl">{{ $cat->icon }}</td>
                                <td class="px-6 py-4 text-center">
                                    @if($cat->is_featured)
                                        <span class="badge bg-amber-100 text-amber-700">⭐ Unggulan</span>
                                    @else
                                        <span class="text-xs text-slate-400">—</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-center font-mono text-slate-600">#{{ $cat->sort_order }}</td>
                                <td class="px-6 py-4 text-center">
                                    <span class="font-bold text-ink-900">{{ format_number_id($cat->umkm_count + $cat->tourism_count + $cat->articles_count) }}</span>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center justify-end gap-1">
                                        <a href="{{ route('admin.kategori.edit', $cat) }}" class="w-9 h-9 rounded-lg hover:bg-sky-50 text-sky-600 flex items-center justify-center transition" title="Edit">✏️</a>
                                        <form method="POST" action="{{ route('admin.kategori.destroy', $cat) }}" onsubmit="return confirm('Hapus kategori ini?');">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="w-9 h-9 rounded-lg hover:bg-red-50 text-red-600 flex items-center justify-center transition" title="Hapus">🗑️</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-16 text-center">
                                    <div class="text-5xl mb-3">📭</div>
                                    <p class="font-semibold text-ink-900">Belum ada kategori</p>
                                    <p class="text-sm text-slate-500 mt-1">Klik "Tambah Kategori" untuk membuat.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($categories->hasPages())
                <div class="px-6 py-4 border-t border-slate-100">{{ $categories->links() }}</div>
            @endif
        </div>
    </div>
</x-app-layout>
