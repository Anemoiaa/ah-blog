<article class="card">
    <a href="/article/{$article.slug|escape:'url'}">
        {if $article.image}
            <img class="card__image" src="{$article.image|escape}" alt="{$article.title|escape}" loading="lazy">
        {/if}
        <h3 class="card__title">{$article.title|escape}</h3>
    </a>
    <div class="card__meta">
        <time datetime="{$article.published_at|date_format:'%Y-%m-%d'}">{$article.published_at|date_format:'%d.%m.%Y'}</time>
        <span>{$article.views} просмотров</span>
    </div>
    {if $article.description}
        <p class="card__description">{$article.description|escape}</p>
    {/if}
</article>
