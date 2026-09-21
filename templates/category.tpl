{extends file="layout.tpl"}

{block name=title}{$category.name|escape} — Блог{/block}

{block name=content}
    <section class="category">
        <h1 class="category__title">{$category.name|escape}</h1>
        {if $category.description}
            <p class="category__description">{$category.description|escape}</p>
        {/if}

        <form class="sort" method="get">
            <label class="sort__label" for="sort">Сортировка:</label>
            <select class="sort__select" id="sort" name="sort" onchange="this.form.submit()">
                {foreach $sorts as $option}
                    <option value="{$option->value}"{if $option === $sort} selected{/if}>{$option->label()}</option>
                {/foreach}
            </select>
            <noscript><button class="sort__submit" type="submit">Применить</button></noscript>
        </form>

        <div class="cards">
            {foreach $articles->items as $article}
                {include file="partials/article-card.tpl"}
            {foreachelse}
                <p>В этой категории пока нет статей.</p>
            {/foreach}
        </div>

        {include file="partials/pagination.tpl" paginator=$articles}
    </section>
{/block}
