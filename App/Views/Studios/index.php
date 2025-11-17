<?php

$studioCards = "";
foreach ($studios as $studio) {
    $studioCards .= <<<HTML
    <div class="author-card">
        <!-- Info -->
        <div class="author-card-info">
            <h2 class="author-card-name">{$studio->name}</h2>
        </div>

        <!-- Actions -->
        <div class="author-card-actions">
            <form method="post" action="/studios/edit">
                <input type="hidden" name="id" value="{$studio->id}">
                <button type="submit" name="btn-edit" title="Edit"><i class="fa fa-edit"></i></button>
            </form>
            <form method="post" action="/studios">
                <input type="hidden" name="id" value="{$studio->id}">
                <input type="hidden" name="_method" value="DELETE">
                <button type="submit" name="btn-del" title="Delete"><i class="fa fa-trash trash"></i></button>
            </form>
        </div>
    </div>
    HTML;
}

$html = <<<HTML
    <h1>Studios</h1>
    <div class="authors-header">
        <form class="table-header" method="post" action="/studios/create">
            <button type="submit" name="btn-plus" title="New">
                <i class="fa fa-plus plus"></i>
            </button>
        </form>
    </div>

    <div class="authors-grid">
        %s
    </div>
HTML;

echo sprintf($html, $studioCards);
