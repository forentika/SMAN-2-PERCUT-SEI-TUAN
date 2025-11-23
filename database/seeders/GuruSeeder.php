<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class GuruSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('gurus')->insert([
            'nama' => 'Hendra Gunawan Parulian, S.Pd., M.Pd',
            'nip' => '198206212006041007',
            'mapel_id' => 1,
            'no_telp' => '081234567890',
            'alamat' => 'Jl. Budi Santoso',
        ]);

        DB::table('gurus')->insert([
            'nama' => 'Maria Goretti S. Pd',
            'nip' => '196502061989032003',
            'mapel_id' => 2,
            'no_telp' => '089876543213',
            'alamat' => 'Jl. Gunawan Efendi',
        ]);
        // DB::table('gurus')->insert([
        //     'nama' => 'Saut T.T. Siregar, S.Pd',
        //     'nip' => '196404181990031006',
        //     'mapel_id' => 3,
        //     'no_telp' => '089876543212',
        //     'alamat' => 'Jl. Gunawan ',
        // ]);
        // DB::table('gurus')->insert([
        //     'nama' => 'Fince Panjaitan, S.Pd., M.Si',
        //     'nip' => '196608071991032004',
        //     'mapel_id' => 4,
        //     'no_telp' => '089876543211',
        //     'alamat' => 'Jl. Igun',
        // ]);
        // DB::table('gurus')->insert([
        //     'nama' => 'Derimse Tumanggor, S.Pd',
        //     'nip' => '196704151992032010',
        //     'mapel_id' => 5,
        //     'no_telp' => '089876543210',
        //     'alamat' => 'Jl. Efendi',
        // ]);

        // DB::table('gurus')->insert([
        //     'nama' => 'Norma Siagian, S.Pd',
        //     'nip' => '196607121990032001',
        //     'mapel_id' => 6,
        //     'no_telp' => '089876543209',
        //     'alamat' => 'Jl. Budi',
        // ]);

        // DB::table('gurus')->insert([
        //     'nama' => 'Agus Salim, S.Pd',
        //     'nip' => '197505052005041002',
        //     'mapel_id' => 7,
        //     'no_telp' => '089876543208',
        //     'alamat' => 'Jl. Santoso',
        // ]);
        

    }
}