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
    private const CACHE_LIFETIME = 300;

    public function show(string $slug): void
    {
        $articleRepository = new ArticleRepository();

        if (!$articleRepository->incrementViews($slug)) {
            throw new NotFoundException();
        }

        View::renderCached('article.tpl', "article|{$slug}", self::CACHE_LIFETIME, static function () use ($articleRepository, $slug): array {
            $article = $articleRepository->findBySlug($slug);

            return [
                'article'    => $article,
                'categories' => (new CategoryRepository())->findByArticle((int) $article['id']),
                'similar'    => $articleRepository->findSimilar((int) $article['id'], self::SIMILAR_LIMIT),
            ];
        });
    }
}
