<?php

namespace Database\Seeders;

use App\Models\Championship;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ChampionshipSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Championship::create([
            'name' => 'Liga Escolar 2026',
            'sport' => 'Fútbol',
            'start_date' => '2026-02-01',
            'end_date' => '2026-05-30',
            'location' => 'Bilbao',
        ]);

        Championship::create([
            'name' => 'Torneo Basket Txurdinaga',
            'sport' => 'Baloncesto',
            'start_date' => '2026-03-10',
            'end_date' => '2026-04-15',
            'location' => 'Txurdinaga',
        ]);

        Championship::create([
            'name' => 'Campeonato Euskadi Volley',
            'sport' => 'Voleibol',
            'start_date' => '2026-01-20',
            'end_date' => '2026-03-20',
            'location' => 'Donostia',
        ]);
    }
}
