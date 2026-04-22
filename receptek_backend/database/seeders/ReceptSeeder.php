<?php

namespace Database\Seeders;
use App\Models\Recept;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ReceptSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Recept::insert([
            [

                'nev' => 'Töltött Káposzta',
                'kat_id' => 1,
                'kep_eleresi_ut' => 'url',
                'leiras' => 'Falusi főétel',
            ],

             [

                'nev' => 'Húsleves',
                'kat_id' => 2,
                'kep_eleresi_ut' => 'url',
                'leiras' => 'Falusi leves',
            ],

             [

                'nev' => 'Palacsinta',
                'kat_id' => 3,
                'kep_eleresi_ut' => 'url',
                'leiras' => 'Falusi édesség',
            ],

             [

                'nev' => 'Cézár Saláta',
                'kat_id' => 4,
                'kep_eleresi_ut' => 'url',
                'leiras' => 'Finom egyszerű saláta',
            ],
        ]);
    }
}
