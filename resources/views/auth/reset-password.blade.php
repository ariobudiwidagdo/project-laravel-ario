<x-guest-layout :title="'Reset Password'">
    <div class="mb-6 text-center sm:text-left">
        <h1 class="text-2xl sm:text-3xl font-extrabold text-ink-900 tracking-tight">Buat Password Baru</h1>
        <p class="mt-2 text-sm text-slate-600">Masukkan password baru untuk akun Anda.</p>
    </div>

    <form method="POST" action="{{ route('password.store') }}" class="space-y-5">
        @csrf
        <input type="hidden" name="token" value="{{ $request->route('token') }}">
        <x-input label="Email" type="email" name="email" :value="old('email', $request->email)" required readonly autofocus />
        <x-input label="Password Baru" type="password" name="password" required autocomplete="new-password" />
        <x-input label="Konfirmasi Password" type="password" name="password_confirmation" required autocomplete="new-password" />
        <button type="submit" class="btn-primary w-full !py-3.5 text-base">Reset Password</button>
    </form>
</x-guest-layout>
