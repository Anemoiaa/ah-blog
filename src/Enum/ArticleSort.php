<?php

declare(strict_types=1);

namespace App\Enum;

enum ArticleSort: string
{
    case DateDesc = 'date_desc';
    case DateAsc = 'date_asc';
    case ViewsDesc = 'views_desc';
    case ViewsAsc = 'views_asc';

    public function label(): string
    {
        return match ($this) {
            self::DateDesc  => 'Сначала новые',
            self::DateAsc   => 'Сначала старые',
            self::ViewsDesc => 'Сначала популярные',
            self::ViewsAsc  => 'Сначала непопулярные',
        };
    }
}
