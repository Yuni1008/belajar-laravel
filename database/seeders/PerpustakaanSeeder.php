<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Book;
use App\Models\Loan;

class PerpustakaanSeeder extends Seeder
{
    public function run(): void
    {
        // =====================================
        // 1. DATA AKUN PENGGUNA
        // =====================================

        $pustakawan = User::updateOrCreate(
            ['email' => 'pustakawan@perpus.test'],
            [
                'name' => 'Admin Perpustakaan',
                'password' => 'Perpus123!',
                'role' => 'pustakawan',
            ]
        );

        $andi = User::updateOrCreate(
            ['email' => 'andi@kampus.test'],
            [
                'name' => 'Andi Saputra',
                'password' => 'Perpus123!',
                'role' => 'anggota',
            ]
        );

        $siti = User::updateOrCreate(
            ['email' => 'siti@kampus.test'],
            [
                'name' => 'Siti Rahma',
                'password' => 'Perpus123!',
                'role' => 'anggota',
            ]
        );

        $budi = User::updateOrCreate(
            ['email' => 'budi@kampus.test'],
            [
                'name' => 'Budi Santoso',
                'password' => 'Perpus123!',
                'role' => 'anggota',
            ]
        );

        $rina = User::updateOrCreate(
            ['email' => 'rina@kampus.test'],
            [
                'name' => 'Rina Amelia',
                'password' => 'Perpus123!',
                'role' => 'anggota',
            ]
        );


        // =====================================
        // 2. DATA BUKU PERPUSTAKAAN
        // =====================================

        $daftarBuku = [
            [
                'kode_buku' => 'BK001',
                'judul' => 'Laskar Pelangi',
                'penulis' => 'Andrea Hirata',
                'penerbit' => 'Bentang Pustaka',
                'tahun_terbit' => 2005,
                'kategori' => 'Novel',
                'stok' => 4,
            ],
            [
                'kode_buku' => 'BK002',
                'judul' => 'Bumi Manusia',
                'penulis' => 'Pramoedya Ananta Toer',
                'penerbit' => 'Hasta Mitra',
                'tahun_terbit' => 1980,
                'kategori' => 'Novel',
                'stok' => 4,
            ],
            [
                'kode_buku' => 'BK003',
                'judul' => 'Pemrograman Web dengan PHP',
                'penulis' => 'Abdul Kadir',
                'penerbit' => 'Andi',
                'tahun_terbit' => 2013,
                'kategori' => 'Teknologi',
                'stok' => 5,
            ],
            [
                'kode_buku' => 'BK004',
                'judul' => 'Dasar-Dasar Basis Data',
                'penulis' => 'Fathansyah',
                'penerbit' => 'Informatika',
                'tahun_terbit' => 2018,
                'kategori' => 'Teknologi',
                'stok' => 3,
            ],
            [
                'kode_buku' => 'BK005',
                'judul' => 'Algoritma dan Pemrograman',
                'penulis' => 'Rinaldi Munir',
                'penerbit' => 'Informatika',
                'tahun_terbit' => 2016,
                'kategori' => 'Pendidikan',
                'stok' => 5,
            ],
            [
                'kode_buku' => 'BK006',
                'judul' => 'Pengantar Sistem Informasi',
                'penulis' => 'Tata Sutabri',
                'penerbit' => 'Andi',
                'tahun_terbit' => 2012,
                'kategori' => 'Teknologi',
                'stok' => 3,
            ],
            [
                'kode_buku' => 'BK007',
                'judul' => 'Matematika Diskrit',
                'penulis' => 'Rinaldi Munir',
                'penerbit' => 'Informatika',
                'tahun_terbit' => 2010,
                'kategori' => 'Pendidikan',
                'stok' => 3,
            ],
            [
                'kode_buku' => 'BK008',
                'judul' => 'Negeri 5 Menara',
                'penulis' => 'Ahmad Fuadi',
                'penerbit' => 'Gramedia',
                'tahun_terbit' => 2009,
                'kategori' => 'Novel',
                'stok' => 4,
            ],
            [
                'kode_buku' => 'BK009',
                'judul' => 'Filosofi Teras',
                'penulis' => 'Henry Manampiring',
                'penerbit' => 'Kompas',
                'tahun_terbit' => 2018,
                'kategori' => 'Pengembangan Diri',
                'stok' => 5,
            ],
            [
                'kode_buku' => 'BK010',
                'judul' => 'Atomic Habits',
                'penulis' => 'James Clear',
                'penerbit' => 'Gramedia',
                'tahun_terbit' => 2019,
                'kategori' => 'Pengembangan Diri',
                'stok' => 4,
            ],
        ];

        foreach ($daftarBuku as $data) {
            Book::updateOrCreate(
                ['kode_buku' => $data['kode_buku']],
                $data
            );
        }


        // =====================================
        // 3. DATA TRANSAKSI PEMINJAMAN
        // =====================================

        $bk001 = Book::where('kode_buku', 'BK001')->first();
        $bk003 = Book::where('kode_buku', 'BK003')->first();
        $bk004 = Book::where('kode_buku', 'BK004')->first();
        $bk006 = Book::where('kode_buku', 'BK006')->first();

        $daftarPeminjaman = [
            [
                'user_id' => $andi->id,
                'book_id' => $bk001->id,
                'tanggal_pinjam' => '2026-11-25',
                'tanggal_jatuh_tempo' => '2026-12-02',
                'tanggal_kembali' => null,
                'status' => 'dipinjam',
            ],
            [
                'user_id' => $siti->id,
                'book_id' => $bk003->id,
                'tanggal_pinjam' => '2026-11-26',
                'tanggal_jatuh_tempo' => '2026-12-03',
                'tanggal_kembali' => null,
                'status' => 'dipinjam',
            ],
            [
                'user_id' => $budi->id,
                'book_id' => $bk004->id,
                'tanggal_pinjam' => '2026-11-18',
                'tanggal_jatuh_tempo' => '2026-11-25',
                'tanggal_kembali' => '2026-11-22',
                'status' => 'dikembalikan',
            ],
            [
                'user_id' => $rina->id,
                'book_id' => $bk006->id,
                'tanggal_pinjam' => '2026-11-27',
                'tanggal_jatuh_tempo' => '2026-12-04',
                'tanggal_kembali' => null,
                'status' => 'dipinjam',
            ],
        ];

        foreach ($daftarPeminjaman as $data) {
            Loan::firstOrCreate(
                [
                    'user_id' => $data['user_id'],
                    'book_id' => $data['book_id'],
                    'tanggal_pinjam' => $data['tanggal_pinjam'],
                ],
                $data
            );
        }
    }
}
