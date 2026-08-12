<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="text-2xl font-extrabold text-ink-900 tracking-tight flex items-center gap-3">
                    <span class="w-10 h-10 rounded-xl bg-sky-100 text-sky-700 flex items-center justify-center text-xl">✈️</span>
                    Kelola Pariwisata
                </h2>
            </div>
            <a href="{{ route('admin.pariwisata.create') }}" class="btn-primary">➕ Tambah Destinasi</a>
        </div>
    </x-slot>

    <div class="container py-8">
        <form method="GET" action="{{ route('admin.pariwisata.index') }}" class="card p-4 mb-6 flex flex-col sm:flex-row gap-3">
            <x-input name="q" :value="request('q')" placeholder="🔍 Cari nama / kecamatan..." wrapper-class="flex-1" />
            <x-select name="status" :options="$statusFilters" :value="request('status')" wrapper-class="sm:max-w-[200px]" />
            <button class="btn-secondary sm:w-auto">Filter</button>
        </form>

        <div class="card overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-slate-50 border-b border-slate-100">
                        <tr class="text-left text-xs font-bold uppercase tracking-wider text-slate-500">
                            <th class="px-5 py-4">Destinasi</th>
                            <th class="px-5 py-4">Kategori / Jenis</th>
                            <th class="px-5 py-4 text-center">Tiket</th>
                            <th class="px-5 py-4 text-center">Status</th>
                            <th class="px-5 py-4 text-center">👁️</th>
                            <th class="px-5 py-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        @forelse($tourism as $row)
                            <tr class="hover:bg-slate-50 transition">
                                <td class="px-5 py-4">
                                    <div class="flex items-center gap-3">
                                        <div class="w-11 h-11 rounded-xl bg-gradient-to-br from-sky-50 to-blue-50 ring-1 ring-sky-100 flex items-center justify-center text-2xl flex-shrink-0">
                                            {{ $row->category?->icon ?? '🏖️' }}
                                        </div>
                                        <div class="min-w-0">
                                            <div class="flex items-center gap-2">
                                                <span class="font-bold text-ink-900 truncate">{{ $row->name }}</span>
                                                @if($row->is_featured)<span class="text-amber-500 text-xs">⭐</span>@endif
                                            </div>
                                            <div class="text-xs text-slate-500 mt-0.5">📍 {{ $row->district ?? '-' }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-5 py-4">
                                    <div class="flex flex-wrap gap-1">
                                        @if($row->category)<span class="badge bg-slate-100 text-slate-700">{{ $row->category->name }}</span>@endif
                                        <span class="badge {{ $row->type_badge_color }}">{{ $row->type_label }}</span>
                                    </div>
                                </td>
                                <td class="px-5 py-4 text-center text-xs font-semibold text-slate-700">{{ $row->ticket_price ?? 'Gratis' }}</td>
                                <td class="px-5 py-4 text-center">
                                    <span class="badge {{ $row->status === 'active' ? 'bg-brand-50 text-brand-700' : ($row->status === 'draft' ? 'bg-slate-100 text-slate-700' : 'bg-red-100 text-red-700') }}">
                                        {{ ucfirst($row->status) }}
                                    </span>
                                </td>
                                <td class="px-5 py-4 text-center font-bold text-ink-900">{{ format_number_id($row->view_count) }}</td>
                                <td class="px-5 py-4">
                                    <div class="flex items-center justify-end gap-1">
                                        <a href="{{ route('tourism.show', $row->slug) }}" target="_blank" class="w-8 h-8 rounded-lg hover:bg-slate-100 text-slate-600 flex items-center justify-center" title="Lihat">👁️</a>
                                        <a href="{{ route('admin.pariwisata.edit', $row) }}" class="w-8 h-8 rounded-lg hover:bg-sky-50 text-sky-600 flex items-center justify-center" title="Edit">✏️</a>
                                        <a href="{{ route('admin.pariwisata.toggle-featured', $row) }}" class="w-8 h-8 rounded-lg hover:bg-amber-50 text-amber-600 flex items-center justify-center" title="Unggulan">⭐</a>
                                        <form method="POST" action="{{ route('admin.pariwisata.destroy', $row) }}" onsubmit="return confirm('Hapus destinasi ini?');">
                                            @csrf @method('DELETE')
                                            <button class="w-8 h-8 rounded-lg hover:bg-red-50 text-red-600 flex items-center justify-center" title="Hapus">🗑️</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-5 py-16 text-center">
                                    <div class="text-5xl mb-3">🏝️</div>
                                    <p class="font-semibold text-ink-900">Belum ada destinasi</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($tourism->hasPages())
                <div class="px-5 py-4 border-t border-slate-100">{{ $tourism->links() }}</div>
            @endif
        </div>
    </div>
</x-app-layout>
