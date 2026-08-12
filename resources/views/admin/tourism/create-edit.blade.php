<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.pariwisata.index') }}" class="w-10 h-10 rounded-xl hover:bg-slate-100 text-slate-600 flex items-center justify-center">←</a>
            <h2 class="text-2xl font-extrabold text-ink-900 tracking-tight flex items-center gap-3">
                <span class="w-10 h-10 rounded-xl bg-sky-100 text-sky-700 flex items-center justify-center text-xl">✈️</span>
                {{ $tourism->exists ? 'Edit Destinasi' : 'Tambah Destinasi Baru' }}
            </h2>
        </div>
    </x-slot>

    <div class="container py-8">
        <form method="POST" action="{{ $tourism->exists ? route('admin.pariwisata.update', $tourism) : route('admin.pariwisata.store') }}" enctype="multipart/form-data" class="grid lg:grid-cols-3 gap-6">
            @csrf
            @if($tourism->exists) @method('PUT') @endif

            <div class="lg:col-span-2 space-y-6">
                <div class="card p-6">
                    <h3 class="font-bold text-lg text-ink-900 mb-5">Informasi Destinasi</h3>
                    <div class="space-y-5">
                        <x-input label="Nama Destinasi" name="name" :value="old('name', $tourism->name)" required />
                        <div class="grid sm:grid-cols-2 gap-5">
                            <x-select label="Kategori" name="category_id" :options="$categories" :value="old('category_id', $tourism->category_id)" required />
                            <x-select label="Jenis Wisata" name="type" :options="$typeOptions" :value="old('type', $tourism->type)" required />
                        </div>
                        <x-textarea label="Deskripsi Singkat" name="short_description" :value="old('short_description', $tourism->short_description)" rows="2" />
                        <x-textarea label="Deskripsi Lengkap" name="description" :value="old('description', $tourism->description)" rows="8" required />
                    </div>
                </div>

                <div class="card p-6">
                    <h3 class="font-bold text-lg text-ink-900 mb-5">Lokasi & Kontak</h3>
                    <div class="grid sm:grid-cols-2 gap-5">
                        <div class="sm:col-span-2"><x-input label="Alamat" name="address" :value="old('address', $tourism->address)" required /></div>
                        <x-input label="Desa" name="village" :value="old('village', $tourism->village)" />
                        <x-input label="Kecamatan" name="district" :value="old('district', $tourism->district)" />
                        <x-input label="Latitude" type="number" step="any" name="latitude" :value="old('latitude', $tourism->latitude)" />
                        <x-input label="Longitude" type="number" step="any" name="longitude" :value="old('longitude', $tourism->longitude)" />
                        <x-input label="Kontak" name="phone" :value="old('phone', $tourism->phone)" />
                        <x-input label="Harga Tiket" name="ticket_price" :value="old('ticket_price', $tourism->ticket_price)" placeholder="Gratis / Rp 10.000" />
                        <div class="sm:col-span-2">
                            <x-input label="Jam Operasional" name="opening_hours" :value="old('opening_hours', $tourism->opening_hours)" placeholder="Setiap hari, 07.00 - 17.00 WITA" />
                        </div>
                    </div>
                </div>

                <div class="card p-6">
                    <h3 class="font-bold text-lg text-ink-900 mb-5">Fasilitas & Aktivitas</h3>
                    <div class="space-y-5">
                        <div>
                            <label class="label-base">Fasilitas yang tersedia (pisahkan dengan koma)</label>
                            <input type="text" name="facilities"
                                :value="old('facilities', is_array($tourism->facilities) ? implode(', ', $tourism->facilities) : '')"
                                placeholder="Parkiran, Toilet, Warung, Mushola, dll."
                                class="input-base">
                        </div>
                        <div>
                            <label class="label-base">Aktivitas yang bisa dilakukan (pisahkan dengan koma)</label>
                            <input type="text" name="activities"
                                :value="old('activities', is_array($tourism->activities) ? implode(', ', $tourism->activities) : '')"
                                placeholder="Berenang, Tracking, Camping, dll."
                                class="input-base">
                        </div>
                    </div>
                </div>
            </div>

            <div class="space-y-6 h-fit lg:sticky lg:top-24">
                <div class="card p-6">
                    <h3 class="font-bold text-lg text-ink-900 mb-5">🖼️ Media</h3>
                    <x-file-input label="Thumbnail" name="thumbnail" hint="Rasio 4:3, maks 5MB." />
                </div>
                <div class="card p-6">
                    <h3 class="font-bold text-lg text-ink-900 mb-5">⚙️ Pengaturan</h3>
                    <div class="space-y-5">
                        <x-select label="Status" name="status" :options="[
                            'draft' => '📝 Draft',
                            'active' => '✅ Tayangkan',
                            'closed' => '🚫 Tutup',
                        ]" :value="old('status', $tourism->status ?: 'draft')" required />
                        <x-checkbox name="is_featured" :checked="old('is_featured', $tourism->is_featured)" label="Destinasi Unggulan" />
                    </div>
                </div>
                <div class="flex items-center justify-end gap-3">
                    <a href="{{ route('admin.pariwisata.index') }}" class="btn-secondary">Batal</a>
                    <button type="submit" class="btn-primary">💾 Simpan</button>
                </div>
            </div>
        </form>
    </div>
</x-app-layout>
