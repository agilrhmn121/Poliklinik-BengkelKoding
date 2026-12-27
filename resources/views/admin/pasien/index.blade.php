<x-layout.app title="Manajemen Pasien">
    <div class="mx-auto max-w-6xl">
        <div class="mb-6 flex flex-wrap items-center justify-between gap-4"><div><h1 class="text-2xl font-bold text-slate-900">Manajemen Pasien</h1><p class="mt-1 text-sm text-slate-500">Kelola data pasien yang terdaftar.</p></div><div class="flex flex-wrap gap-2"><a href="{{ route('admin.export', ['type' => 'pasien', 'format' => 'excel']) }}" class="rounded-lg bg-indigo-700 px-3 py-2 text-sm font-semibold text-white transition hover:bg-indigo-800">Export Excel</a><a href="{{ route('admin.export', ['type' => 'pasien', 'format' => 'pdf']) }}" class="rounded-lg border border-blue-200 bg-blue-100 px-3 py-2 text-sm font-semibold text-blue-800 transition hover:bg-blue-200">Export PDF</a><a href="{{ route('pasien.create') }}" class="rounded-xl bg-indigo-700 px-4 py-3 text-sm font-semibold text-white hover:bg-indigo-800">Tambah Pasien</a></div></div>
        @if(session('message'))<div class="mb-5 rounded-xl bg-emerald-50 p-4 text-sm text-emerald-700">{{ session('message') }}</div>@endif
        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="overflow-x-auto">
                <table class="w-full min-w-max text-left text-sm">
                    <thead class="bg-slate-50 text-xs uppercase tracking-wider text-slate-500">
                        <tr>
                            <th class="px-6 py-4">No</th>
                            <th class="px-6 py-4">Nama Pasien</th>
                            <th class="px-6 py-4">Alamat</th>
                            <th class="px-6 py-4">No. KTP</th>
                            <th class="px-6 py-4">No. HP</th>
                            <th class="px-6 py-4">No. RM</th>
                            <th class="px-6 py-4">Poli</th>
                            <th class="px-6 py-4">Email</th>
                            <th class="px-6 py-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($pasiens as $pasien)
                            <tr class="hover:bg-slate-50">
                                <td class="px-6 py-4 text-slate-500">{{ $loop->iteration }}</td>
                                <td class="px-6 py-4 font-semibold text-slate-900">{{ $pasien->nama }}</td>
                                <td class="max-w-xs px-6 py-4 text-slate-600">{{ $pasien->alamat }}</td>
                                <td class="px-6 py-4 font-mono text-xs text-slate-600">{{ $pasien->no_ktp }}</td>
                                <td class="px-6 py-4 text-slate-600">{{ $pasien->no_hp }}</td>
                                <td class="px-6 py-4 font-mono text-xs text-slate-600">{{ $pasien->no_rm }}</td>
                                <td class="px-6 py-4 text-slate-600">{{ $pasien->poli?->nama_poli ?? '-' }}</td>
                                <td class="px-6 py-4 text-slate-600">{{ $pasien->email }}</td>
                                <td class="px-6 py-4">
                                    <div class="flex justify-end gap-2 whitespace-nowrap">
                                        <a href="{{ route('pasien.edit', $pasien) }}" class="inline-flex items-center rounded-lg bg-orange-100 px-3 py-2 text-xs font-semibold text-orange-700 hover:bg-orange-200">Edit</a>
                                        <form method="POST" action="{{ route('pasien.destroy', $pasien) }}" onsubmit="return confirm('Hapus pasien ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="inline-flex items-center rounded-lg bg-red-100 px-3 py-2 text-xs font-semibold text-red-700 hover:bg-red-200">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="9" class="px-6 py-10 text-center text-slate-500">Belum ada data pasien.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-layout.app>
