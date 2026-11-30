<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    /**
     * Default "Our Services" cards for a fresh install. Skipped when the table already
     * has rows, so anything added, edited or deleted in the admin panel is kept.
     */
    public function run(): void
    {
        if (Service::query()->exists()) {
            return;
        }

        $services = [
            [
                'slug' => 'work',
                'title' => 'Work Abroad',
                'summary' => 'Explore legal work opportunities in Europe.',
                'icon' => 'Briefcase',
                'details' => ['Guidance on legal work-permit routes', 'Matching your skills to destinations', 'Employer documentation checklist', 'Relocation orientation'],
            ],
            [
                'slug' => 'visa',
                'title' => 'Visa Assistance',
                'summary' => 'Professional guidance for your visa application.',
                'icon' => 'FileCheck2',
                'details' => ['Document checklist & review', 'Application form guidance', 'Embassy appointment preparation', 'Visa interview practice'],
            ],
            [
                'slug' => 'cv',
                'title' => 'CV & Interview Prep',
                'summary' => 'Present your skills with confidence to European employers.',
                'icon' => 'UserCheck',
                'details' => ['Europe-style CV formatting', 'Cover letter guidance', 'Job interview practice', 'Document translation guidance'],
            ],
            [
                'slug' => 'career',
                'title' => 'Career Guidance',
                'summary' => 'Get expert advice for your global career.',
                'icon' => 'Compass',
                'details' => ['One-to-one counselling', 'Choosing the right country & sector', 'Budget & timeline planning', 'Language preparation advice'],
            ],
        ];

        foreach ($services as $i => $service) {
            Service::firstOrCreate(
                ['slug' => $service['slug']],
                $service + ['sort_order' => ($i + 1) * 10, 'is_active' => true],
            );
        }
    }
}
