<?php

declare(strict_types=1);

namespace App\Controller;

use App\Core\View;
use App\Repository\CategoryRepository;

final class HomeController
{
    private const ARTICLES_PER_CATEGORY = 3;

    public function index(): void
    {
        View::render('index.tpl', [
            'categories' => (new CategoryRepository())->withLatestArticles(self::ARTICLES_PER_CATEGORY),
        ]);
    }
}
