<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MapelSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Daftar mapel yang ingin dimasukkan
        $mapels = [
            'Bahasa Indonesia',
            'Bahasa Inggris',
            'Matematika',
            'Fisika',
            'Kimia',
            'Biologi',
            'Ekonomi',
            'Sosiologi',
            'Geografi',
            'Pendidikan Agama dan Budi Pekerti',
            'Pendidikan Pancasila',
            'PJOK',
            'Sejarah Indonesia',
            'Seni Budaya',
        ];

        // Ambil semua id jurusan dari tabel jurusans
        $jurusanIds = DB::table('jurusans')->pluck('id')->toArray();

        // Bangun data insert: setiap mapel untuk setiap jurusan
        $inserts = [];
        foreach ($jurusanIds as $jurusanId) {
            foreach ($mapels as $nama) {
                $inserts[] = [
                    'nama_mapel' => $nama,
                    'jurusan_id' => $jurusanId,
                ];
            }
        }

        // Masukkan semua data sekaligus. Gunakan insertOrIgnore agar tidak error bila sudah ada.
        if (!empty($inserts)) {
            DB::table('mapels')->insertOrIgnore($inserts);
        }
    }
}
