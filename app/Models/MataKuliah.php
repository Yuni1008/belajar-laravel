<?php

namespace App\Models;

class MataKuliah
{
    //Data sumber mata kuliah disimpan dalam Model
    private static $daftar_matkul=[
        [
            'kode' ='IF201',
            'nama' ='Pemrograman Web lanjut',
            'sks' => 4,
        ]
    ]
}

class MataKuliah extends Model
{
    //
}
