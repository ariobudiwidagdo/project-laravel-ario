<x-guest-layout>
    <div class="mb-6 text-center sm:text-left">
        <h1 class="text-2xl sm:text-3xl font-extrabold text-ink-900 tracking-tight">Buat Akun Baru 🎉</h1>
        <p class="mt-2 text-sm text-slate-600">Gabung dan mulai promosikan UMKM atau jelajahi Kotim.</p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-5">
        @csrf
        <x-input label="Nama Lengkap" name="name" :value="old('name')" required autofocus autocomplete="name" />
        <x-input label="Email" type="email" name="email" :value="old('email')" required autocomplete="username" />
        <x-input label="Password" type="password" name="password" required autocomplete="new-password" />
        <x-input label="Konfirmasi Password" type="password" name="password_confirmation" required autocomplete="new-password" />
        <button type="submit" class="btn-primary w-full !py-3.5 text-base">Daftar Akun</button>
    </form>

    <div class="mt-8 text-center text-sm text-slate-600">
        Sudah punya akun?
        <a href="{{ route('login') }}" class="font-bold text-brand-600 hover:text-brand-700 transition">Masuk →</a>
    </div>
</x-guest-layout>
