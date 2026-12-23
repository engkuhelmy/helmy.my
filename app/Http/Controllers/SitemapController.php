<?php

namespace App\Http\Controllers;

use App\Support\ArticleRepository;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function index(): Response
    {
        $baseUrl = rtrim(config('app.url', 'https://helmy.my'), '/');
        if (str_contains($baseUrl, '127.0.0.1') || str_contains($baseUrl, 'localhost')) {
            $baseUrl = 'https://helmy.my';
        }

        $today = now()->toDateString();

        $urls = [
            [
                'loc' => $baseUrl . '/',
                'lastmod' => $today,
                'changefreq' => 'weekly',
                'priority' => '1.0',
            ],
            [
                'loc' => $baseUrl . '/articles',
                'lastmod' => $today,
                'changefreq' => 'weekly',
                'priority' => '0.9',
            ],
        ];

        foreach (ArticleRepository::published() as $article) {
            $urls[] = [
                'loc' => $baseUrl . '/articles/' . $article['slug'],
                'lastmod' => $article['updated_at'] ?? $article['published_at'],
                'changefreq' => 'monthly',
                'priority' => '0.8',
            ];
        }

        $xml = view('sitemap', compact('urls'))->render();

        return response($xml, 200, [
            'Content-Type' => 'application/xml; charset=UTF-8',
        ]);
    }
}
