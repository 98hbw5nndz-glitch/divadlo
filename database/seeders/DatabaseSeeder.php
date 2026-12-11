<?php

namespace Database\Seeders;

use App\Models\Actor;
use App\Models\Performance;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $romeo = Performance::create([
            'name' => 'Romeo a Julie',
            'description' => 'Tragédie o dvou mladých lidech z nepřátelských rodů.',
            'genre' => 'Drama',
            'duration' => 120,
            'director' => 'Lucie Benešová',
        ]);
        $lakomec = Performance::create([
            'name' => 'Lakomec',
            'description' => 'Komedie o otci, kterému jsou peníze milejší než vlastní děti.',
            'genre' => 'Komedie',
            'duration' => 110,
            'director' => 'Petr Svoboda',
        ]);
        $rur = Performance::create([
            'name' => 'R.U.R.',
            'description' => 'Drama o robotech, kteří se vzbouří proti lidem.',
            'genre' => 'Sci-fi drama',
            'duration' => 100,
            'director' => 'Eva Horáková',
        ]);

        $tereza = Actor::create(['name' => 'Tereza Malá', 'description' => 'Hraje hlavní ženské role.']);
        $ondrej = Actor::create(['name' => 'Ondřej Kolář', 'description' => 'Romantický hrdina souboru.']);
        $pavel = Actor::create(['name' => 'Pavel Novotný', 'description' => 'Hraje padouchy a lakomce.']);

        $romeo->actors()->attach($tereza->id, ['role' => 'Julie']);
        $romeo->actors()->attach($ondrej->id, ['role' => 'Romeo']);
        $lakomec->actors()->attach($pavel->id, ['role' => 'Harpagon']);
        $lakomec->actors()->attach($ondrej->id, ['role' => 'Kleant']);
        $rur->actors()->attach($tereza->id, ['role' => 'Helena']);
        $rur->actors()->attach($pavel->id, ['role' => 'Domin']);

        $romeo->showings()->create(['starts_at' => '2026-12-14 19:00', 'stage' => 'Velká scéna']);
        $romeo->showings()->create(['starts_at' => '2026-12-18 19:00', 'stage' => 'Velká scéna']);
        $lakomec->showings()->create(['starts_at' => '2026-12-16 19:00', 'stage' => 'Malá scéna']);
        $rur->showings()->create(['starts_at' => '2026-12-19 15:00', 'stage' => 'Malá scéna']);
        $rur->showings()->create(['starts_at' => '2026-11-01 19:00', 'stage' => 'Velká scéna']);
    }
}
