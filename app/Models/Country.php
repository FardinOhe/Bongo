<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Country extends Model
{
    protected $fillable = [
        'slug', 'name', 'flag_code', 'image', 'image_alt', 'blurb',
        'capital', 'currency', 'language', 'bloc', 'visa_route',
        'hero_city', 'hero_image', 'hero_image_alt',
        'sort_order', 'is_active',
    ];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    public function jobSectors(): BelongsToMany
    {
        return $this->belongsToMany(JobSector::class)->orderBy('sort_order');
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true)->orderBy('sort_order')->orderBy('id');
    }
}
