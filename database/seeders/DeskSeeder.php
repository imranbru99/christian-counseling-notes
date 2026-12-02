<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DeskSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\CareNote::query()->updateOrCreate(
            ['theme_word' => 'Theme 1'],
            [
                'theme_word' => 'Theme 1',
                'met_on' => '2026-12-02',
                'next_on' => '2026-12-02',
                'counselor' => 'Listener 1',
                'confidential' => true,
                'session_no' => 3,
                'care_note' => 'Notes for pastoral note on record 1.'
            ]
        );
        \App\Models\CareNote::query()->updateOrCreate(
            ['theme_word' => 'Theme 2'],
            [
                'theme_word' => 'Theme 2',
                'met_on' => '2026-12-03',
                'next_on' => '2026-12-03',
                'counselor' => 'Listener 2',
                'confidential' => false,
                'session_no' => 7,
                'care_note' => 'Notes for pastoral note on record 2.'
            ]
        );
        \App\Models\CareNote::query()->updateOrCreate(
            ['theme_word' => 'Theme 3'],
            [
                'theme_word' => 'Theme 3',
                'met_on' => '2026-12-04',
                'next_on' => '2026-12-04',
                'counselor' => 'Listener 3',
                'confidential' => true,
                'session_no' => 11,
                'care_note' => 'Notes for pastoral note on record 3.'
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Amira Cole'],
            [
                'full_name' => 'Amira Cole',
                'role' => 'member',
                'place_name' => 'Carevestry Ministry',
                'reach' => 'desk1@christian-counseling-notes.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Christianity desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Jonas Abebe'],
            [
                'full_name' => 'Jonas Abebe',
                'role' => 'deacon',
                'place_name' => 'Carevestry Ministry',
                'reach' => 'desk2@christian-counseling-notes.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Christianity desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Leah Rahman'],
            [
                'full_name' => 'Leah Rahman',
                'role' => 'elder',
                'place_name' => 'Carevestry Ministry',
                'reach' => 'desk3@christian-counseling-notes.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Christianity desk.',
            ]
        );
    }
}
