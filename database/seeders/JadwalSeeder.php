<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class JadwalSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('jadwals')->insert([
            'kelas_id' => 1,
            'mapel_id' => 1,
            'hari' => 'Senin',
            'dari_jam' => '07:00:00',
            'sampai_jam' => '08:00:00',
        ]);

        DB::table('jadwals')->insert([
            'kelas_id' => 1,
            'mapel_id' => 2,
            'hari' => 'Senin',
            'dari_jam' => '08:00:00',
            'sampai_jam' => '09:00:00',
        ]);

        // DB::table('jadwals')->insert([
        //     'kelas_id' => 3,
        //     'mapel_id' => 3,
        //     'hari' => 'Rabu',
        //     'dari_jam' => '07:00:00',
        //     'sampai_jam' => '08:00:00',
        // ]);

        // DB::table('jadwals')->insert([
        //     'kelas_id' => 4,
        //     'mapel_id' => 4,
        //     'hari' => 'Kamis',
        //     'dari_jam' => '07:00:00',
        //     'sampai_jam' => '08:00:00',
        // ]);

        // DB::table('jadwals')->insert([
        //     'kelas_id' => 5,
        //     'mapel_id' => 5,
        //     'hari' => 'Jumat',
        //     'dari_jam' => '07:00:00',
        //     'sampai_jam' => '08:00:00',
        // ]);

        // DB::table('jadwals')->insert([
        //     'kelas_id' => 6,
        //     'mapel_id' => 6,
        //     'hari' => 'Sabtu',
        //     'dari_jam' => '07:00:00',
        //     'sampai_jam' => '08:00:00',
        // ]);
    }
}
