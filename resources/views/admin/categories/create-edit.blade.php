<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.kategori.index', ['type' => $category->type]) }}" class="w-10 h-10 rounded-xl hover:bg-slate-100 text-slate-600 flex items-center justify-center transition">←</a>
            <div>
                <h2 class="text-2xl font-extrabold text-ink-900 tracking-tight">
                    {{ $category->exists ? 'Edit Kategori' : 'Tambah Kategori Baru' }}
                </h2>
                <p class="mt-1 text-sm text-slate-600">{{ $category->exists ? 'Perbarui informasi kategori.' : 'Buat kategori baru untuk mengelompokkan konten.' }}</p>
            </div>
        </div>
    </x-slot>

    <div class="container py-8">
        <div class="card p-6 sm:p-8 max-w-3xl">
            <form method="POST" action="{{ $category->exists ? route('admin.kategori.update', $category) : route('admin.kategori.store') }}" class="space-y-6">
                @csrf
                @if($category->exists) @method('PUT') @endif

                <div class="grid sm:grid-cols-2 gap-5">
                    <x-select label="Tipe Kategori" name="type" :options="[
                        'umkm' => '🏪 UMKM',
                        'tourism' => '✈️ Pariwisata',
                        'article' => '📰 Artikel',
                    ]" :value="old('type', $category->type)" required />
                    <div></div>
                    <x-input label="Nama Kategori" name="name" :value="old('name', $category->name)" required placeholder="Contoh: Kerajinan Tangan" />
                    <x-input label="Slug" name="slug" :value="old('slug', $category->slug)" hint="Dibiarkan kosong untuk otomatis dari nama." placeholder="Contoh: kerajinan-tangan" />
                    <div class="sm:col-span-2 grid sm:grid-cols-3 gap-5">
                        <x-input label="Icon (Emoji/Text)" name="icon" :value="old('icon', $category->icon)" placeholder="🧶 / Kerajinan" />
                        <x-input label="Warna (HEX)" name="color" :value="old('color', $category->color)" placeholder="#22c55e" hint="Warna tema kategori." />
                        <x-input label="Urutan" type="number" name="sort_order" :value="old('sort_order', $category->sort_order ?? 0)" hint="Semakin kecil, semakin atas." />
                    </div>
                    <x-textarea label="Deskripsi" name="description" :value="old('description', $category->description)" rows="3" hint="Opsional, untuk SEO & penjelasan kategori." />
                    <div class="sm:col-span-2 pt-2">
                        <x-checkbox name="is_featured" :checked="old('is_featured', $category->is_featured)" label="Jadikan kategori unggulan" hint="Kategori unggulan ditampilkan di halaman utama." />
                    </div>
                </div>

                <div class="flex items-center justify-end gap-3 pt-5 border-t border-slate-100">
                    <a href="{{ route('admin.kategori.index', ['type' => $category->type]) }}" class="btn-secondary">Batal</a>
                    <button type="submit" class="btn-primary">💾 {{ $category->exists ? 'Simpan Perubahan' : 'Buat Kategori' }}</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
