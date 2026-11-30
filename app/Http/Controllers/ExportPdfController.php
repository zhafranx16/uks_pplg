<?php

namespace App\Http\Controllers;

use App\Models\Kunjungan;
use App\Models\Obat;
use App\Models\Siswa;
use Barryvdh\DomPDF\Facade\Pdf;

class ExportPdfController extends Controller
{
    public function siswas()
    {
        $data = Siswa::orderBy('nama')->get();

        $pdf = Pdf::loadView('exports.siswas', ['siswas' => $data])
            ->setPaper('a4', 'portrait');

        return $pdf->download('data-siswa-uks.pdf');
    }

    public function obats()
    {
        $data = Obat::orderBy('nama_obat')->get();

        $pdf = Pdf::loadView('exports.obats', ['obats' => $data])
            ->setPaper('a4', 'landscape');

        return $pdf->download('data-obat-uks.pdf');
    }

    public function kunjungans()
    {
        $data = Kunjungan::with(['siswa', 'obat'])
            ->latest('tanggal_kunjungan')
            ->get();

        $pdf = Pdf::loadView('exports.kunjungans', ['kunjungans' => $data])
            ->setPaper('a4', 'landscape');

        return $pdf->download('riwayat-kunjungan-uks.pdf');
    }
}
