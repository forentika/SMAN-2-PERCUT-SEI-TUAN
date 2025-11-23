<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SiswaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('siswas')->insert([
            'nama' => 'Jono',
            'nis' => '52790512',
            'kelas_id' => 1,
            'telp' => '082272139165',
            'alamat' => 'Tembung',
        ]);

        DB::table('siswas')->insert([
            'nama' => 'Wati',
            'nis' => '52790513',
            'kelas_id' => 1,
            'telp' => '089876543214',
            'alamat' => 'Sei Rotan',
        ]);
        
        // DB::table('siswas')->insert([
        //     'nama' => 'Leo',
        //     'nis' => '52790514',
        //     'kelas_id' => 3,
        //     'telp' => '089876543213',
        //     'alamat' => 'Pakam',
        // ]);
        // DB::table('siswas')->insert([
        //     'nama' => 'Paikem',
        //     'nis' => '52790515',
        //     'kelas_id' => 4,
        //     'telp' => '089876543212',
        //     'alamat' => 'Desa Baru',
        // ]);
        // DB::table('siswas')->insert([
        //     'nama' => 'Yono',
        //     'nis' => '52790516',
        //     'kelas_id' => 5,
        //     'telp' => '089876543211',
        //     'alamat' => 'Bondol',
        // ]);

        // DB::table('siswas')->insert([
        //     'nama' => 'Rina',
        //     'nis' => '52790517',
        //     'kelas_id' => 6,
        //     'telp' => '089876543210',
        //     'alamat' => 'Cinta Damai',
        // ]);
    }
}
