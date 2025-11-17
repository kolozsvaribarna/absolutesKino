<?php
namespace App\Controllers;
use App\Models\FilmsModel;

class FilmController extends Controller {

    public function __construct()
    {
        $film = new FilmsModel;
        parent::__construct($film);
    }

    public function index(): void
    {
        $films = $this->model->all(['order_by' => ['title'], 'direction' => ['ASC']]);
        $this->render('films/index', ['films' => $films, 'title' => 'Films']);
    }

    public function filter(): void
    {
        $filters = [];

        // Studio (single)
        if (!empty($_GET['studio'])) {
            $filters['studio_id'] = (int) $_GET['studio'];
        }

        // Language (EN/HU etc)
        if (!empty($_GET['language'])) {
            $filters['language'] = strtoupper(substr($_GET['language'], 0, 2));
        }

        // Subtitles checkbox (1)
        if (isset($_GET['subtitles'])) {
            // If the checkbox is present, treat as TRUE (1)
            $filters['subtitles'] = 1;
        }

        // Actors (multi checkbox)
        if (!empty($_GET['actors']) && is_array($_GET['actors'])) {
            $actorIds = array_map('intval', $_GET['actors']);
            if (!empty($actorIds)) {
                $filters['actor_id'] = $actorIds;
            }
        }

        // Directors (multi checkbox)
        if (!empty($_GET['directors']) && is_array($_GET['directors'])) {
            $directorIds = array_map('intval', $_GET['directors']);
            if (!empty($directorIds)) {
                $filters['director_id'] = $directorIds;
            }
        }

        // Genres (multi checkbox)
        if (!empty($_GET['genres']) && is_array($_GET['genres'])) {
            $genreIds = array_map('intval', $_GET['genres']);
            if (!empty($genreIds)) {
                $filters['genre_id'] = $genreIds;
            }
        }

        // Fetch filtered films
        $films = $this->model->filter(
            $filters,
            [
                'order_by' => ['title'],
                'direction' => ['ASC']
            ]
        );

        // Render view
        $this->render('films/index', [
            'films' => $films,
            'title' => 'Kino - Films'
        ]);
    }




    public function create(): void
    {
        $this->render('films/create');
    }

    public function edit(int $id): void
    {
        $film = $this->model->find($id);
        if (!$film) {
            $_SESSION['warning_message'] = "Film with the id $id can not be found.";
            $this->redirect('/films');
        }
        $this->render('films/edit', ['film' => $film]);
    }

    public function save(array $data): void
    {
        if (empty($data['title'])
            || empty($data['length'])
            || empty($data['poster_url'])
            || empty($data['language'])
            || empty($data['release_year'])
            || empty($data['studio_id'])

            || empty($data['genres'])
            || empty($data['directors'])
            || empty($data['actors']))
        {
            $_SESSION['warning_message'] = "All fields are required.";
            $this->redirect('/films');
        }
        $this->model->title = $data['title'];
        $this->model->length = $data['length'];
        $this->model->poster_url = $data['poster_url'];
        $this->model->language = $data['language'];
        $this->model->subtitles = boolval($data['subtitles']);
        $this->model->release_year = $data['release_year'];
        $this->model->studio_id = $data['studio_id'];

        $filmId = $this->model->create();

        $this->model->saveFilmActors($filmId, $data['actors']);
        $this->model->saveFilmGenres($filmId, $data['genres']);
        $this->model->saveFilmDirectors($filmId, $data['directors']);

        $this->redirect('/films');
    }

    public function update(int $id, array $data): void
    {
        $film = $this->model->find($id);
        if (!$film
        || empty($data['title'])
        || empty($data['length'])
        || empty($data['poster_url'])
        || empty($data['language'])
        || empty($data['release_year'])
        || empty($data['studio_id'])
        || empty($data['directors'])
        || empty($data['genres'])
        || empty($data['actors']))
        {
            $_SESSION['warning_message'] = "All fields are required.";
            $this->redirect('/films');
        }

        $film->id = $id;
        $film->title = $data['title'];
        $film->length = $data['length'];
        $film->poster_url = $data['poster_url'];
        $film->language = $data['language'];
        $film->subtitles = boolval($data['subtitles']);
        $film->release_year = $data['release_year'];
        $film->studio_id = $data['studio_id'];

        $this->model->editFilmActors($id, $data['actors']);
        $this->model->editFilmGenres($id, $data['genres']);
        $this->model->editFilmDirectors($id, $data['directors']);

        $film->update();
        $this->redirect('/films');
    }

    function show(int $id): void
    {
        $film = $this->model->find($id);
        if (!$film) {
            $_SESSION['warning_message'] = "Film with the id $id cannot be found.";
            $this->redirect('/films');
        }
        $this->render('films/show', ['film' => $film]);
    }

    function delete(int $id): void
    {
        $film = $this->model->find($id);
        if ($film) {
            $result = $film->delete();
            echo $result;
            if ($result) {
                $_SESSION['success_message'] = 'Film deleted successfully.';
            }
        }

        $this->redirect('/films');
    }
}
