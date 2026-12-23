<?php

namespace App\Http\Controllers;

use App\Models\SiteSetting;
use App\Support\ArticleRepository;
use Illuminate\View\View;

class ArticleController extends Controller
{
    public function index(): View
    {
        $settings = SiteSetting::allAsMap();
        $articles = ArticleRepository::published();
        $roadmap = ArticleRepository::roadmap();

        return view('articles.index', compact('settings', 'articles', 'roadmap'));
    }

    public function show(string $slug): View
    {
        $article = ArticleRepository::findPublished($slug);
        abort_if(! $article, 404);

        $settings = SiteSetting::allAsMap();
        $otherArticles = array_values(array_filter(
            ArticleRepository::published(),
            fn ($item) => $item['slug'] !== $slug
        ));

        return view('articles.show', compact('settings', 'article', 'otherArticles'));
    }
}
