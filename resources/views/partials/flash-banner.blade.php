@php
    $bannerType = session('flash.bannerStyle', session('status') ? 'success' : null);
    $bannerMessage = session('flash.banner', session('status') ? match (session('status')) {
        'profile-updated' => 'Profil berhasil diperbarui!',
        'password-updated' => 'Password berhasil diperbarui!',
        'verification-link-sent' => 'Tautan verifikasi email sudah dikirim!',
        default => session('status'),
    } : null);
@endphp

@if($bannerMessage && $bannerType)
    <div
        data-flash-banner
        x-data
        x-transition:leave="transition-all duration-300"
        class="fixed top-4 left-1/2 -translate-x-1/2 z-[90] w-[calc(100%-2rem)] max-w-xl"
    >
        <div class="rounded-3xl glass shadow-nusalocal-card px-5 py-4 flex items-center gap-4 ring-1 border-l-4 {{ $bannerType === 'danger' ? 'ring-rose-200 border-rose-500' : 'ring-brand-200 border-brand-500' }}">
            <div class="flex-shrink-0 w-11 h-11 rounded-2xl flex items-center justify-center text-xl shadow-sm
                {{ $bannerType === 'danger' ? 'bg-rose-100 text-rose-600 ring-1 ring-rose-200' : 'bg-nusalocal-gradient text-white shadow-nusalocal-card' }}
            ">
                {{ $bannerType === 'danger' ? '⚠️' : '✨' }}
            </div>
            <div class="flex-1">
                <p class="font-bold text-ink-900 text-sm">{{ $bannerMessage }}</p>
            </div>
            <button
                x-on:click="$root.remove()"
                class="w-9 h-9 rounded-xl hover:bg-ink-100 text-ink-500 hover:text-ink-700 transition flex items-center justify-center"
            >
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.4"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
    </div>
@endif
