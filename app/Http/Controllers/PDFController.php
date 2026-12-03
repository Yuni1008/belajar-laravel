<?php

namespace App\Http\Controllers;

use Barryvdh\DomPDF\Facade\Pdf;

class PDFController extends Controller
{
    public function cetakPdf()
    {
        $data = ['judul' => 'Laporan Bulanan'];

        $pdf = Pdf::loadView('laporan_pdf', $data)
                    ->setPaper('a4', 'portrait');

        // Pilihan 1: Langsung unduh file
        return $pdf->download('laporan-bulanan.pdf');

        // Pilihan 2: Tampilkan preview di tab browser
        // return $pdf->stream('laporan-bulanan.pdf');
    }
}