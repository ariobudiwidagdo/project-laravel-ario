<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="text-2xl font-extrabold text-ink-900 tracking-tight flex items-center gap-3">
                <span class="w-10 h-10 rounded-xl bg-brand-50 text-brand-700 flex items-center justify-center text-xl">📊</span>
                Dashboard
            </h2>
            <span class="badge bg-slate-100 text-slate-700">Login sebagai: <strong class="text-ink-900">{{ auth()->user()->role }}</strong></span>
        </div>
    </x-slot>

    <div class="container py-10">
        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-10">
            @php
                $user = auth()->user();
                $cards = [
                    ['label' => 'UMKM Saya', 'value' => \App\Models\Umkm::where('user_id', $user->id)->count(), 'icon' => '🏪', 'color' => 'from-gold-500 to-amber-500'],
                    ['label' => 'Artikel Saya', 'value' => \App\Models\Article::where('author_id', $user->id)->count(), 'icon' => '📰', 'color' => 'from-emerald-500 to-green-600'],
                    ['label' => 'Wisata Saya', 'value' => \App\Models\Tourism::where('user_id', $user->id)->count(), 'icon' => '✈️', 'color' => 'from-sky-500 to-blue-600'],
                    ['label' => 'Total Views', 'value' => format_number_id(
                        \App\Models\Umkm::where('user_id', $user->id)->sum('view_count') +
                        \App\Models\Article::where('author_id', $user->id)->sum('view_count') +
                        \App\Models\Tourism::where('user_id', $user->id)->sum('view_count')
                    ), 'icon' => '👁️', 'color' => 'from-violet-500 to-purple-600'],
                ];
            @endphp
            @foreach($cards as $c)
                <div class="card hover:shadow-xl transition p-5">
                    <div class="flex items-center justify-between">
                        <div>
                            <div class="text-xs font-bold uppercase tracking-wider text-slate-500">{{ $c['label'] }}</div>
                            <div class="mt-2 text-3xl font-extrabold text-ink-900">{{ $c['value'] }}</div>
                        </div>
                        <div class="w-14 h-14 rounded-2xl bg-gradient-to-br {{ $c['color'] }} text-white text-2xl flex items-center justify-center shadow-lg">
                            {{ $c['icon'] }}
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="grid lg:grid-cols-2 gap-6">
            <div class="card p-6">
                <h3 class="font-bold text-xl text-ink-900 mb-4">⚡ Aksi Cepat</h3>
                <div class="grid sm:grid-cols-2 gap-3">
                    <a href="{{ route('profile.edit') }}" class="p-4 rounded-xl ring-1 ring-slate-200 hover:ring-brand-300 hover:bg-brand-50 transition">
                        <div class="text-2xl mb-2">👤</div>
                        <div class="font-bold text-ink-900">Pengaturan Profil</div>
                        <div class="text-xs text-slate-500 mt-1">Ubah nama, email, foto</div>
                    </a>
                    <a href="{{ route('home') }}" class="p-4 rounded-xl ring-1 ring-slate-200 hover:ring-brand-300 hover:bg-brand-50 transition">
                        <div class="text-2xl mb-2">🏠</div>
                        <div class="font-bold text-ink-900">Lihat Website</div>
                        <div class="text-xs text-slate-500 mt-1">Kembali ke beranda</div>
                    </a>
                    @if(auth()->user()->isAdminOrEditor())
                        <a href="{{ route('admin.dashboard') }}" class="p-4 rounded-xl ring-1 ring-brand-200 bg-brand-50/60 hover:bg-brand-50 transition col-span-2">
                            <div class="flex items-center gap-3">
                                <div class="text-3xl">⚙️</div>
                                <div>
                                    <div class="font-bold text-ink-900">Buka Panel Admin</div>
                                    <div class="text-xs text-slate-500 mt-1">Kelola UMKM, wisata, berita</div>
                                </div>
                                <div class="ml-auto">→</div>
                            </div>
                        </a>
                    @endif
                </div>
            </div>

            <div class="card p-6">
                <h3 class="font-bold text-xl text-ink-900 mb-4">💡 Tips untuk Anda</h3>
                <ul class="space-y-4 text-sm">
                    <li class="flex gap-3">
                        <span class="flex-shrink-0 w-8 h-8 rounded-lg bg-gold-100 text-gold-700 flex items-center justify-center">1</span>
                        <div>
                            <div class="font-bold text-ink-900">Lengkapi Profil UMKM</div>
                            <p class="text-slate-600 mt-0.5">Data yang lengkap meningkatkan kepercayaan calon pembeli.</p>
                        </div>
                    </li>
                    <li class="flex gap-3">
                        <span class="flex-shrink-0 w-8 h-8 rounded-lg bg-sky-100 text-sky-700 flex items-center justify-center">2</span>
                        <div>
                            <div class="font-bold text-ink-900">Upload Foto Berkualitas</div>
                            <p class="text-slate-600 mt-0.5">Foto yang bagus meningkatkan minat pengunjung 2x lipat.</p>
                        </div>
                    </li>
                    <li class="flex gap-3">
                        <span class="flex-shrink-0 w-8 h-8 rounded-lg bg-brand-50 text-brand-700 flex items-center justify-center">3</span>
                        <div>
                            <div class="font-bold text-ink-900">Cantumkan Semua Kontak</div>
                            <p class="text-slate-600 mt-0.5">WhatsApp, Instagram, dan marketplace memudahkan transaksi.</p>
                        </div>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</x-app-layout>
