<x-dropdown align="right" width="56">
    <x-slot name="trigger">
        <button class="flex items-center gap-2.5 px-2.5 py-2 rounded-xl hover:bg-slate-100 transition">
            <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-brand-500 to-teal-500 flex items-center justify-center text-white font-bold text-sm">
                {{ auth()->user()->name ? mb_substr(auth()->user()->name, 0, 1) : 'U' }}
            </div>
            <div class="hidden md:block text-left">
                <div class="text-sm font-semibold text-slate-800 leading-none">{{ auth()->user()->name }}</div>
                <div class="text-[11px] text-slate-500 mt-0.5">{{ auth()->user()->email }}</div>
            </div>
            <svg class="w-4 h-4 text-slate-400 hidden md:block" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
        </button>
    </x-slot>

    <x-slot name="content">
        <div class="px-4 py-3 border-b border-slate-100">
            <div class="font-semibold text-slate-900 text-sm">{{ auth()->user()->name }}</div>
            <div class="text-xs text-slate-500 mt-0.5">{{ auth()->user()->email }}</div>
            <div class="mt-1">
                @php
                    $badge = match(auth()->user()->role) {
                        'admin' => '<span class="badge bg-red-100 text-red-700">Admin</span>',
                        'editor' => '<span class="badge bg-amber-100 text-amber-700">Editor</span>',
                        default => '<span class="badge bg-slate-100 text-slate-700">User</span>',
                    };
                @endphp
                {!! $badge !!}
            </div>
        </div>
        @if(auth()->user()->isAdminOrEditor() && !request()->routeIs('admin.*'))
            <x-dropdown-link :href="route('admin.dashboard')">⚙️ Panel Admin</x-dropdown-link>
        @elseif(request()->routeIs('admin.*'))
            <x-dropdown-link :href="route('dashboard')">🏠 Dashboard User</x-dropdown-link>
        @endif
        <x-dropdown-link :href="route('profile.edit')">👤 Pengaturan Profil</x-dropdown-link>
        <div class="border-t border-slate-100 my-1"></div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <x-dropdown-link :href="route('logout')"
                onclick="event.preventDefault(); this.closest('form').submit();"
                class="!text-red-600 hover:!bg-red-50 hover:!text-red-700"
            >
                🚪 Keluar
            </x-dropdown-link>
        </form>
    </x-slot>
</x-dropdown>
