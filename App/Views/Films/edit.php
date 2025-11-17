<?php

use App\Models\GenreModel;
use App\Models\DirectorModel;
use App\Models\ActorModel;
use App\Models\StudioModel;

$html = <<<HTML
<div class="form-container">
    <h2>Edit a film</h2>
    <form method='post' action='/films' class="edit-form">
        <input type="hidden" name="_method" value="PATCH">
        <input type="hidden" name="id" value="{$film->id}">
        
        <div class="form-group">
            <label for="title">Title</label>
            <input type="text" name="title" id="title" value="{$film->title}">
        </div>
        
        <div class="form-row">
            <div class="form-group">
                <label for="length">Length (minutes)</label>
                <input type="number" min="1" name="length" id="length" value="{$film->length}">
            </div>
            
            <div class="form-group">
                <label for="studio_id">Studio</label>
                <select name="studio_id" id="studio_id">%s</select>
            </div>
            
        </div>
        
        <div class="form-row">
            <div class="form-group">
                <label for="subtitles">Subtitles</label>
                %s
            </div>
            
            <div class="form-group">
                <label for="language">Language</label>
                <input type="text" name="language" id="language" value="{$film->language}">
            </div>
            
            <div class="form-group">
                <label for="release_year">Release Year</label>
                <input type="number" name="release_year" id="release_year" value="{$film->release_year}">
            </div>
        </div>
        
        <div class="form-group">
            <label for="poster_url">Poster URL</label>
            <input type="url" name="poster_url" id="poster_url" value="{$film->poster_url}">
        </div>
        
        <div class="checkbox-group">
            <label>Directors:</label>
            <div class="checkbox-container">%s</div>
        </div>
        
         <div class="checkbox-group">
            <label>Genres:</label>
            <div class="checkbox-container">%s</div>
        </div>
        
        <div class="checkbox-group">
            <label>Actors:</label>
            <div class="checkbox-container">%s</div>
        </div>
        
        <div class="form-actions">
            <button type="submit" name="btn-update" class="btn-save"><i class="fa fa-save"></i>&nbsp;Save</button>
        </div>
    </form>
    <form method="post" action="/films">
        <div class="form-actions-back">
        <input type="hidden" name="_method" value="GET">
            <button type="submit" name="btn-cancel" class="btn-cancel"><i class="fa fa-undo"></i>&nbsp;Back</button>
        </div>
    </form>
</div>
HTML;

$studioOptions = "";
$studioModel = new StudioModel();
$studios = $studioModel->all();
foreach ($studios as $studio) {
    if ($film->studio_id == $studio->id) {
        $studioOptions .= "<option id='s". $studio->id ."' name='studio_id' value='". $studio->id ."' selected>$studio->name</option>";
    }
    else {
        $studioOptions .= "<option id='s". $studio->id ."' name='studio_id' value='". $studio->id ."'>$studio->name</option>";
    }
}

$directorOptions = "";
$directorModel = new DirectorModel();
$allDirectors = $directorModel->all();
$filmDirectors = $film->getDirectorIdList();
foreach ($allDirectors as $director) {
    if (in_array($director->id, $filmDirectors)) {
        $directorOptions .= "<div class='checkbox-item'><input type='checkbox' id='d" . $director->id . "' name='directors[]' value='" . $director->id . "' checked><label for='d" . $director->id . "'>" . $director->first_name . " " . $director->last_name . "</label></div>";
    }
    else {
        $directorOptions .= "<div class='checkbox-item'><input type='checkbox' id='d" . $director->id . "' name='directors[]' value='" . $director->id . "'><label for='d" . $director->id . "'>" . $director->first_name . " " . $director->last_name . "</label></div>";
    }
}

$actorOptions = "";
$actorModel = new ActorModel();
$allActors = $actorModel->all();
$filmActors = $film->getActorIdList();
foreach ($allActors as $actor) {
    if (in_array($actor->id, $filmActors)) {
        $actorOptions .= "<div class='checkbox-item'><input type='checkbox' id='a" . $actor->id . "' name='actors[]' value='" . $actor->id . "' checked><label for='a" . $actor->id . "'>" . $actor->first_name . " " . $actor->last_name . "</label></div>";
    }
    else {
        $actorOptions .= "<div class='checkbox-item'><input type='checkbox' id='a" . $actor->id . "' name='actors[]' value='" . $actor->id . "'><label for='a" . $actor->id . "'>" . $actor->first_name . " " . $actor->last_name . "</label></div>";
    }
}

