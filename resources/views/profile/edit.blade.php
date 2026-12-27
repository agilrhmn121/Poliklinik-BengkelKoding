<x-layout.app title="Profil dan Ganti Password">
    <div class="mx-auto max-w-2xl">
        <div class="mb-6">
            <p class="text-sm font-semibold uppercase tracking-wider text-indigo-600">Profil {{ ucfirst(auth()->user()->role) }}</p>
            <h1 class="mt-1 text-2xl font-bold text-slate-900">Ganti Password</h1>
            <p class="mt-2 text-sm text-slate-500">Perbarui password akun Anda secara berkala.</p>
        </div>
        @if(session('message'))<div class="mb-5 rounded-lg bg-emerald-50 p-4 text-sm text-emerald-700">{{ session('message') }}</div>@endif
        @if($errors->any())<div class="mb-5 rounded-lg bg-red-50 p-4 text-sm text-red-700">{{ $errors->first() }}</div>@endif
        <form method="POST" action="{{ route('profile.password.update') }}" class="space-y-5 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            @csrf @method('PUT')
            <div><label for="current_password" class="mb-1 block text-sm font-semibold text-slate-700">Password saat ini</label><input id="current_password" name="current_password" type="password" required autocomplete="current-password" class="w-full rounded-lg border border-slate-300 px-3 py-2.5"></div>
            <div><label for="password" class="mb-1 block text-sm font-semibold text-slate-700">Password baru</label><input id="password" name="password" type="password" required autocomplete="new-password" class="w-full rounded-lg border border-slate-300 px-3 py-2.5"><p class="mt-1 text-xs text-slate-500">Minimal 8 karakter.</p></div>
            <div><label for="password_confirmation" class="mb-1 block text-sm font-semibold text-slate-700">Konfirmasi password baru</label><input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password" class="w-full rounded-lg border border-slate-300 px-3 py-2.5"></div>
            <button type="submit" class="rounded-lg bg-indigo-700 px-5 py-2.5 text-sm font-semibold text-white hover:bg-indigo-800">Simpan Password</button>
        </form>
    </div>
</x-layout.app>
