<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{block name=title}Блог{/block}</title>
    <link rel="stylesheet" href="/assets/css/app.css">
</head>
<body>
<header class="header">
    <div class="container">
        <a class="header__logo" href="/">Блог</a>
        {$activeCategory = $activeCategory|default:''}
        {include file="partials/menu.tpl" caching cache_lifetime=3600 cache_id="menu|{$activeCategory|default:'none'}"}
    </div>
</header>
<main class="container">
    {block name=content}{/block}
</main>
</body>
</html>
