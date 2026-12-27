<x-layout.app title="Manajemen Obat">
    <div class="mx-auto max-w-6xl">
        <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
            <div><h1 class="text-2xl font-bold text-slate-900">Manajemen Obat</h1><p class="mt-1 text-sm text-slate-500">Kelola daftar obat klinik.</p></div>
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('admin.export', ['type' => 'obat', 'format' => 'excel']) }}" class="rounded-lg bg-emerald-700 px-3 py-2 text-sm font-semibold text-white">Export Excel</a>
                <a href="{{ route('admin.export', ['type' => 'obat', 'format' => 'pdf']) }}" class="rounded-lg bg-rose-700 px-3 py-2 text-sm font-semibold text-white">Export PDF</a>
                <a href="{{ route('obat.create') }}" class="rounded-xl bg-indigo-700 px-4 py-3 text-sm font-semibold text-white hover:bg-indigo-800">Tambah Obat</a>
            </div>
        </div>
        @if(session('message'))<div class="mb-5 rounded-xl bg-emerald-50 p-4 text-sm text-emerald-700">{{ session('message') }}</div>@endif
        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm"><div class="overflow-x-auto"><table class="w-full text-left text-sm"><thead class="bg-slate-50 text-xs uppercase tracking-wider text-slate-500"><tr><th class="px-6 py-4">No</th><th class="px-6 py-4">Nama Obat</th><th class="px-6 py-4">Kemasan</th><th class="px-6 py-4">Harga</th><th class="px-6 py-4 text-right">Aksi</th></tr></thead><tbody class="divide-y divide-slate-100">
            @forelse($obats as $obat)<tr class="hover:bg-slate-50"><td class="px-6 py-4 text-slate-500">{{ $loop->iteration }}</td><td class="px-6 py-4 font-semibold text-slate-900">{{ $obat->nama_obat }}</td><td class="px-6 py-4 text-slate-600">{{ $obat->kemasan }}</td><td class="px-6 py-4 text-slate-600">Rp {{ number_format($obat->harga, 0, ',', '.') }}</td><td class="px-6 py-4"><div class="flex justify-end gap-2 whitespace-nowrap"><a href="{{ route('obat.edit', $obat) }}" class="inline-flex rounded-lg bg-orange-100 px-3 py-2 text-xs font-semibold text-orange-700 hover:bg-orange-200">Edit</a><form method="POST" action="{{ route('obat.destroy', $obat) }}" onsubmit="return confirm('Hapus obat ini?')">@csrf @method('DELETE')<button type="submit" class="inline-flex rounded-lg bg-red-100 px-3 py-2 text-xs font-semibold text-red-700 hover:bg-red-200">Hapus</button></form></div></td></tr>@empty<tr><td colspan="5" class="px-6 py-10 text-center text-slate-500">Belum ada data obat.</td></tr>@endforelse
        </tbody></table></div></div>
    </div>
</x-layout.app>