$genreOptions = "";
$genreModel = new GenreModel();
$allGenres = $genreModel->all();
$filmGenres = $film->getGenreIdList();
foreach ($allGenres as $genre) {
    if (in_array($genre->id, $filmGenres)) {
        $genreOptions .= "<div class='checkbox-item'><input type='checkbox' id='g". $genre->id ."' name='genres[]' value='". $genre->id ."' checked><label for='g". $genre->id ."'>". $genre->name ."</label></div>";
    }
    else {
        $genreOptions .= "<div class='checkbox-item'><input type='checkbox' id='g". $genre->id ."' name='genres[]' value='". $genre->id ."'><label for='g". $genre->id ."'>". $genre->name ."</label></div>";
    }
}

$subtitle = "<input type='checkbox' name='subtitles' id='subtitles' style='margin: 0 auto 0 2vw;'>";
if ($film->subtitles == true) {
    $subtitle = "<input type='checkbox' name='subtitles' id='subtitles' checked style='margin: 0 auto 0 2vw;'>";
}

printf($html, $studioOptions, $subtitle, $directorOptions, $genreOptions, $actorOptions);
?>

<style>
    /* FORM STYLING */
    .form-container {
        width: 95vw;
        margin: 2vh auto;
        padding: 1.5rem;
        background: #fff;
        border-radius: 8px;
        box-shadow: 0 2px 4px rgba(0,0,0,0.05);
    }

    .form-container h2 {
        margin-top: 0;
        margin-bottom: 1.5rem;
        color: #3f3f3f;
        border-bottom: 1px solid #e9ecef;
        padding-bottom: 0.5rem;
    }

    .edit-form {
        display: flex;
        flex-direction: column;
        gap: 1.5rem;
    }

    .form-group {
        display: flex;
        flex-direction: column;
        gap: 0.5rem;
    }

    .form-row {
        display: flex;
        gap: 1rem;
    }

    .form-row .form-group {
        flex: 1;
    }

    label {
        font-weight: bold;
        color: #3f3f3f;
    }

    input[type="text"],
    input[type="number"],
    input[type="url"],
    select {
        padding: 0.6rem 0.8rem;
        border: 1px solid #ddd;
        border-radius: 6px;
        font-size: 1rem;
        transition: border-color 0.2s;
    }

    input[type="text"]:focus,
    input[type="number"]:focus,
    input[type="url"]:focus,
    select:focus {
        outline: none;
        border-color: #20c997;
    }

    .checkbox-group {
        display: flex;
        flex-direction: column;
        gap: 0.5rem;
    }

    .checkbox-container {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
        gap: 0.5rem;
        padding: 1rem;
        background: #f8f9fa;
        border-radius: 6px;
    }

    .checkbox-item {
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .checkbox-item input[type="checkbox"] {
        margin: 0;
    }

    .checkbox-item label {
        font-weight: normal;
        margin: 0;
    }

    .checkbox-item input[type="checkbox"]:checked {
        accent-color: #127e5f;
    }

    .checkbox-item input[type="checkbox"]:checked + label {
        color: #127e5f;
        font-weight: bold;
    }

    .form-actions {
        display: flex;
        gap: 1rem;
        justify-content: flex-end;
        margin-top: 1rem;
        padding-top: 1rem;
        border-top: 1px solid #e9ecef;
    }

    .form-actions-back {
        margin-top: -2.5rem;
    }

    .btn-save, .btn-cancel {
        padding: 0.6rem 1.2rem;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        font-size: 1rem;
        transition: background 0.25s ease, color 0.25s ease;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .btn-save {
        background: #20c997;
        color: white;
    }

    .btn-save:hover {
        background: #1aa87d;
    }

    .btn-cancel {
        background: #e0e0e0;
        color: #333;
    }

    .btn-cancel:hover {
        background: #d0d0d0;
    }

    /* Responsive adjustments */
    @media (max-width: 768px) {
        .form-row {
            flex-direction: column;
            gap: 1rem;
        }

        .checkbox-container {
            grid-template-columns: 1fr;
        }

        .form-actions {
            flex-direction: column;
        }

        .form-actions-back {
            margin-top: 1rem;
        }

        .btn-save, .btn-cancel {
            width: 100%;
            justify-content: center;
        }
    }
</style>