<?php

declare(strict_types=1);

namespace App\Core;

final class Paginator
{
    public readonly int $pages;

    public function __construct(
        public readonly array $items,
        public readonly int $total,
        public readonly int $page,
        public readonly int $perPage,
    ) {
        $this->pages = max(1, (int) ceil($total / $perPage));
    }

    public function isOutOfRange(): bool
    {
        return $this->page > $this->pages;
    }

    public function hasPages(): bool
    {
        return $this->pages > 1;
    }
}
