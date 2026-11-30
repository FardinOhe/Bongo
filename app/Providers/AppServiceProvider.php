<?php

namespace App\Providers;

use Illuminate\Database\Events\MigrationsEnded;
use Illuminate\Database\Events\NoPendingMigrations;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $this->autoSeedAfterMigrations();
    }

    /**
     * After `php artisan migrate` (or the /system/migrate URL) finishes, run the seeders.
     * Running them every time is safe: content seeders only fill empty tables and the
     * admin seeder never resets an existing password.
     * Turn off with AUTO_SEED=false in .env.
     */
    private function autoSeedAfterMigrations(): void
    {
        $seed = function (MigrationsEnded|NoPendingMigrations $event): void {
            // Dry runs (`migrate --pretend`) must not touch data. NoPendingMigrations carries
            // no options, so also check the console arguments.
            $pretend = ($event instanceof MigrationsEnded && ! empty($event->options['pretend']))
                || in_array('--pretend', $_SERVER['argv'] ?? [], true);

            if (! config('app.auto_seed') || $event->method !== 'up' || $pretend) {
                return;
            }

            Artisan::call('db:seed', ['--force' => true]);

            if ($this->app->runningInConsole()) {
                fwrite(STDOUT, PHP_EOL.'  Seeders: done (admin account + default content for empty tables).'.PHP_EOL);
            }
        };

        Event::listen(MigrationsEnded::class, $seed);
        Event::listen(NoPendingMigrations::class, $seed);
    }
}
