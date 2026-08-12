<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.umkm.index') }}" class="w-10 h-10 rounded-xl hover:bg-slate-100 text-slate-600 flex items-center justify-center">←</a>
            <div>
                <h2 class="text-2xl font-extrabold text-ink-900 tracking-tight flex items-center gap-3">
                    <span class="w-10 h-10 rounded-xl bg-gold-100 text-gold-700 flex items-center justify-center text-xl">🏪</span>
                    {{ $umkm->exists ? 'Edit UMKM' : 'Tambah UMKM Baru' }}
                </h2>
            </div>
        </div>
    </x-slot>

    <div class="container py-8">
        <form method="POST" action="{{ $umkm->exists ? route('admin.umkm.update', $umkm) : route('admin.umkm.store') }}" enctype="multipart/form-data" class="grid lg:grid-cols-3 gap-6">
            @csrf
            @if($umkm->exists) @method('PUT') @endif

            <div class="lg:col-span-2 space-y-6">
                <div class="card p-6">
                    <h3 class="font-bold text-lg text-ink-900 mb-5">📝 Informasi Dasar</h3>
                    <div class="space-y-5">
                        <x-input label="Nama UMKM" name="name" :value="old('name', $umkm->name)" required placeholder="Contoh: Kerajinan Rotan Sejahtera" />
                        <x-select label="Kategori" name="category_id" :options="$categories" :value="old('category_id', $umkm->category_id)" required placeholder="Pilih kategori UMKM..." />
                        <x-textarea label="Deskripsi Singkat" name="short_description" :value="old('short_description', $umkm->short_description)" rows="2" hint="Maks. 500 karakter, tampil di listing." />
                        <x-textarea label="Deskripsi Lengkap" name="description" :value="old('description', $umkm->description)" rows="8" required hint="Jelaskan secara detail produk, sejarah, keunggulan UMKM Anda." />
                    </div>
                </div>

                <div class="card p-6">
                    <h3 class="font-bold text-lg text-ink-900 mb-5">📍 Lokasi & Alamat</h3>
                    <div class="grid sm:grid-cols-2 gap-5">
                        <div class="sm:col-span-2">
                            <x-input label="Alamat Lengkap" name="address" :value="old('address', $umkm->address)" required placeholder="Nama jalan, RT/RW, dll." />
                        </div>
                        <x-input label="Desa/Kelurahan" name="village" :value="old('village', $umkm->village)" />
                        <x-input label="Kecamatan" name="district" :value="old('district', $umkm->district)" />
                        <x-input label="Kabupaten/Kota" name="city" :value="old('city', $umkm->city ?? 'Kutai Timur')" required />
                        <div class="grid grid-cols-2 gap-3">
                            <x-input label="Latitude" type="number" step="any" name="latitude" :value="old('latitude', $umkm->latitude)" hint="Opsional, untuk Google Maps." />
                            <x-input label="Longitude" type="number" step="any" name="longitude" :value="old('longitude', $umkm->longitude)" />
                        </div>
                    </div>
                </div>

                <div class="card p-6">
                    <h3 class="font-bold text-lg text-ink-900 mb-5">📞 Kontak & Marketplace</h3>
                    <div class="grid sm:grid-cols-2 gap-5">
                        <x-input label="Nama Pemilik" name="owner_name" :value="old('owner_name', $umkm->owner_name)" />
                        <x-input label="Nomor Telepon" name="phone" :value="old('phone', $umkm->phone)" />
                        <x-input label="Nomor WhatsApp" name="whatsapp" :value="old('whatsapp', $umkm->whatsapp)" hint="Gunakan format 08xxx." placeholder="081234567890" />
                        <x-input label="Email" type="email" name="email" :value="old('email', $umkm->email)" />
                        <x-input label="Website" name="website" :value="old('website', $umkm->website)" placeholder="https://..." />
                        <x-input label="Instagram (username)" name="instagram" :value="old('instagram', $umkm->instagram)" placeholder="tanpa @" />
                        <x-input label="Facebook (URL)" name="facebook" :value="old('facebook', $umkm->facebook)" />
                        <x-input label="Tokopedia" name="tokopedia" :value="old('tokopedia', $umkm->tokopedia)" />
                        <x-input label="Shopee" name="shopee" :value="old('shopee', $umkm->shopee)" />
                    </div>
                </div>
            </div>

            <div class="space-y-6 h-fit lg:sticky lg:top-24">
                <div class="card p-6">
                    <h3 class="font-bold text-lg text-ink-900 mb-5">🎨 Gambar & Media</h3>
                    <div class="space-y-5">
                        <x-file-input label="Thumbnail Utama" name="thumbnail" hint="Rekomendasi: rasio 4:3, maks 5MB." />
                        @if($umkm->thumbnail)
                            <div class="text-xs text-slate-500">Thumbnail saat ini sudah tersimpan.</div>
                        @endif
                    </div>
                </div>

                <div class="card p-6">
                    <h3 class="font-bold text-lg text-ink-900 mb-5">💰 Informasi Tambahan</h3>
                    <div class="space-y-5">
                        <x-input label="Rentang Harga" name="price_range" :value="old('price_range', $umkm->price_range)" placeholder="Contoh: Rp 10rb - Rp 100rb" />
                        <x-input label="Minimum Pemesanan" type="number" name="min_order" :value="old('min_order', $umkm->min_order)" hint="Dalam satuan unit/pcs, opsional." />
                    </div>
                </div>

                <div class="card p-6">
                    <h3 class="font-bold text-lg text-ink-900 mb-5">⚙️ Status & Promosi</h3>
                    <div class="space-y-5">
                        <x-select label="Status Publikasi" name="status" :options="[
                            'draft' => '📝 Draft (belum tayang)',
                            'active' => '✅ Aktif (tayang)',
                            'suspended' => '⏸️ Ditangguhkan',
                            'rejected' => '❌ Ditolak',
                        ]" :value="old('status', $umkm->status ?: 'draft')" required />
                        <x-checkbox name="is_featured" :checked="old('is_featured', $umkm->is_featured)" label="Jadikan UMKM Unggulan" hint="Ditampilkan di halaman utama." />
                    </div>
                </div>

                <div class="flex items-center justify-end gap-3">
                    <a href="{{ route('admin.umkm.index') }}" class="btn-secondary">Batal</a>
                    <button type="submit" class="btn-primary">💾 {{ $umkm->exists ? 'Simpan' : 'Tambahkan' }}</button>
                </div>
            </div>
        </form>
    </div>
</x-app-layout>
