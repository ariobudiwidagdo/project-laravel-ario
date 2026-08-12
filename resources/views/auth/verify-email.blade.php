<x-layouts.app :seo="seo_meta('Verifikasi Email')">
    <section class="container py-16">
        <div class="max-w-md mx-auto">
            <div class="card p-8 sm:p-10 text-center">
                <div class="w-16 h-16 mx-auto rounded-2xl bg-brand-50 text-brand-700 flex items-center justify-center text-3xl">📧</div>
                <h1 class="mt-4 text-2xl font-extrabold text-ink-900 tracking-tight">Verifikasi Alamat Email</h1>
                <p class="mt-3 text-sm text-slate-600">
                    Sebelum melanjutkan, silakan periksa email Anda untuk tautan verifikasi.
                    Jika tidak menerima email, kami dapat mengirim ulang.
                </p>

                @session('status')
                    <div class="mt-6 p-4 rounded-xl bg-brand-50 text-brand-700 text-sm font-semibold border border-brand-100">
                        Tautan verifikasi baru telah dikirim.
                    </div>
                @endsession

                <form method="POST" action="{{ route('verification.send') }}" class="mt-8 space-y-3">
                    @csrf
                    <button type="submit" class="btn-secondary w-full !py-3.5 text-base">Kirim Ulang Email Verifikasi</button>
                </form>

                <form method="POST" action="{{ route('logout') }}" class="mt-3">
                    @csrf
                    <button type="submit" class="text-sm font-semibold text-slate-600 hover:text-ink-900 transition">
                        Keluar dari akun
                    </button>
                </form>
            </div>
        </div>
    </section>
</x-layouts.app>
