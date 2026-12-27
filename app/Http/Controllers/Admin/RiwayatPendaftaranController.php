<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DaftarPoli;

class RiwayatPendaftaranController extends Controller
{
    public function index()
    {
        $pendaftaran = DaftarPoli::with([
            'dokter.poli',
            'jadwal',
            'periksa',
        ])->orderByDesc('id')->get();

        return view('admin.riwayat-pendaftaran.index', compact('pendaftaran'));
    }

    public function show(string $id)
    {
        $pendaftaran = DaftarPoli::with([
            'dokter.poli',
            'jadwal',
            'periksa.detailPeriksa.obat',
        ])->findOrFail($id);

        abort_unless($pendaftaran->periksa, 404);

        return view('admin.riwayat-pendaftaran.show', compact('pendaftaran'));
    }
}
