<?php

namespace Database\Seeders;

use App\Models\Championship;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ChampionshipTeamSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        $liga=Championship::find(1);
        $torneo=Championship::find(2);
        $campeonato=Championship::find(3);

        $liga->teams()->attach(1, ['position'=>1]);
        $liga->teams()->attach(2, ['position'=>2]);

        $torneo->teams()->attach(3, ['position'=>1]);
        $torneo->teams()->attach(4, ['position'=>2]);

        $campeonato->teams()->attach(5, ['position'=>1]);
        $campeonato->teams()->attach(6, ['position'=>2]);
    }
}
