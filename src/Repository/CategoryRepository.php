<?php

declare(strict_types=1);

namespace App\Repository;

use PDO;

final class CategoryRepository extends Repository
{
    public function all(): array
    {
        return $this->pdo->query('SELECT * FROM categories ORDER BY name')->fetchAll();
    }

    public function withLatestArticles(int $perCategory): array
    {
        $stmt = $this->pdo->prepare(
            'SELECT c.id AS category_id, c.slug AS category_slug, c.name AS category_name,
                    r.id, r.slug, r.title, r.description, r.image, r.views, r.published_at
             FROM (
                 SELECT a.id, a.slug, a.title, a.description, a.image, a.views, a.published_at, ac.category_id,
                        ROW_NUMBER() OVER (PARTITION BY ac.category_id ORDER BY a.published_at DESC, a.id DESC) AS rn
                 FROM articles a
                 JOIN article_category ac ON ac.article_id = a.id
             ) r
             JOIN categories c ON c.id = r.category_id
             WHERE r.rn <= :limit
             ORDER BY c.name, r.rn'
        );
        $stmt->bindValue('limit', $perCategory, PDO::PARAM_INT);
        $stmt->execute();

        $categories = [];
        foreach ($stmt->fetchAll() as $row) {
            $id = $row['category_id'];
            $categories[$id] ??= [
                'id'       => $id,
                'slug'     => $row['category_slug'],
                'name'     => $row['category_name'],
                'articles' => [],
            ];
            unset($row['category_id'], $row['category_slug'], $row['category_name']);
            $categories[$id]['articles'][] = $row;
        }

        return array_values($categories);
    }

    public function findBySlug(string $slug): ?array
    {
        $stmt = $this->pdo->prepare('SELECT * FROM categories WHERE slug = :slug');
        $stmt->execute(['slug' => $slug]);

        return $stmt->fetch() ?: null;
    }

    public function findByArticle(int $articleId): array
    {
        $stmt = $this->pdo->prepare(
            'SELECT c.* FROM categories c
             JOIN article_category ac ON ac.category_id = c.id
             WHERE ac.article_id = :article_id
             ORDER BY c.name'
        );
        $stmt->execute(['article_id' => $articleId]);

        return $stmt->fetchAll();
    }
}
