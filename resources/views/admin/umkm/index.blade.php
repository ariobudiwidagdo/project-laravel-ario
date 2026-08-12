<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="text-2xl font-extrabold text-ink-900 tracking-tight flex items-center gap-3">
                    <span class="w-10 h-10 rounded-xl bg-gold-100 text-gold-700 flex items-center justify-center text-xl">🏪</span>
                    Kelola UMKM
                </h2>
                <p class="mt-1 text-sm text-slate-600">Kelola seluruh data Usaha Mikro, Kecil, dan Menengah.</p>
            </div>
            <a href="{{ route('admin.umkm.create') }}" class="btn-primary">➕ Tambah UMKM</a>
        </div>
    </x-slot>

    <div class="container py-8">
        <form method="GET" action="{{ route('admin.umkm.index') }}" class="card p-4 mb-6 flex flex-col sm:flex-row gap-3">
            <x-input name="q" :value="request('q')" placeholder="🔍 Cari nama / pemilik / kecamatan..." wrapper-class="flex-1" />
            <x-select name="status" :options="$statusFilters" :value="request('status')" wrapper-class="sm:max-w-[200px]" />
            <button type="submit" class="btn-secondary sm:w-auto w-full">Filter</button>
        </form>

        <div class="card overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-slate-50 border-b border-slate-100">
                        <tr class="text-left text-xs font-bold uppercase tracking-wider text-slate-500">
                            <th class="px-5 py-4">UMKM</th>
                            <th class="px-5 py-4">Kategori</th>
                            <th class="px-5 py-4">Kontak</th>
                            <th class="px-5 py-4 text-center">Status</th>
                            <th class="px-5 py-4 text-center">👁️</th>
                            <th class="px-5 py-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        @forelse($umkm as $row)
                            <tr class="hover:bg-slate-50 transition">
                                <td class="px-5 py-4">
                                    <div class="flex items-center gap-3">
                                        <div class="w-11 h-11 rounded-xl bg-gradient-to-br from-brand-50 via-gold-50 to-cream-50 ring-1 ring-gold-100 flex items-center justify-center text-2xl flex-shrink-0">
                                            {{ $row->category?->icon ?? '🏪' }}
                                        </div>
                                        <div class="min-w-0">
                                            <div class="flex items-center gap-2">
                                                <span class="font-bold text-ink-900 truncate">{{ $row->name }}</span>
                                                @if($row->isVerified())<span class="text-brand-500 text-xs" title="Terverifikasi">✓</span>@endif
                                                @if($row->is_featured)<span class="text-amber-500 text-xs" title="Unggulan">⭐</span>@endif
                                            </div>
                                            <div class="text-xs text-slate-500 mt-0.5">👤 {{ $row->owner_name ?? '-' }} · 📍 {{ $row->district ?? '-' }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-5 py-4"><span class="text-xs font-semibold text-slate-700">{{ $row->category?->name }}</span></td>
                                <td class="px-5 py-4">
                                    <div class="flex flex-wrap gap-1">
                                        @if($row->whatsapp)<span class="badge bg-green-100 text-green-700" title="WhatsApp">💬</span>@endif
                                        @if($row->phone)<span class="badge bg-sky-100 text-sky-700" title="Telepon">📞</span>@endif
                                        @if($row->email)<span class="badge bg-slate-100 text-slate-700" title="Email">✉️</span>@endif
                                        @if(!$row->whatsapp && !$row->phone && !$row->email)<span class="text-xs text-slate-400">—</span>@endif
                                    </div>
                                </td>
                                <td class="px-5 py-4 text-center">
                                    <span class="badge {{ $row->status === 'active' ? 'bg-brand-50 text-brand-700' : ($row->status === 'draft' ? 'bg-slate-100 text-slate-700' : 'bg-red-100 text-red-700') }}">
                                        {{ ucfirst($row->status) }}
                                    </span>
                                </td>
                                <td class="px-5 py-4 text-center font-bold text-ink-900">{{ format_number_id($row->view_count) }}</td>
                                <td class="px-5 py-4">
                                    <div class="flex items-center justify-end gap-1">
                                        <a href="{{ route('umkm.show', $row->slug) }}" target="_blank" class="w-8 h-8 rounded-lg hover:bg-slate-100 text-slate-600 flex items-center justify-center" title="Lihat">👁️</a>
                                        <a href="{{ route('admin.umkm.edit', $row) }}" class="w-8 h-8 rounded-lg hover:bg-sky-50 text-sky-600 flex items-center justify-center" title="Edit">✏️</a>
                                        @if($row->status === 'draft')
                                            <a href="{{ route('admin.umkm.verify', $row) }}" class="w-8 h-8 rounded-lg hover:bg-brand-50 text-brand-600 flex items-center justify-center" title="Verifikasi">✓</a>
                                        @endif
                                        <a href="{{ route('admin.umkm.toggle-featured', $row) }}" class="w-8 h-8 rounded-lg hover:bg-amber-50 text-amber-600 flex items-center justify-center" title="Toggle Unggulan">⭐</a>
                                        <form method="POST" action="{{ route('admin.umkm.destroy', $row) }}" onsubmit="return confirm('Hapus UMKM ini?');">
                                            @csrf @method('DELETE')
                                            <button class="w-8 h-8 rounded-lg hover:bg-red-50 text-red-600 flex items-center justify-center" title="Hapus">🗑️</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-5 py-16 text-center">
                                    <div class="text-5xl mb-3">🏪</div>
                                    <p class="font-semibold text-ink-900">Belum ada UMKM</p>
                                    <a href="{{ route('admin.umkm.create') }}" class="btn-primary mt-4">➕ Tambah UMKM Pertama</a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($umkm->hasPages())
                <div class="px-5 py-4 border-t border-slate-100">{{ $umkm->links() }}</div>
            @endif
        </div>
    </div>
</x-app-layout>
