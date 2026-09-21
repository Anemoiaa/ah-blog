{categories}
<nav class="header__nav">
    {foreach $menuCategories as $menuCategory}
        <a class="header__link{if $activeCategory == $menuCategory.slug} header__link--active{/if}"
           href="/category/{$menuCategory.slug|escape:'url'}">{$menuCategory.name|escape}</a>
    {/foreach}
</nav>
