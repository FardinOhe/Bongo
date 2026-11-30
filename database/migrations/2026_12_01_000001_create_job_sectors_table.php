<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Job sectors (Warehouse, Welding, …) and which countries offer them.
     */
    public function up(): void
    {
        Schema::create('job_sectors', function (Blueprint $table) {
            $table->id();
            $table->string('slug', 60)->unique();
            $table->string('name', 80);
            $table->string('icon', 40)->default('Briefcase')->comment('Lucide icon name, e.g. Warehouse, HardHat, Truck');
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('country_job_sector', function (Blueprint $table) {
            $table->id();
            $table->foreignId('country_id')->constrained()->cascadeOnDelete();
            $table->foreignId('job_sector_id')->constrained()->cascadeOnDelete();
            $table->unique(['country_id', 'job_sector_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('country_job_sector');
        Schema::dropIfExists('job_sectors');
    }
};
