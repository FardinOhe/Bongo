<?php

namespace Database\Seeders;

use App\Models\Country;
use App\Models\JobSector;
use Illuminate\Database\Seeder;

class CountrySeeder extends Seeder
{
    /**
     * Default destination countries (and their job sectors) for a fresh install.
     * Skipped when the table already has rows, so anything added, edited or deleted
     * in the admin panel / phpMyAdmin is kept.
     */
    public function run(): void
    {
        if (Country::query()->exists()) {
            return;
        }

        $countries = [
            [
                'slug' => 'poland',
                'name' => 'Poland',
                'flag_code' => 'pl',
                'image' => 'photo-1519197924294-4ba991a11128',
                'image_alt' => 'Warsaw city skyline at night with the Palace of Culture and Science, Poland',
                'blurb' => 'Our widest range of job sectors — from warehouse and production work to skilled trades.',
                'capital' => 'Warsaw',
                'currency' => 'Polish złoty (PLN)',
                'language' => 'Polish',
                'bloc' => 'EU & Schengen member',
                'visa_route' => 'Work permit + national (D) work visa',
                'hero_city' => 'Warsaw',
                'hero_image' => 'photo-1783444329030-fb0afdb10051',
                'hero_image_alt' => 'Warsaw skyline glowing in golden sunset light',
                'jobs' => ['warehouse', 'cleaning', 'production', 'welding', 'construction', 'driving', 'carpentry', 'electrical', 'steel'],
            ],
            [
                'slug' => 'serbia',
                'name' => 'Serbia',
                'flag_code' => 'rs',
                'image' => 'photo-1727105538592-3074729d8abc',
                'image_alt' => 'Belgrade riverfront and old town in Serbia at golden hour',
                'blurb' => 'Work opportunities in construction and warehouse roles.',
                'capital' => 'Belgrade',
                'currency' => 'Serbian dinar (RSD)',
                'language' => 'Serbian',
                'bloc' => 'Not in EU or Schengen (EU candidate)',
                'visa_route' => 'Work & residence permit + long-stay (D) visa',
                'hero_city' => 'Belgrade',
                'hero_image' => 'photo-1727105538592-3074729d8abc',
                'hero_image_alt' => 'Belgrade riverfront and old town at golden hour',
                'jobs' => ['construction', 'warehouse'],
            ],
            [
                'slug' => 'ukraine',
                'name' => 'Ukraine',
                'flag_code' => 'ua',
                'image' => 'photo-1675681298332-d426a016c6d2',
                'image_alt' => 'Historic domes and towers of Lviv, Ukraine, at sunset',
                'blurb' => 'Opportunities across warehouse, production, trade and driving roles.',
                'capital' => 'Kyiv',
                'currency' => 'Ukrainian hryvnia (UAH)',
                'language' => 'Ukrainian',
                'bloc' => 'Not in EU or Schengen (EU candidate)',
                'visa_route' => 'Work permit + type D visa',
                'hero_city' => 'Lviv',
                'hero_image' => 'photo-1675681298332-d426a016c6d2',
                'hero_image_alt' => 'Historic domes of Lviv old town at sunset',
                'jobs' => ['warehouse', 'cleaning', 'production', 'welding', 'construction', 'driving'],
            ],
            [
                'slug' => 'lithuania',
                'name' => 'Lithuania',
                'flag_code' => 'lt',
                'image' => 'photo-1549891472-991e6bc75d1e',
                'image_alt' => 'Hot-air balloon over the old town of Vilnius, Lithuania',
                'blurb' => 'Roles in construction, manufacturing, warehouse, cleaning and services.',
                'capital' => 'Vilnius',
                'currency' => 'Euro (EUR)',
                'language' => 'Lithuanian',
                'bloc' => 'EU & Schengen member',
                'visa_route' => 'Work permit + national (D) visa',
                'hero_city' => 'Vilnius',
                'hero_image' => 'photo-1660562278746-72e961bb9644',
                'hero_image_alt' => 'Rooftops and church towers of Vilnius old town',
                'jobs' => ['construction', 'manufacturing', 'warehouse', 'cleaning', 'services'],
            ],
            [
                'slug' => 'moldova',
                'name' => 'Moldova',
                'flag_code' => 'md',
                'image' => 'photo-1629045951640-fb182dba0a33',
                'image_alt' => 'Nativity Cathedral in Chișinău, Moldova, framed by trees',
                'blurb' => 'A growing destination in Eastern Europe. Contact us for the latest job openings.',
                'capital' => 'Chișinău',
                'currency' => 'Moldovan leu (MDL)',
                'language' => 'Romanian',
                'bloc' => 'Not in EU or Schengen (EU candidate)',
                'visa_route' => 'Right to work + residence permit + long-stay (D) visa',
                'hero_city' => 'Chișinău',
                'hero_image' => 'photo-1629045951640-fb182dba0a33',
                'hero_image_alt' => 'Nativity Cathedral in Chișinău under a blue sky',
                // Job sectors not confirmed yet — add them in phpMyAdmin (table country_job_sector) or here.
                'jobs' => [],
            ],
        ];

        $sectorIds = JobSector::pluck('id', 'slug');

        foreach ($countries as $i => $data) {
            $jobs = $data['jobs'];
            unset($data['jobs']);

            $country = Country::firstOrCreate(
                ['slug' => $data['slug']],
                $data + ['sort_order' => ($i + 1) * 10, 'is_active' => true],
            );

            $country->jobSectors()->sync($sectorIds->only($jobs)->values());
        }
    }
}
