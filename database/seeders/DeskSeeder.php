<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DeskSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\YomTovWatch::query()->updateOrCreate(
            ['festival_name' => 'Festival 1'],
            [
                'festival_name' => 'Festival 1',
                'starts_on' => '2026-12-02',
                'city_name' => 'Candle city 1',
                'days_left' => 3,
                'ready' => true,
                'menu_gap' => 'Still to cook 1',
                'prep' => 'Notes for preparation on record 1.'
            ]
        );
        \App\Models\YomTovWatch::query()->updateOrCreate(
            ['festival_name' => 'Festival 2'],
            [
                'festival_name' => 'Festival 2',
                'starts_on' => '2026-12-03',
                'city_name' => 'Candle city 2',
                'days_left' => 7,
                'ready' => false,
                'menu_gap' => 'Still to cook 2',
                'prep' => 'Notes for preparation on record 2.'
            ]
        );
        \App\Models\YomTovWatch::query()->updateOrCreate(
            ['festival_name' => 'Festival 3'],
            [
                'festival_name' => 'Festival 3',
                'starts_on' => '2026-12-04',
                'city_name' => 'Candle city 3',
                'days_left' => 11,
                'ready' => true,
                'menu_gap' => 'Still to cook 3',
                'prep' => 'Notes for preparation on record 3.'
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Amira Cole'],
            [
                'full_name' => 'Amira Cole',
                'role' => 'member',
                'place_name' => 'Yomtovcount Shul',
                'reach' => 'desk1@holiday-countdown-jewish.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Judaism desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Jonas Abebe'],
            [
                'full_name' => 'Jonas Abebe',
                'role' => 'rabbi',
                'place_name' => 'Yomtovcount Shul',
                'reach' => 'desk2@holiday-countdown-jewish.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Judaism desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Leah Rahman'],
            [
                'full_name' => 'Leah Rahman',
                'role' => 'gabbai',
                'place_name' => 'Yomtovcount Shul',
                'reach' => 'desk3@holiday-countdown-jewish.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Judaism desk.',
            ]
        );
    }
}
