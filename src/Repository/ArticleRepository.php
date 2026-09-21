<?php

declare(strict_types=1);

namespace App\Repository;

use App\Core\Paginator;
use App\Enum\ArticleSort;
use PDO;

final class ArticleRepository extends Repository
{
    public function findBySlug(string $slug): ?array
    {
        $stmt = $this->pdo->prepare('SELECT * FROM articles WHERE slug = :slug');
        $stmt->execute(['slug' => $slug]);

        return $stmt->fetch() ?: null;
    }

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

    public function findSimilar(int $articleId, int $limit): array
    {
        $stmt = $this->pdo->prepare(
            'SELECT a.id, a.slug, a.title, a.description, a.image, a.views, a.published_at
             FROM articles a
             LEFT JOIN article_category ac
                    ON ac.article_id = a.id
                   AND ac.category_id IN (SELECT category_id FROM article_category WHERE article_id = :article_id)
             WHERE a.id <> :exclude_id
             GROUP BY a.id
             ORDER BY COUNT(ac.category_id) DESC, a.published_at DESC, a.id DESC
             LIMIT :limit'
        );
        $stmt->bindValue('article_id', $articleId, PDO::PARAM_INT);
        $stmt->bindValue('exclude_id', $articleId, PDO::PARAM_INT);
        $stmt->bindValue('limit', $limit, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll();
    }
    public function incrementViews(string $slug): bool
    {
        $stmt = $this->pdo->prepare('UPDATE articles SET views = views + 1 WHERE slug = :slug');
        $stmt->execute(['slug' => $slug]);

        return $stmt->rowCount() > 0;
    }
}
