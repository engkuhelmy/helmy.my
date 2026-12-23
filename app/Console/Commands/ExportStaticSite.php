<?php

namespace App\Console\Commands;

use App\Http\Controllers\ArticleController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SitemapController;
use App\Support\ArticleRepository;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\URL;

class ExportStaticSite extends Command
{
    protected $signature = 'site:export {--url=https://helmy.my : Production canonical URL}';

    protected $description = 'Export the rendered Laravel profile, articles, sitemap, robots.txt, and llms.txt for GitHub Pages';

    public function handle(): int
    {
        $prodUrl = rtrim((string) $this->option('url'), '/');
        URL::forceRootUrl($prodUrl);
        if (str_starts_with($prodUrl, 'https://')) {
            URL::forceScheme('https');
        }

        $version = time();

        // 1. Export Homepage -> index.html
        /** @var ProfileController $profileController */
        $profileController = app(ProfileController::class);
        $homeHtml = $this->normalizeHtml($profileController->index()->render(), $prodUrl, $version, true);
        File::put(base_path('index.html'), $homeHtml);

        // 2. Export Articles Hub -> articles/index.html + each published article -> articles/{slug}/index.html
        /** @var ArticleController $articleController */
        $articleController = app(ArticleController::class);
        $articlesDir = base_path('articles');
        File::ensureDirectoryExists($articlesDir);
        File::put(
            $articlesDir . DIRECTORY_SEPARATOR . 'index.html',
            $this->normalizeHtml($articleController->index()->render(), $prodUrl, $version, false)
        );

        foreach (ArticleRepository::published() as $article) {
            $slugDir = $articlesDir . DIRECTORY_SEPARATOR . $article['slug'];
            File::ensureDirectoryExists($slugDir);
            File::put(
                $slugDir . DIRECTORY_SEPARATOR . 'index.html',
                $this->normalizeHtml($articleController->show($article['slug'])->render(), $prodUrl, $version, false)
            );
        }

        // 3. Export sitemap.xml, robots.txt, llms.txt, .nojekyll
        /** @var SitemapController $sitemapController */
        $sitemapController = app(SitemapController::class);
        File::put(base_path('sitemap.xml'), (string) $sitemapController->index()->getContent());

        if (File::exists(public_path('robots.txt'))) {
            File::copy(public_path('robots.txt'), base_path('robots.txt'));
        }
        if (File::exists(public_path('llms.txt'))) {
            File::copy(public_path('llms.txt'), base_path('llms.txt'));
        }
        if (! File::exists(base_path('.nojekyll'))) {
            File::put(base_path('.nojekyll'), '');
        }

        // 4. Sync public/images -> images/ & public/uploads -> uploads/
        if (File::isDirectory(public_path('images'))) {
            File::copyDirectory(public_path('images'), base_path('images'));
        }
        if (File::isDirectory(public_path('uploads'))) {
            $files = collect(File::allFiles(public_path('uploads')))
                ->reject(fn ($f) => $f->getFilename() === '.gitkeep');
            if ($files->isNotEmpty()) {
                File::copyDirectory(public_path('uploads'), base_path('uploads'));
            }
        }

        $this->info('Exported index.html, articles/*, sitemap.xml, robots.txt, llms.txt, .nojekyll, and assets for GitHub Pages.');

        return self::SUCCESS;
    }

    private function normalizeHtml(string $html, string $prodUrl, int $version, bool $stripAdminLink): string
    {
        $httpProd = preg_replace('/^https:\/\//', 'http://', $prodUrl);
        $html = str_replace(
            ['http://127.0.0.1:8000', 'http://localhost:8000', 'http://localhost', $httpProd],
            $prodUrl,
            $html
        );

        $html = preg_replace(
            '/src="(\/(?:images|uploads)\/[^"?]+)"/',
            'src="$1?v=' . $version . '"',
            $html
        ) ?? $html;

        if ($stripAdminLink) {
            $html = preg_replace('/<a href="[^"]*\/admin"[^>]*>.*?<\/a>/s', '', $html) ?? $html;
        }

        return $html;
    }
}
