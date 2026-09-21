<?php

declare(strict_types=1);

namespace App\Controller;

use App\Core\NotFoundException;
use App\Core\View;
use App\Repository\ArticleRepository;
use App\Repository\CategoryRepository;

final class ArticleController
{
    private const SIMILAR_LIMIT = 3;

    public function show(string $slug): void
    {
        $articleRepository = new ArticleRepository();

        $article = $articleRepository->findBySlug($slug);
        if ($article === null) {
            throw new NotFoundException();
        }

        $articleRepository->incrementViews((int) $article['id']);
        $article['views']++;

        View::render('article.tpl', [
            'article'    => $article,
            'categories' => (new CategoryRepository())->findByArticle((int) $article['id']),
            'similar'    => $articleRepository->findSimilar((int) $article['id'], self::SIMILAR_LIMIT),
        ]);
    }
}
