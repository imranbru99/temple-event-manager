<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DeskSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\TempleEvent::query()->updateOrCreate(
            ['program_name' => 'Program 1'],
            [
                'program_name' => 'Program 1',
                'meets_on' => '2026-12-02 07:30',
                'hall_name' => 'Hall 1',
                'priest_name' => 'Priest 1',
                'expected' => 3,
                'confirmed' => true,
                'plan' => 'Notes for plan on record 1.'
            ]
        );
        \App\Models\TempleEvent::query()->updateOrCreate(
            ['program_name' => 'Program 2'],
            [
                'program_name' => 'Program 2',
                'meets_on' => '2026-12-03 08:30',
                'hall_name' => 'Hall 2',
                'priest_name' => 'Priest 2',
                'expected' => 7,
                'confirmed' => false,
                'plan' => 'Notes for plan on record 2.'
            ]
        );
        \App\Models\TempleEvent::query()->updateOrCreate(
            ['program_name' => 'Program 3'],
            [
                'program_name' => 'Program 3',
                'meets_on' => '2026-12-04 09:30',
                'hall_name' => 'Hall 3',
                'priest_name' => 'Priest 3',
                'expected' => 11,
                'confirmed' => true,
                'plan' => 'Notes for plan on record 3.'
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Amira Cole'],
            [
                'full_name' => 'Amira Cole',
                'role' => 'family',
                'place_name' => 'Mandirdesk Temple',
                'reach' => 'desk1@temple-event-manager.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Hinduism desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Jonas Abebe'],
            [
                'full_name' => 'Jonas Abebe',
                'role' => 'priest',
                'place_name' => 'Mandirdesk Temple',
                'reach' => 'desk2@temple-event-manager.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Hinduism desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Leah Rahman'],
            [
                'full_name' => 'Leah Rahman',
                'role' => 'volunteer',
                'place_name' => 'Mandirdesk Temple',
                'reach' => 'desk3@temple-event-manager.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Hinduism desk.',
            ]
        );
    }
}
