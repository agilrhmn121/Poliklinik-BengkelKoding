<?php

namespace App\Http\Controllers\Admin;

use App\Exports\TableExport;
use App\Http\Controllers\Controller;
use App\Models\Obat;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;

class ExportController extends Controller
{
    public function download(string $type, string $format)
    {
        abort_unless(in_array($type, ['dokter', 'pasien', 'obat'], true), 404);
        abort_unless(in_array($format, ['excel', 'pdf'], true), 404);

        [$title, $headings, $rows] = $this->data($type);
        $filename = $type . '-' . now()->format('Ymd-His');

        if ($format === 'excel') {
            return Excel::download(new TableExport($headings, $rows), $filename . '.xlsx');
        }

        return Pdf::loadView('admin.exports.table', compact('title', 'headings', 'rows'))
            ->setPaper('a4', 'landscape')
            ->download($filename . '.pdf');
    }

    private function data(string $type): array
    {
        if ($type === 'dokter') {
            $users = User::where('role', 'dokter')->with('poli')->orderBy('nama')->get();
            $headings = ['Nama', 'Alamat', 'No. KTP', 'No. HP', 'Poli', 'Email'];
            $rows = $users->map(fn ($user) => [$user->nama, $user->alamat, $user->no_ktp, $user->no_hp, $user->poli?->nama_poli ?? '-', $user->email])->all();
            return ['Data Dokter', $headings, $rows];
        }

        if ($type === 'pasien') {
            $users = User::where('role', 'pasien')->with('poli')->orderBy('nama')->get();
            $headings = ['Nama', 'Alamat', 'No. KTP', 'No. HP', 'No. RM', 'Poli', 'Email'];
            $rows = $users->map(fn ($user) => [$user->nama, $user->alamat, $user->no_ktp, $user->no_hp, $user->no_rm, $user->poli?->nama_poli ?? '-', $user->email])->all();
            return ['Data Pasien', $headings, $rows];
        }

        $obats = Obat::orderBy('nama_obat')->get();
        $headings = ['Nama Obat', 'Kemasan', 'Harga'];
        $rows = $obats->map(fn ($obat) => [$obat->nama_obat, $obat->kemasan, $obat->harga])->all();

        return ['Data Obat', $headings, $rows];
    }
}
