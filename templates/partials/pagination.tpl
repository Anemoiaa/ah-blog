{if $paginator->hasPages()}
    <nav class="pagination" aria-label="Страницы">
        {for $p = 1 to $paginator->pages}
            {if $p == $paginator->page}
                <span class="pagination__item pagination__item--active" aria-current="page">{$p}</span>
            {else}
                <a class="pagination__item" href="?sort={$sort->value}&amp;page={$p}">{$p}</a>
            {/if}
        {/for}
    </nav>
{/if}
