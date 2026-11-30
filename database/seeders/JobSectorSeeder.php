<?php

namespace Database\Seeders;

use App\Models\JobSector;
use Illuminate\Database\Seeder;

class JobSectorSeeder extends Seeder
{
    /**
     * Default job sectors for a fresh install. Skipped when the table already has rows,
     * so anything added, edited or deleted in the admin panel / phpMyAdmin is kept.
     * `icon` is a Lucide icon name (see App\Support\Icons).
     */
    public function run(): void
    {
        if (JobSector::query()->exists()) {
            return;
        }

        $sectors = [
            ['slug' => 'warehouse',     'name' => 'Warehouse',        'icon' => 'Warehouse'],
            ['slug' => 'cleaning',      'name' => 'Cleaning',         'icon' => 'SprayCan'],
            ['slug' => 'production',    'name' => 'Production Line',  'icon' => 'Factory'],
            ['slug' => 'welding',       'name' => 'Welding',          'icon' => 'Flame'],
            ['slug' => 'construction',  'name' => 'Construction',     'icon' => 'HardHat'],
            ['slug' => 'driving',       'name' => 'Driving',          'icon' => 'Truck'],
            ['slug' => 'carpentry',     'name' => 'Carpentry',        'icon' => 'Hammer'],
            ['slug' => 'electrical',    'name' => 'Electrical',       'icon' => 'Zap'],
            ['slug' => 'steel',         'name' => 'Steel Structures', 'icon' => 'Building2'],
            ['slug' => 'manufacturing', 'name' => 'Manufacturing',    'icon' => 'Cog'],
            ['slug' => 'services',      'name' => 'Services',         'icon' => 'Handshake'],
        ];

        foreach ($sectors as $i => $sector) {
            JobSector::firstOrCreate(
                ['slug' => $sector['slug']],
                $sector + ['sort_order' => ($i + 1) * 10, 'is_active' => true],
            );
        }
    }
}
