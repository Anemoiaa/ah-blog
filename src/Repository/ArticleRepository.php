<?php

declare(strict_types=1);

namespace App\Repository;

use App\Core\Paginator;
use App\Enum\ArticleSort;
use PDO;

final class ArticleRepository extends Repository
{
    public function paginateByCategory(int $categoryId, ArticleSort $sort, int $page, int $perPage): Paginator
    {
        $stmt = $this->pdo->prepare('SELECT COUNT(*) FROM article_category WHERE category_id = :category_id');
        $stmt->execute(['category_id' => $categoryId]);
        $total = (int) $stmt->fetchColumn();

        $orderBy = match ($sort) {
            ArticleSort::DateDesc  => 'a.published_at DESC, a.id DESC',
            ArticleSort::DateAsc   => 'a.published_at ASC, a.id ASC',
            ArticleSort::ViewsDesc => 'a.views DESC, a.id DESC',
            ArticleSort::ViewsAsc  => 'a.views ASC, a.id ASC',
        };

        $stmt = $this->pdo->prepare(
            "SELECT a.id, a.slug, a.title, a.description, a.image, a.views, a.published_at
             FROM articles a
             JOIN article_category ac ON ac.article_id = a.id
             WHERE ac.category_id = :category_id
             ORDER BY {$orderBy}
             LIMIT :limit OFFSET :offset"
        );
        $stmt->bindValue('category_id', $categoryId, PDO::PARAM_INT);
        $stmt->bindValue('limit', $perPage, PDO::PARAM_INT);
        $stmt->bindValue('offset', ($page - 1) * $perPage, PDO::PARAM_INT);
        $stmt->execute();

        return new Paginator($stmt->fetchAll(), $total, $page, $perPage);
    }
}
