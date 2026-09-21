{extends file="layout.tpl"}

{block name=title}{$article.title|escape} — Блог{/block}

{block name=content}
    <article class="article">
        <header class="article__header">
            {if $categories}
                <div class="article__categories">
                    {foreach $categories as $category}
                        <a class="article__category" href="/category/{$category.slug|escape:'url'}">{$category.name|escape}</a>
                    {/foreach}
                </div>
            {/if}

            <h1 class="article__title">{$article.title|escape}</h1>

            <div class="article__meta">
                <time datetime="{$article.published_at|date_format:'%Y-%m-%d'}">{$article.published_at|date_format:'%d.%m.%Y'}</time>
                <span>{$article.views} просмотров</span>
            </div>

            {if $article.description}
                <p class="article__lead">{$article.description|escape}</p>
            {/if}
        </header>

        {if $article.image}
            <img class="article__image" src="{$article.image|escape}" alt="{$article.title|escape}">
        {/if}

        {* body хранится в БД как HTML и выводится без экранирования: контент доверенный (сиды/редакция) *}
        <div class="article__body">{$article.body}</div>
    </article>

    {if $similar}
        <section class="similar">
            <h2 class="similar__title">Похожие статьи</h2>
            <div class="cards">
                {foreach $similar as $article}
                    {include file="partials/article-card.tpl"}
                {/foreach}
            </div>
        </section>
    {/if}
{/block}
