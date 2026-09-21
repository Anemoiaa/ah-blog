<?php

declare(strict_types=1);

namespace App\Core;

use App\Repository\CategoryRepository;
use Smarty\Smarty;
use Smarty\Template;

final class View
{
    private static ?Smarty $smarty = null;

    /**
     * @param array<string, mixed> $data
     */
    public static function render(string $template, array $data = []): void
    {
        $smarty = self::smarty();
        $smarty->assign($data);
        $smarty->display($template);
    }

    private static function smarty(): Smarty
    {
        if (self::$smarty !== null) {
            return self::$smarty;
        }

        $smarty = new Smarty();
        $smarty->setTemplateDir(BASE_PATH . '/templates/');
        $smarty->setCompileDir(BASE_PATH . '/var/smarty/compile');
        $smarty->setCacheDir(BASE_PATH . '/var/smarty/cache');

        $smarty->registerPlugin(
            Smarty::PLUGIN_FUNCTION,
            'categories',
            static function (array $params, Template $template): string {
                $template->assign('menuCategories', (new CategoryRepository())->all());

                return '';
            },
        );

        return self::$smarty = $smarty;
    }
}
