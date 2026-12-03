<?php

namespace App\Models;

class Laboratorium
{
    // Data laboratorium
    private static $data_lab = [
        [
            'kode_lab' => 'LAB01',
            'nama_lab' => 'Lab Pemrograman Dasar',
            'penanggung_jawab' => 'Bapak Andi Pratama, S.Kom.',
            'kapasitas_pc' => 30,
            'status' => 'Tersedia',
            'fasilitas' => '30 unit PC, proyektor, papan tulis, dan jaringan internet'
        ],
        [
            'kode_lab' => 'LAB02',
            'nama_lab' => 'Lab Jaringan Komputer',
            'penanggung_jawab' => 'Ibu Siti Rahmawati, S.Kom.',
            'kapasitas_pc' => 25,
            'status' => 'Sedang Maintenance',
            'fasilitas' => '25 unit PC, router, switch, kabel LAN, dan access point'
        ],
        [
            'kode_lab' => 'LAB03',
            'nama_lab' => 'Lab Multimedia',
            'penanggung_jawab' => 'Bapak Budi Santoso, M.Kom.',
            'kapasitas_pc' => 35,
            'status' => 'Tersedia',
            'fasilitas' => '35 unit PC, kamera, speaker, headset, dan proyektor'
        ],
        [
            'kode_lab' => 'LAB04',
            'nama_lab' => 'Lab Basis Data',
            'penanggung_jawab' => 'Ibu Rina Wijaya, S.Kom.',
            'kapasitas_pc' => 30,
            'status' => 'Tersedia',
            'fasilitas' => '30 unit PC, server database, proyektor, dan jaringan internet'
        ],
        [
            'kode_lab' => 'LAB05',
            'nama_lab' => 'Lab Sistem Operasi',
            'penanggung_jawab' => 'Bapak Dimas Saputra, S.Kom.',
            'kapasitas_pc' => 25,
            'status' => 'Sedang Maintenance',
            'fasilitas' => '25 unit PC, server, perangkat jaringan, dan proyektor'
        ],
    ];

    // Fungsi mengambil seluruh data laboratorium
    public static function ambilSemuaLab()
    {
        return self::$data_lab;
    }

    // Fungsi mencari laboratorium berdasarkan kode
    public static function cariKodeLab($kode)
    {
        foreach (self::$data_lab as $lab) {
            if (strtoupper($lab['kode_lab']) === strtoupper($kode)) {
                return $lab;
            }
        }

        return null;
    }

    // Fungsi memfilter laboratorium berdasarkan status
    public static function filterBerdasarkanStatus($status)
    {
        $hasil = [];

        foreach (self::$data_lab as $lab) {
            if ($lab['status'] === $status) {
                $hasil[] = $lab;
            }
        }

        return $hasil;
    }
}
