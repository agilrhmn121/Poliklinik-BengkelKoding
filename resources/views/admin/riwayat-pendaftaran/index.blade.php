<x-layout.app title="Riwayat Pendaftaran Poli">
    <div class="space-y-6">
        <div>
            <p class="text-sm font-semibold uppercase tracking-wider text-indigo-600">Monitoring Admin</p>
            <h1 class="mt-1 text-2xl font-bold text-slate-900">Riwayat Pendaftaran Poli</h1>
            <p class="mt-2 text-sm text-slate-500">Daftar seluruh pendaftaran pasien, diurutkan dari data terbaru.</p>
        </div>

        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="overflow-x-auto">
                <table class="w-full min-w-[900px] text-left text-sm">
                    <thead class="bg-slate-50 text-xs uppercase tracking-wider text-slate-500">
                        <tr>
                            <th class="px-5 py-4">Pasien</th>
                            <th class="px-5 py-4">Poli</th>
                            <th class="px-5 py-4">Dokter</th>
                            <th class="px-5 py-4">Jadwal</th>
                            <th class="px-5 py-4">Antrean</th>
                            <th class="px-5 py-4">Status</th>
                            <th class="px-5 py-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($pendaftaran as $item)
                            @php($sudahDiperiksa = $item->periksa !== null)
                            <tr class="hover:bg-slate-50/70">
                                <td class="px-5 py-4">
                                    <p class="font-semibold text-slate-800">Pendaftaran #{{ $item->id }}</p>
                                    <p class="text-xs text-slate-500">Identitas pasien belum tersedia pada ERD</p>
                                </td>
                                <td class="px-5 py-4 text-slate-700">{{ $item->dokter?->poli?->nama_poli ?? '-' }}</td>
                                <td class="px-5 py-4 text-slate-700">{{ $item->dokter?->nama ?? '-' }}</td>
                                <td class="px-5 py-4 text-slate-700">
                                    <span class="font-semibold">{{ $item->jadwal?->hari ?? '-' }}</span>
                                    <span class="block text-xs text-slate-500">
                                        {{ $item->jadwal?->jam_mulai ? substr($item->jadwal->jam_mulai, 0, 5) : '--:--' }} -
                                        {{ $item->jadwal?->jam_selesai ? substr($item->jadwal->jam_selesai, 0, 5) : '--:--' }}
                                    </span>
                                </td>
                                <td class="px-5 py-4 font-bold text-slate-700">{{ $item->no_antrian }}</td>
                                <td class="px-5 py-4">
                                    @if ($sudahDiperiksa)
                                        <span class="text-sm font-semibold" style="color: #059669;">Selesai</span>
                                    @else
                                        <span class="text-sm font-semibold" style="color: #d97706;">Menunggu</span>
                                    @endif
                                </td>
                                <td class="px-5 py-4 text-right">
                                    @if ($sudahDiperiksa)
                                        <a href="{{ route('admin.riwayat-pendaftaran.show', $item->id) }}" class="btn btn-primary btn-sm">Detail</a>
                                    @else
                                        <span class="text-xs text-slate-400">Belum tersedia</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-5 py-12 text-center text-slate-500">Belum ada pendaftaran poli.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-layout.app>
