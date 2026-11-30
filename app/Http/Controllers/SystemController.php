<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Log;
use Symfony\Component\Console\Output\BufferedOutput;
use Throwable;

/**
 * Maintenance URLs for hosts without SSH / terminal access.
 *
 *   Run all migrations (php artisan migrate):  /system/migrate/{MIGRATE_URL_TOKEN}
 *   Clear all caches (php artisan optimize:clear): /system/clear/{CLEAR_URL_TOKEN}
 *
 * The keys live in .env. When a key is empty, its URL returns 404.
 * The ?token=... form also works, e.g. /system/migrate?token=...
 */
class SystemController extends Controller
{
    /** php artisan migrate --force  (+ seeders, see AppServiceProvider) */
    public function migrate(Request $request, ?string $key = null): Response
    {
        $this->authorizeKey($request, $key, (string) config('app.migrate_token'));

        Log::warning('Migrations started from the /system/migrate URL.', ['ip' => $request->ip()]);

        $output = new BufferedOutput;

        try {
            $exitCode = Artisan::call('migrate', ['--force' => true], $output);
        } catch (Throwable $e) {
            Log::error('URL migration failed.', ['error' => $e->getMessage()]);

            return $this->page('Migration failed', $output->fetch()."\n\nError: ".$e->getMessage(), false);
        }

        $text = trim($output->fetch());
        if (config('app.auto_seed')) {
            $text .= "\n\nSeeders: done (admin account + default content for empty tables).";
        }

        return $this->page($exitCode === 0 ? 'Migration complete' : 'Migration finished with errors', $text, $exitCode === 0);
    }

    /** php artisan optimize:clear — config, cache, routes, views, events, compiled files */
    public function clear(Request $request, ?string $key = null): Response
    {
        $this->authorizeKey($request, $key, (string) config('app.clear_token'));

        Log::warning('Caches cleared from the /system/clear URL.', ['ip' => $request->ip()]);

        // Run each step on its own so one failure (e.g. cache table missing on a
        // brand-new database) doesn't stop the others.
        $steps = [
            'config:clear' => 'Configuration cache',
            'route:clear' => 'Route cache',
            'view:clear' => 'Compiled views',
            'event:clear' => 'Event cache',
            'cache:clear' => 'Application cache',
            'clear-compiled' => 'Compiled services & packages',
        ];

        $lines = [];
        $allOk = true;

        foreach ($steps as $command => $label) {
            try {
                $code = Artisan::call($command);
                $ok = $code === 0;
                $lines[] = ($ok ? '✓ ' : '✗ ').$label.'  (php artisan '.$command.')';
            } catch (Throwable $e) {
                $ok = false;
                $lines[] = '✗ '.$label.'  (php artisan '.$command.') — '.$e->getMessage();
            }
            $allOk = $allOk && $ok;
        }

        return $this->page($allOk ? 'All caches cleared' : 'Caches cleared with some errors', implode("\n", $lines), $allOk);
    }

    /**
     * Allow the request only when the key matches (from the URL path or ?token=).
     * Disabled or wrong key: behave as if the page does not exist.
     */
    private function authorizeKey(Request $request, ?string $key, string $expected): void
    {
        $given = (string) ($key ?? $request->query('token', ''));

        if ($expected === '' || ! hash_equals($expected, $given)) {
            abort(404);
        }
    }

    private function page(string $title, string $body, bool $ok): Response
    {
        $color = $ok ? '#0a7a3d' : '#b42318';
        $html = '<!doctype html><html><head><meta charset="utf-8"><meta name="robots" content="noindex">'
            .'<meta name="viewport" content="width=device-width, initial-scale=1">'
            .'<title>'.e($title).'</title></head>'
            .'<body style="font-family:system-ui,sans-serif;max-width:860px;margin:40px auto;padding:0 16px;color:#06265B">'
            .'<h1 style="color:'.$color.'">'.e($title).'</h1>'
            .'<pre style="background:#f4f7fc;padding:16px;border-radius:12px;white-space:pre-wrap">'.e($body).'</pre>'
            .'<p><a href="'.e(url('/')).'">Back to the website</a> · <a href="'.e(url('/admin')).'">Admin panel</a></p></body></html>';

        return response($html, $ok ? 200 : 500)->header('X-Robots-Tag', 'noindex');
    }
}
