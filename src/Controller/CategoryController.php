<?php

declare(strict_types=1);

namespace App\Controller;

use App\Core\NotFoundException;
use App\Core\View;
use App\Enum\ArticleSort;
use App\Repository\ArticleRepository;
use App\Repository\CategoryRepository;

final class CategoryController
{
    private const PER_PAGE = 6;

    public function show(string $slug): void
    {
        $category = (new CategoryRepository())->findBySlug($slug);
        if ($category === null) {
            throw new NotFoundException();
        }

        $sort = ArticleSort::tryFrom((string) filter_input(INPUT_GET, 'sort')) ?? ArticleSort::DateDesc;
        $page = filter_input(INPUT_GET, 'page', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) ?: 1;

        $articles = (new ArticleRepository())->paginateByCategory(
            (int) $category['id'],
            $sort,
            $page,
            self::PER_PAGE,
        );

        if ($articles->isOutOfRange()) {
            throw new NotFoundException();
        }

        View::render('category.tpl', [
            'category'       => $category,
            'activeCategory' => $category['slug'],
            'articles'       => $articles,
            'sorts'          => ArticleSort::cases(),
            'sort'           => $sort,
        ]);
    }
}
