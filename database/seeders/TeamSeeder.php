<?php

namespace Database\Seeders;

use App\Models\Team;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TeamSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Team::create([
            'name' => 'Txurdi Kirolak',
            'city' => 'Bilbao',
            'coach' => 'Ane García',
            'logo' => null,
        ]);

        Team::create([
            'name' => 'Athletic Juvenil',
            'city' => 'Bilbao',
            'coach' => 'Mikel Etxeberria',
            'logo' => 'default.jpg',
        ]);

        Team::create([
            'name' => 'Donosti Basket',
            'city' => 'Donostia',
            'coach' => 'Jon Arrieta',
            'logo' => 'default.jpg',
        ]);

        Team::create([
            'name' => 'Gasteiz Volley',
            'city' => 'Vitoria-Gasteiz',
            'coach' => 'Maialen Ruiz',
            'logo' => 'default.jpg',
        ]);

        Team::create([
            'name' => 'Bilbao Runners',
            'city' => 'Bilbao',
            'coach' => 'Nicolas Maduro',
            'logo' => 'default.jpg',
        ]);

        Team::create([
            'name' => 'Basauri Eskubaloia',
            'city' => 'Bilbao',
            'coach' => 'Predo Sanchez',
            'logo' => 'default.jpg',
        ]);
    }
}
