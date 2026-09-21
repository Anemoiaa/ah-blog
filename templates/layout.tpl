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
        {categories}
        <nav class="header__nav">
            {foreach $menuCategories as $menuCategory}
                <a class="header__link{if isset($activeCategory) && $activeCategory == $menuCategory.slug} header__link--active{/if}"
                   href="/category/{$menuCategory.slug|escape:'url'}">{$menuCategory.name|escape}</a>
            {/foreach}
        </nav>
    </div>
</header>
<main class="container">
    {block name=content}{/block}
</main>
</body>
</html>
