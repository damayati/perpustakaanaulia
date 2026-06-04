<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class Seederaulia extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // USER
        DB::table('user')->insert([
            [
                'nama' => 'Administrator',
                'username' => 'admin',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
            ],
            [
                'nama' => 'Petugas Perpustakaan',
                'username' => 'petugas',
                'password' => Hash::make('petugas123'),
                'role' => 'petugas',
            ]
        ]);

        // RAK
        DB::table('rak')->insert([
            [
                'koderak' => 'RK01',
                'namarak' => 'Rak Informatika',
                'lokasi' => 'Lantai 1',
            ],
            [
                'koderak' => 'RK02',
                'namarak' => 'Rak Novel',
                'lokasi' => 'Lantai 2',
            ]
        ]);

        // KATEGORI
        DB::table('kategori')->insert([
            [
                'namakategori' => 'Teknologi',
                'deskripsi' => 'Buku komputer dan teknologi',
            ],
            [
                'namakategori' => 'Novel',
                'deskripsi' => 'Buku cerita dan sastra',
            ]
        ]);

        // PENERBIT
        DB::table('penerbit')->insert([
            [
                'namapenerbit' => 'Gramedia',
                'alamat' => 'Jakarta',
                'telepon' => '081234567890',
            ],
            [
                'namapenerbit' => 'Erlangga',
                'alamat' => 'Bandung',
                'telepon' => '082345678901',
            ]
        ]);

        // BUKU
        DB::table('buku')->insert([
            [
                'kodebuku' => 'BK001',
                'judul' => 'Belajar Laravel',
                'penulis' => 'Muhammad Aulia',
                'kategoriid' => 1,
                'penerbitid' => 1,
                'rakid' => 1,
                'tahunterbit' => 2024,
                'stok' => 10,
            ],
            [
                'kodebuku' => 'BK002',
                'judul' => 'Pemrograman PHP',
                'penulis' => 'Budi Santoso',
                'kategoriid' => 1,
                'penerbitid' => 2,
                'rakid' => 1,
                'tahunterbit' => 2023,
                'stok' => 5,
            ]
        ]);

// PEMINJAM
DB::table('peminjam')->insert([
    [
        'nama' => 'Aulia damayati',
        'username' => 'aulia',
        'password' => Hash::make('123'),
        'jurusan' => 'Teknik Informatika',
        'alamat' => 'Aceh',
        'telepon' => '081111111111',
    ],
    [
        'nama' => 'Siti Rahma',
        'username' => 'siti',
        'password' => Hash::make('123'),
        'jurusan' => 'Sistem Informasi',
        'alamat' => 'Banda Aceh',
        'telepon' => '082222222222',
    ]
]);
        // PEMINJAMAN
        DB::table('peminjaman')->insert([
            [
                'peminjamid' => 1,
                'bukuid' => 1,
                'tanggalpinjam' => now(),
                'tanggalkembali' => now()->addDays(7),
                'status' => 'dipinjam',
            ]
        ]);

        // PENGEMBALIAN
        DB::table('pengembalian')->insert([
            [
                'peminjamanid' => 1,
                'tanggaldikembalikan' => now(),
                'terlambat' => 2,
            ]
        ]);

        // DENDA
        DB::table('denda')->insert([
            [
                'pengembalianid' => 1,
                'jumlahdenda' => 10000,
                'status' => 'belumbayar',
            ]
        ]);

        // SURAT BEBAS PUSTAKA
        DB::table('suratbebaspustaka')->insert([
            [
                'peminjamid' => 1,
                'tanggalsurat' => now(),
                'status' => 'selesai',
                'keterangan' => 'Tidak memiliki tanggungan buku',
            ]
        ]);
    }
}