<?php

namespace Database\Seeders;

use App\Models\Institution;
use App\Models\Campus;
use App\Models\EducationProgramme;
use App\Models\AttendanceSession;
use Illuminate\Database\Seeder;

class InstitutionSeeder extends Seeder
{
    public function run(): void
    {
        // Create the institution
        $institution = Institution::updateOrCreate(
            ['code' => 'MAIN-SCHOOL'],
            [
                'name' => 'Madrasah Nurul Quran Wassunnah',
                'short_name' => 'MNQW',
                'timezone' => 'Asia/Dhaka',
                'currency' => 'BDT',
                'default_locale' => 'en',
                'supported_locales' => ['en', 'bn'],
                'is_active' => true,
            ]
        );

        // Create the main campus
        Campus::updateOrCreate(
            [
                'institution_id' => $institution->id,
                'code' => 'MAIN',
            ],
            [
                'name' => 'Main Campus',
                'is_main' => true,
                'is_active' => true,
            ]
        );

        // Create education programmes
        $programmes = [
            [
                'code' => 'GENERAL',
                'name' => 'General Education',
                'sort_order' => 1,
            ],
            [
                'code' => 'ISLAMIC',
                'name' => 'Islamic Education',
                'sort_order' => 2,
            ],
        ];

        foreach ($programmes as $programme) {
            EducationProgramme::updateOrCreate(
                [
                    'institution_id' => $institution->id,
                    'code' => $programme['code'],
                ],
                [
                    'name' => $programme['name'],
                    'sort_order' => $programme['sort_order'],
                    'is_active' => true,
                ]
            );
        }

        // Create attendance sessions
        $sessions = [
            [
                'code' => 'MORNING',
                'name' => 'Morning',
                'sort_order' => 1,
            ],
            [
                'code' => 'NOON',
                'name' => 'Noon',
                'sort_order' => 2,
            ],
            [
                'code' => 'NIGHT',
                'name' => 'Night',
                'sort_order' => 3,
            ],
        ];

        foreach ($sessions as $session) {
            AttendanceSession::updateOrCreate(
                [
                    'institution_id' => $institution->id,
                    'code' => $session['code'],
                ],
                [
                    'name' => $session['name'],
                    'sort_order' => $session['sort_order'],
                    'is_active' => true,
                ]
            );
        }
    }
}