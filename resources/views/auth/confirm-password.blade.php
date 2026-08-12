<x-layouts.app :seo="seo_meta('Konfirmasi Password')">
    <section class="container py-16">
        <div class="max-w-md mx-auto">
            <div class="card p-8 sm:p-10">
                <div class="text-center mb-8">
                    <div class="w-16 h-16 mx-auto rounded-2xl bg-brand-50 text-brand-700 flex items-center justify-center text-3xl">🔐</div>
                    <h1 class="mt-4 text-2xl font-extrabold text-ink-900 tracking-tight">Konfirmasi Password</h1>
                    <p class="mt-2 text-sm text-slate-600">Ini adalah area aman aplikasi. Silakan konfirmasi password Anda.</p>
                </div>
                <form method="POST" action="{{ route('password.confirm') }}" class="space-y-5">
                    @csrf
                    <x-input label="Password" type="password" name="password" required autofocus autocomplete="current-password" />
                    <button type="submit" class="btn-primary w-full !py-3.5 text-base">Konfirmasi</button>
                </form>
                <a href="{{ route('password.request') }}" class="block text-center mt-6 text-sm font-semibold text-brand-600 hover:text-brand-700 transition">
                    Lupa password?
                </a>
            </div>
        </div>
    </section>
</x-layouts.app>
