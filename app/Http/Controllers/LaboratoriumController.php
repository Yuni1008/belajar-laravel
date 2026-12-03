<?php

namespace App\Http\Controllers;

use App\Models\Laboratorium;

class LaboratoriumController extends Controller
{
    // Fungsi menampilkan seluruh data laboratorium
    public function index()
    {
        // Mengambil semua data dari Model
        $daftar_lab = Laboratorium::ambilSemuaLab();

        // Menghitung total seluruh kapasitas PC
        $total_pc = 0;

        foreach ($daftar_lab as $lab) {
            $total_pc += $lab['kapasitas_pc'];
        }

        // Mengirim data ke View
        return view('lab_index', [
            'judul_halaman' => 'Direktori Laboratorium Komputer',
            'daftar_lab' => $daftar_lab,
            'total_pc' => $total_pc
        ]);
    }

    // Fungsi menampilkan detail laboratorium
    public function detail($kode)
    {
        // Mencari data berdasarkan kode laboratorium
        $lab = Laboratorium::cariKodeLab($kode);

        // Jika data tidak ditemukan, tampilkan error 404
        if (!$lab) {
            abort(404, 'Data laboratorium tidak ditemukan.');
        }

        // Mengirim data ke View detail
        return view('lab_detail', [
            'lab' => $lab
        ]);
    }

    // Fungsi memfilter laboratorium berdasarkan status
    public function statusLab($status = 'Tersedia')
    {
        // Mengambil data berdasarkan status
        $daftar_lab = Laboratorium::filterBerdasarkanStatus($status);

        // Menghitung total PC berdasarkan hasil filter
        $total_pc = 0;

        foreach ($daftar_lab as $lab) {
            $total_pc += $lab['kapasitas_pc'];
        }

        // Mengirim data hasil filter ke View
        return view('lab_index', [
            'judul_halaman' => 'Laboratorium: ' . $status,
            'daftar_lab' => $daftar_lab,
            'total_pc' => $total_pc
        ]);
    }
}

