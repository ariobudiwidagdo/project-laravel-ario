<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.berita.index') }}" class="w-10 h-10 rounded-xl hover:bg-slate-100 text-slate-600 flex items-center justify-center">←</a>
            <h2 class="text-2xl font-extrabold text-ink-900 tracking-tight flex items-center gap-3">
                <span class="w-10 h-10 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center text-xl">📰</span>
                {{ $article->exists ? 'Edit Artikel' : 'Tulis Artikel Baru' }}
            </h2>
        </div>
    </x-slot>

    <div class="container py-8">
        <form method="POST" action="{{ $article->exists ? route('admin.berita.update', $article) : route('admin.berita.store') }}" enctype="multipart/form-data" class="grid lg:grid-cols-3 gap-6">
            @csrf
            @if($article->exists) @method('PUT') @endif

            <div class="lg:col-span-2 space-y-6">
                <div class="card p-6">
                    <h3 class="font-bold text-lg text-ink-900 mb-5">Konten Artikel</h3>
                    <div class="space-y-5">
                        <x-input label="Judul Berita" name="title" :value="old('title', $article->title)" required placeholder="Contoh: Festival UMKM Kotim 2024 Resmi Dibuka" />
                        <x-select label="Kategori" name="category_id" :options="[null => '- Pilih Kategori -'] + $categories->toArray()" :value="old('category_id', $article->category_id)" />
                        <x-textarea label="Ringkasan / Excerpt" name="excerpt" :value="old('excerpt', $article->excerpt)" rows="3" hint="Ditampilkan di listing, kosongkan untuk auto dari isi." />
                        <div>
                            <label class="label-base">Isi Berita <span class="text-red-500">*</span></label>
                            <textarea name="content" rows="18" class="input-base resize-y min-h-[420px] leading-relaxed" placeholder="Tulis isi artikel lengkap di sini..." required>{{ old('content', $article->content) }}</textarea>
                            @error('content')<p class="text-xs font-semibold text-red-600 mt-1">{{ $message }}</p>@enderror
                        </div>
                    </div>
                </div>

                <div class="card p-6">
                    <h3 class="font-bold text-lg text-ink-900 mb-5">🔍 SEO Meta Tag</h3>
                    <div class="space-y-5">
                        <x-input label="Meta Title" name="meta_title" :value="old('meta_title', $article->meta_title)" hint="Maks. 60 karakter, kosongkan = auto dari judul." />
                        <x-input label="Meta Description" name="meta_description" :value="old('meta_description', $article->meta_description)" hint="Maks. 160 karakter." />
                        <x-input label="Meta Keywords" name="meta_keywords" :value="old('meta_keywords', $article->meta_keywords)" hint="Pisahkan dengan koma, contoh: umkm, kotim, festival." />
                    </div>
                </div>
            </div>

            <div class="space-y-6 h-fit lg:sticky lg:top-24">
                <div class="card p-6">
                    <h3 class="font-bold text-lg text-ink-900 mb-5">🖼️ Gambar Utama</h3>
                    <div class="space-y-5">
                        <x-file-input label="Thumbnail" name="thumbnail" hint="Rasio 16:9, maks 5MB." />
                        <x-input label="Caption Gambar" name="thumbnail_caption" :value="old('thumbnail_caption', $article->thumbnail_caption)" />
                    </div>
                </div>

                <div class="card p-6">
                    <h3 class="font-bold text-lg text-ink-900 mb-5">⚙️ Pengaturan Terbit</h3>
                    <div class="space-y-5">
                        <x-select label="Status Artikel" name="status" :options="[
                            'draft' => '📝 Draft',
                            'published' => '✅ Terbitkan Sekarang',
                            'archived' => '📦 Arsip',
                        ]" :value="old('status', $article->status ?: 'draft')" required />
                        <x-input label="Jadwal Terbit" type="datetime-local" name="published_at" :value="old('published_at', $article->published_at?->format('Y-m-d\TH:i'))" hint="Opsional, atur jika ingin schedule." />
                        <div class="space-y-3 pt-2">
                            <x-checkbox name="is_featured" :checked="old('is_featured', $article->is_featured)" label="Jadikan Artikel Unggulan" hint="Featured ditampilkan di halaman utama." />
                            <x-checkbox name="allow_comments" :checked="old('allow_comments', $article->exists ? $article->allow_comments : true)" label="Izinkan Komentar" />
                        </div>
                    </div>
                </div>

                <div class="flex items-center justify-end gap-3">
                    <a href="{{ route('admin.berita.index') }}" class="btn-secondary">Batal</a>
                    <button type="submit" class="btn-primary">💾 Simpan</button>
                </div>
            </div>
        </form>
    </div>
</x-app-layout>
