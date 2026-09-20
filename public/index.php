<?php

declare(strict_types=1);
use Smarty\Smarty;

const BASE_PATH = __DIR__ . '/..';

require BASE_PATH . '/vendor/autoload.php';

$smarty = new Smarty();

$smarty->setTemplateDir(BASE_PATH . '/templates/');
$smarty->setCompileDir(BASE_PATH . '/var/smarty/compile');
$smarty->setCacheDir(BASE_PATH . '/var/smarty/cache');

$smarty->assign('name', 'Ned');
$smarty->display('index.tpl');
?>
