<?php

$actorCards = "";
foreach ($actors as $actor) {
    $actorCards .= <<<HTML
    <div class="author-card">
        <div class="author-card-info">
            <h2 class="author-card-name">{$actor->first_name} {$actor->last_name}</h2>
            <p class="author-card-bio">{$actor->bio}</p>
        </div>

        <div class="author-card-actions">
            <form method="post" action="/actors/edit">
                <input type="hidden" name="id" value="{$actor->id}">
                <button type="submit" name="btn-edit" title="Edit"><i class="fa fa-edit"></i></button>
            </form>
            <form method="post" action="/actors">
                <input type="hidden" name="id" value="{$actor->id}">
                <input type="hidden" name="_method" value="DELETE">
                <button type="submit" name="btn-del" title="Delete"><i class="fa fa-trash trash"></i></button>
            </form>
        </div>
    </div>
    HTML;
}

$html = <<<HTML
    <h1>Actors</h1>
    <div class="authors-header">
        <form class="table-header" method="post" action="/actors/create">
            <button type="submit" name="btn-plus" title="New">
                <i class="fa fa-plus plus"></i>
            </button>
        </form>
    </div>

    <div class="authors-grid">
        %s
    </div>
HTML;

echo sprintf($html, $actorCards);
