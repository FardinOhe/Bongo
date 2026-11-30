<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Destination countries shown on the website (Poland, Serbia, …).
     */
    public function up(): void
    {
        Schema::create('countries', function (Blueprint $table) {
            $table->id();
            $table->string('slug', 60)->unique();
            $table->string('name', 80);
            $table->string('flag_code', 5)->comment('ISO code used to draw the flag, e.g. pl, rs, ua, lt, md');
            $table->string('image', 255)->comment('Unsplash photo id (photo-...) or a /public path');
            $table->string('image_alt', 255);
            $table->string('blurb', 500);

            // Key information
            $table->string('capital', 80);
            $table->string('currency', 80);
            $table->string('language', 80);
            $table->string('bloc', 120)->comment('EU / Schengen status');
            $table->string('visa_route', 200);

            // Hero slideshow
            $table->string('hero_city', 80)->nullable();
            $table->string('hero_image', 255)->nullable()->comment('Leave empty to hide from the hero slideshow');
            $table->string('hero_image_alt', 255)->nullable();

            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('countries');
    }
};
