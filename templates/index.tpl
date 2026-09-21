{extends file="layout.tpl"}

{block name=content}
    {foreach $categories as $category}
        <section class="category">
            <div class="category__head">
                <h2 class="category__title">{$category.name|escape}</h2>
                <a class="category__all" href="/category/{$category.slug|escape:'url'}">Все статьи</a>
            </div>

            <div class="cards">
                {foreach $category.articles as $article}
                    {include file="partials/article-card.tpl"}
                {/foreach}
            </div>
        </section>
    {foreachelse}
        <p>Статей пока нет.</p>
    {/foreach}
{/block}
