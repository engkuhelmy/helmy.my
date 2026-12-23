<?php

namespace App\Console\Commands;

use App\Http\Controllers\ProfileController;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\URL;

class ExportStaticSite extends Command
{
    protected $signature = 'site:export {--url=https://helmy.my : Production canonical URL}';

    protected $description = 'Export the rendered Laravel profile page as a static index.html for GitHub Pages';

    public function handle(): int
    {
        $prodUrl = rtrim((string) $this->option('url'), '/');
        URL::forceRootUrl($prodUrl);
        if (str_starts_with($prodUrl, 'https://')) {
            URL::forceScheme('https');
        }

        /** @var ProfileController $controller */
        $controller = app(ProfileController::class);
        $html = $controller->index()->render();

        // Normalize any localhost or http://helmy.my URLs to https production domain
        $httpProd = preg_replace('/^https:\/\//', 'http://', $prodUrl);
        $html = str_replace(
            ['http://127.0.0.1:8000', 'http://localhost:8000', 'http://localhost', $httpProd],
            $prodUrl,
            $html
        );

        // Append cache-buster to local image/upload paths so Cloudflare/browser never serves a stale 404
        $version = time();
        $html = preg_replace(
            '/src="(\/(?:images|uploads)\/[^"?]+)"/',
            'src="$1?v=' . $version . '"',
            $html
        ) ?? $html;

        // Remove the live-only /admin link from static GitHub Pages build so visitors never hit a 404
        $html = preg_replace(
            '/<a href="[^"]*\/admin"[^>]*>.*?<\/a>/s',
            '',
            $html
        ) ?? $html;

        // Write index.html and .nojekyll at repository root
        File::put(base_path('index.html'), $html);
        if (! File::exists(base_path('.nojekyll'))) {
            File::put(base_path('.nojekyll'), '');
        }

        // Sync public/images -> images/ (for GitHub Pages root)
        if (File::isDirectory(public_path('images'))) {
            File::copyDirectory(public_path('images'), base_path('images'));
        }

        // Sync public/uploads -> uploads/ (if any uploaded photos/CV exist)
        if (File::isDirectory(public_path('uploads'))) {
            $files = collect(File::allFiles(public_path('uploads')))
                ->reject(fn ($f) => $f->getFilename() === '.gitkeep');
            if ($files->isNotEmpty()) {
                File::copyDirectory(public_path('uploads'), base_path('uploads'));
            }
        }

        $this->info('Exported static index.html, .nojekyll, and assets to repository root for GitHub Pages.');

        return self::SUCCESS;
    }
}
