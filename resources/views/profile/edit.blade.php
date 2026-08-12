<x-app-layout>
    <x-slot name="header">
        <h2 class="text-2xl font-extrabold text-slate-900 tracking-tight flex items-center gap-3">
            <span class="w-10 h-10 rounded-xl bg-violet-100 text-violet-700 flex items-center justify-center text-xl">👤</span>
            Pengaturan Profil
        </h2>
    </x-slot>

    <div class="container py-10 max-w-3xl">
        @if (session('status') === 'profile-updated')
            <div class="card mb-6 p-4 border-l-4 border-l-brand-500 bg-brand-50/50 text-brand-800 text-sm font-semibold flex items-center gap-3">
                <span class="text-xl">✅</span> Profil berhasil diperbarui!
            </div>
        @endif

        <div class="card p-6 sm:p-8 mb-6">
            <div class="flex items-center gap-5 mb-6 pb-6 border-b border-slate-100">
                <div class="w-20 h-20 rounded-2xl bg-gradient-to-br from-brand-500 to-teal-500 flex items-center justify-center text-white text-3xl font-bold shadow-lg">
                    {{ auth()->user()->name ? mb_substr(auth()->user()->name, 0, 1) : 'U' }}
                </div>
                <div class="flex-1">
                    <div class="font-extrabold text-xl text-slate-900">{{ auth()->user()->name }}</div>
                    <div class="text-sm text-slate-500 mt-1">{{ auth()->user()->email }}</div>
                    <div class="mt-2">
                        @php
                            $badge = match(auth()->user()->role) {
                                'admin' => '<span class="badge bg-red-100 text-red-700">Admin</span>',
                                'editor' => '<span class="badge bg-amber-100 text-amber-700">Editor</span>',
                                default => '<span class="badge bg-slate-100 text-slate-700">User</span>',
                            };
                            echo $badge;
                        @endphp
                    </div>
                </div>
            </div>

            <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="space-y-5">
                @csrf
                @method('PATCH')

                <x-input label="Nama Lengkap" name="name" :value="old('name', $user->name)" required />
                <x-input label="Email" type="email" name="email" :value="old('email', $user->email)" required />
                <x-input label="No. Telepon" name="phone" :value="old('phone', $user->phone)" />
                <x-file-input label="Foto Profil" name="avatar" hint="Maks. 2MB, square lebih baik." />
                <x-textarea label="Bio / Deskripsi Singkat" name="bio" :value="old('bio', $user->bio)" rows="2" />

                <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                    <button type="submit" class="btn-primary">💾 Simpan Perubahan</button>
                </div>
            </form>
        </div>

        <div class="card p-6 sm:p-8">
            <h3 class="font-bold text-xl text-slate-900 mb-5 flex items-center gap-2">🔐 Ubah Password</h3>

            @if (session('status') === 'password-updated')
                <div class="mb-5 p-4 border-l-4 border-l-brand-500 bg-brand-50/50 text-brand-800 text-sm font-semibold">
                    ✅ Password berhasil diubah!
                </div>
            @endif

            <form method="POST" action="{{ route('password.update') }}" class="space-y-5">
                @csrf
                @method('PUT')

                <x-input label="Password Saat Ini" type="password" name="current_password" required autocomplete="current-password" />
                <x-input label="Password Baru" type="password" name="password" required autocomplete="new-password" />
                <x-input label="Konfirmasi Password Baru" type="password" name="password_confirmation" required autocomplete="new-password" />

                <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                    <button type="submit" class="btn-primary">🔒 Ubah Password</button>
                </div>
            </form>
        </div>

        <div class="card p-6 sm:p-8 mt-6 border-l-4 border-l-red-400 bg-red-50/30">
            <h3 class="font-bold text-xl text-red-700 mb-2">⚠️ Hapus Akun</h3>
            <p class="text-sm text-red-700/80 mb-5">Setelah akun dihapus, semua resource dan data akan hilang permanen. Pastikan sebelum melanjutkan.</p>

            <form method="POST" action="{{ route('profile.destroy') }}">
                @csrf
                @method('DELETE')
                <div class="space-y-3">
                    <x-input label="Konfirmasi Password" type="password" name="password" required placeholder="Masukkan password Anda" wrapper-class="sm:max-w-sm" />
                </div>
                <div class="mt-5 flex justify-end">
                    <button type="submit" class="btn-danger">Hapus Akun Permanen</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
