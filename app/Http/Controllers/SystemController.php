<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Log;
use Symfony\Component\Console\Output\BufferedOutput;
use Throwable;

/**
 * Run database migrations (+ automatic seeding) from a browser, for hosts without SSH.
 *
 *   https://your-site.com/system/migrate?token=YOUR_MIGRATE_URL_TOKEN
 *
 * Protected by MIGRATE_URL_TOKEN in .env. When the token is empty the URL returns 404.
 */
class SystemController extends Controller
{
    public function migrate(Request $request): Response
    {
        $expected = (string) config('app.migrate_token');
        $given = (string) $request->query('token', '');

        // Disabled, or wrong token: behave as if the page does not exist.
        if ($expected === '' || ! hash_equals($expected, $given)) {
            abort(404);
        }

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

    private function page(string $title, string $body, bool $ok): Response
    {
        $color = $ok ? '#0a7a3d' : '#b42318';
        $html = '<!doctype html><html><head><meta charset="utf-8"><meta name="robots" content="noindex">'
            .'<title>'.e($title).'</title></head>'
            .'<body style="font-family:system-ui,sans-serif;max-width:860px;margin:40px auto;padding:0 16px;color:#06265B">'
            .'<h1 style="color:'.$color.'">'.e($title).'</h1>'
            .'<pre style="background:#f4f7fc;padding:16px;border-radius:12px;white-space:pre-wrap">'.e($body).'</pre>'
            .'<p><a href="'.e(url('/')).'">Back to the website</a></p></body></html>';

        return response($html, $ok ? 200 : 500)->header('X-Robots-Tag', 'noindex');
    }
}
