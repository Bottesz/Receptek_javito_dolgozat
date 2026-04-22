<?php

namespace Database\Seeders;
use App\Models\Kategoria;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class KategoriaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Kategoria::insert([
            [

                'nev' => 'főétel',
                'created_at'=>now(),
                'updated_at'=>now(),
            ],
            [

                'nev' => 'leves',
                'created_at'=>now(),
                'updated_at'=>now(),
            ],
            [

                'nev' => 'édesség',
                'created_at'=>now(),
                'updated_at'=>now(),
            ],
            [

                'nev' => 'saláta',
                'created_at'=>now(),
                'updated_at'=>now(),
            ],
        ]);
    }
}
