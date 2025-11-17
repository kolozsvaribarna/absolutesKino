<?php

namespace App\Routing;

use App\Controllers\ActorController;
use App\Controllers\DirectorController;
use App\Controllers\GenreController;
use App\Controllers\HomeController;
use App\Controllers\FilmController;
use App\Controllers\StudioController;

use App\Views\Display;

class Router
{
    public function handle(): void {
        $method = $_SERVER['REQUEST_METHOD'];
        $requestUri = $_SERVER['REQUEST_URI'];

        // check override
        if ($method === 'POST' && isset($_POST["_method"])) {
            $method = $_POST["_method"];
        }

        // dispatch request
        $this->dispatch($method, $requestUri);
    }

    private function dispatch(string $method, string $requestUri): void
    {
        switch ($method) {
            case 'GET':
                $this->handleGetRequests($requestUri);
                break;
            case 'POST':
                $this->handlePostRequests($requestUri);
                break;
            case 'PATCH':
                $this->handlePatchRequests($requestUri);
                break;
            case 'DELETE':
                $this->handleDeleteRequests($requestUri);
                break;
            default:
                $this->methodNotAllowed();
        }
    }

    private function handleGetRequests(string $requestUri): void
    {
        switch (parse_url($requestUri, PHP_URL_PATH)) {
            case '/':
                HomeController::index();
                return;
            case '/films':
                $filmController = new FilmController;
                //$filmController->index();
                $filmController->filter();
                $_SESSION["sql"] = true;
                return;
            case '/actors':
                $actorController = new ActorController;
                $actorController->index();
                return;
            case '/directors':
                $directorController = new DirectorController;
                $directorController->index();
                return;
            case '/genres':
                $genreController = new GenreController;
                $genreController->index();
                return;

            case '/studios':
                $studioController = new StudioController;
                $studioController->index();
                return;

            default:
                $this->notFound();
        }
    }

    private function handlePostRequests(string $requestUri): void
    {
        $data = $this->filterPostData($_POST);
        $id = $data['id'] ?? null;

        switch ($requestUri) {
            case "/films":
                if (!empty($data)) {
                    $filmController = new FilmController;
                    $filmController->save($data);
                }
                break;
            case "/films/create":
                $filmController = new FilmController;
                $filmController->create();
                break;
            case "/films/edit":
                $filmController = new FilmController;
                $filmController->edit($id);
                break;

            case "/directors":
                if (!empty($data)) {
                    $directorController = new DirectorController();
                    $directorController->save($data);
                }
                break;
            case "/directors/create":
                $directorController = new DirectorController;
                $directorController->create();
                break;
            case "/publishers/edit":
                $directorController = new DirectorController;
                $directorController->edit($id);
                break;

            case "/actors":
                if (!empty($data)) {
                    $actorController = new ActorController;
                    $actorController->save($data);
                }
                break;
            case "/actors/create":
                $actorController = new ActorController;
                $actorController->create();
                break;
            case "/actors/edit":
                $actorController = new ActorController;
                $actorController->edit($id);
                break;

            case "/genres":
                if (!empty($data)) {
                    $genreController = new GenreController;
                    $genreController->save($data);
                }
                break;
            case "/genres/create":
                $genreController = new GenreController;
                $genreController->create();
                break;
            case "/genres/edit":
                $genreController = new GenreController;
                $genreController->edit($id);
                break;

            case "/studios":
                if (!empty($data)) {
                    $studioController = new StudioController;
                    $studioController->save($data);
                }
                break;
            case "/studios/create":
                $studioController = new StudioController;
                $studioController->create();
                break;
            case "/studios/edit":
                $studioController = new StudioController;
                $studioController->edit($id);
                break;

            default:
                $this->notFound();
                break;
        }
    }

    private function handlePatchRequests(string $requestUri): void
    {
        $data = $this->filterPostData($_POST);

        switch ($requestUri) {
            case "/films":
                $id = $data['id'] ?? null;
                $filmController = new FilmController;
                $filmController->update($id, $data);
                break;

            case '/directors':
                $id = $data['id'] ?? null;
                $directorController = new DirectorController;
                $directorController->update($id, $data);
                break;

            case "/studios":
                $id = $data['id'] ?? null;
                $studioController = new StudioController;
                $studioController->update($id, $data);
                break;

            case "/genres":
                $id = $data['id'] ?? null;
                $genreController = new GenreController;
                $genreController->update($id, $data);
                break;

            case "/actors":
                $id = $data['id'] ?? null;
                $authorController = new ActorController;
                $authorController->update($id, $data);
                break;

            default:
                $this->notFound();
                break;
        }
    }

    private function handleDeleteRequests(string $requestUri): void
    {
        $data = $this->filterPostData($_POST);

        switch ($requestUri) {
            case "/films":
                $filmController = new FilmController;
                $filmController->delete((int)$data['id']);
                break;

            case "/directors":
                $directorController = new DirectorController;
                $directorController->delete((int)$data['id']);
                break;

            case "/genres":
                $genreController = new GenreController;
                $genreController->delete((int)$data['id']);
                break;

            case '/studios':
                $studioController = new StudioController;
                $studioController->delete((int)$data['id']);
                break;

            case "/actors":
                $actorController = new ActorController;
                $actorController->delete((int)$data['id']);
                break;

            default:
                $this->notFound();
                break;
        }
    }

    private function methodNotAllowed(): void
    {
        header($_SERVER["SERVER_PROTOCOL"] . ' 405 Not Found');
        Display::message("405 Method not allowed", "error");
    }

    private function notFound(): void
    {
        header($_SERVER["SERVER_PROTOCOL"] . ' 404 Not Found');
        Display::message("404 Not found", "error");
    }

    private function filterPostData(array $data): array
    {
        // Remove unnecessary keys in a clean and simple way
        $filterKeys = ['_method', 'submit', 'btn-del', 'btn-save', 'btn-edit', 'btn-plus', 'btn-update'];
        return array_diff_key($data, array_flip($filterKeys));
    }
}