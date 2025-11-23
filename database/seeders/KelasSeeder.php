<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KelasSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('kelas')->insert([
            'nama_kelas' => 'MIPA 1',
            'jurusan_id' => 1,
            'guru_id' => 1,
        ]);
        DB::table('kelas')->insert([
            'nama_kelas' => 'MIPA 2',
            'jurusan_id' => 2,
            'guru_id' => 2,
        ]);
        // DB::table('kelas')->insert([
        //     'nama_kelas' => 'MIPA 3',
        //     'jurusan_id' => 3,
        //     'guru_id' => 3,
        // ]);
        // DB::table('kelas')->insert([
        //     'nama_kelas' => 'IPS 1',
        //     'jurusan_id' => 4,
        //     'guru_id' => 4,
        // ]);
        // DB::table('kelas')->insert([
        //     'nama_kelas' => 'IPS 2',
        //     'jurusan_id' => 5,
        //     'guru_id' => 5,
        // ]);
        // DB::table('kelas')->insert([
        //     'nama_kelas' => 'IPS 3',
        //     'jurusan_id' => 6,
        //     'guru_id' => 6,
        // ]);
    }
}
