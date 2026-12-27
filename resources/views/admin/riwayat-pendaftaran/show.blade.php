<x-layout.app title="Detail Riwayat Pendaftaran">
    <div class="mx-auto max-w-4xl space-y-6">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <p class="text-sm font-semibold uppercase tracking-wider text-indigo-600">Detail Pendaftaran</p>
                <h1 class="mt-1 text-2xl font-bold text-slate-900">Hasil Pemeriksaan Pasien</h1>
            </div>
            <a href="{{ route('admin.riwayat-pendaftaran.index') }}" class="btn btn-ghost">Kembali</a>
        </div>

        <div class="grid gap-4 sm:grid-cols-2">
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Pendaftaran</p>
                <p class="mt-2 text-lg font-bold text-slate-900">#{{ $pendaftaran->id }}</p>
                <p class="text-sm text-slate-500">Nomor antrean: {{ $pendaftaran->no_antrian }}</p>
            </div>
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Poli & Dokter</p>
                <p class="mt-2 text-lg font-bold text-slate-900">{{ $pendaftaran->dokter?->poli?->nama_poli ?? '-' }}</p>
                <p class="text-sm text-slate-500">Dr. {{ $pendaftaran->dokter?->nama ?? '-' }}</p>
            </div>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <div class="grid gap-4 sm:grid-cols-3">
                <div><p class="text-xs text-slate-400">Jadwal</p><p class="mt-1 font-semibold text-slate-800">{{ $pendaftaran->jadwal?->hari ?? '-' }} · {{ $pendaftaran->jadwal?->jam_mulai ? substr($pendaftaran->jadwal->jam_mulai, 0, 5) : '--:--' }} - {{ $pendaftaran->jadwal?->jam_selesai ? substr($pendaftaran->jadwal->jam_selesai, 0, 5) : '--:--' }}</p></div>
                <div><p class="text-xs text-slate-400">Nomor antrean</p><p class="mt-1 font-semibold text-slate-800">{{ $pendaftaran->no_antrian }}</p></div>
                <div><p class="text-xs text-slate-400">Waktu pemeriksaan</p><p class="mt-1 font-semibold text-slate-800">{{ $pendaftaran->periksa->tgl_periksa?->format('d/m/Y H:i') ?? '-' }}</p></div>
            </div>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="text-lg font-bold text-slate-900">Catatan Dokter</h2>
            <p class="mt-3 whitespace-pre-line text-slate-600">{{ $pendaftaran->periksa->catatan ?: 'Tidak ada catatan.' }}</p>
        </div>

        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="flex items-center justify-between border-b border-slate-200 px-6 py-4">
                <h2 class="text-lg font-bold text-slate-900">Obat yang Diberikan</h2>
                <span class="font-bold text-indigo-700">Rp {{ number_format($pendaftaran->periksa->biaya_periksa, 0, ',', '.') }}</span>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-slate-50 text-xs uppercase tracking-wider text-slate-500"><tr><th class="px-6 py-3">Nama Obat</th><th class="px-6 py-3">Kemasan</th><th class="px-6 py-3 text-right">Harga</th></tr></thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($pendaftaran->periksa->detailPeriksa as $detail)
                            <tr><td class="px-6 py-3 font-semibold text-slate-700">{{ $detail->obat?->nama_obat ?? '-' }}</td><td class="px-6 py-3 text-slate-500">{{ $detail->obat?->kemasan ?? '-' }}</td><td class="px-6 py-3 text-right text-slate-700">Rp {{ number_format($detail->obat?->harga ?? 0, 0, ',', '.') }}</td></tr>
                        @empty
                            <tr><td colspan="3" class="px-6 py-8 text-center text-slate-500">Tidak ada obat yang diberikan.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-layout.app>
