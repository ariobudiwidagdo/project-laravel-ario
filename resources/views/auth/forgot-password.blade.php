<x-guest-layout :title="'Lupa Password'">
    <div class="mb-6 text-center sm:text-left">
        <h1 class="text-2xl sm:text-3xl font-extrabold text-ink-900 tracking-tight">Reset Password 🔐</h1>
        <p class="mt-2 text-sm text-slate-600">Masukkan email Anda, kami akan kirim tautan reset password.</p>
    </div>

    @session('status')
        <div class="mb-6 p-4 rounded-xl bg-brand-50 text-brand-700 text-sm font-semibold border border-brand-100">
            {{ $value }}
        </div>
    @endsession

    <form method="POST" action="{{ route('password.email') }}" class="space-y-5">
        @csrf
        <x-input label="Email" type="email" name="email" :value="old('email')" required autofocus />
        <button type="submit" class="btn-primary w-full !py-3.5 text-base">Kirim Tautan Reset</button>
    </form>

    <div class="mt-8 text-center text-sm">
        <a href="{{ route('login') }}" class="font-bold text-brand-600 hover:text-brand-700 transition">← Kembali ke Masuk</a>
    </div>
</x-guest-layout>
