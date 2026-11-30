<?php

namespace App\Support;

use App\Models\Country;
use App\Models\JobSector;
use App\Models\Service;
use Illuminate\Support\Facades\Log;
use Throwable;

/**
 * Website content (countries, job sectors, services) loaded from the database
 * and handed to the React app as JSON.
 *
 * Returns null if the database is not ready (not migrated yet, offline, …) —
 * the website then falls back to the content built into the frontend.
 */
class SiteContent
{
    public static function get(): ?array
    {
        try {
            $sectors = JobSector::active()->get();
            $activeSectorIds = $sectors->pluck('id')->all();

            $countries = Country::active()->with('jobSectors')->get();

            if ($countries->isEmpty() && $sectors->isEmpty()) {
                return null; // nothing seeded yet
            }

            return [
                'jobSectors' => $sectors->map(fn (JobSector $s) => [
                    'id' => $s->slug,
                    'label' => $s->name,
                    'icon' => $s->icon,
                ])->values()->all(),

                'countries' => $countries->map(fn (Country $c) => [
                    'id' => $c->slug,
                    'name' => $c->name,
                    'flag' => $c->flag_code,
                    'imageId' => $c->image,
                    'alt' => $c->image_alt,
                    'blurb' => $c->blurb,
                    'jobs' => $c->jobSectors
                        ->whereIn('id', $activeSectorIds)
                        ->pluck('slug')->values()->all(),
                    'facts' => [
                        'capital' => $c->capital,
                        'currency' => $c->currency,
                        'language' => $c->language,
                        'bloc' => $c->bloc,
                        'visa' => $c->visa_route,
                    ],
                    'hero' => $c->hero_image ? [
                        'city' => $c->hero_city ?: $c->capital,
                        'image' => $c->hero_image,
                        'alt' => $c->hero_image_alt ?: $c->image_alt,
                    ] : null,
                ])->values()->all(),

                'services' => Service::active()->get()->map(fn (Service $s) => [
                    'id' => $s->slug,
                    'title' => $s->title,
                    'text' => $s->summary,
                    'icon' => $s->icon,
                    'details' => array_values((array) $s->details),
                ])->values()->all(),
            ];
        } catch (Throwable $e) {
            Log::warning('Site content could not be loaded from the database; using built-in content.', ['error' => $e->getMessage()]);

            return null;
        }
    }
}
