<?php
namespace App\Controllers;
use App\Models\ActorModel;

use App\Views\Display;

class ActorController extends Controller {

    public function __construct()
    {
        $actor = new ActorModel();
        parent::__construct($actor);
    }

    public function index(): void
    {
        $actor = $this->model->all(['order_by' => ['first_name'], 'direction' => ['ASC']]);
        $this->render('actors/index', ['actors' => $actor, 'title' => 'Actors']);
    }

    public function create(): void
    {
        $this->render('actors/create');
    }
    public function edit(int $id): void
    {
        $actor = $this->model->find($id);
        if (!$actor) {
            $_SESSION['warning_message'] = "Actor with the id $id can not be found.";
            $this->redirect('/actors');
        }
        $this->render('actors/edit', ['actor' => $actor]);
    }

    public function save(array $data): void
    {
        if (empty($data['first_name']))
        {
            $_SESSION['warning_message'] = "First name is required.";
            $this->redirect('/actors');
        }
        $this->model->first_name = $data['first_name'];
        if ($data["last_name"]) $this->model->last_name = $data['last_name'];
        if ($data["bio"]) $this->model->bio = $data['bio'];

        $this->model->create();
        $this->redirect('/actors');
    }

    public function update(int $id, array $data): void
    {
        $actor = $this->model->find($id);
        if (!$actor || empty($data['first_name']))
        {
            $_SESSION['warning_message'] = "All fields are required.";
            $this->redirect('/actors');
        }
        $actor->first_name = $data['first_name'];
        if ($data["last_name"]) $actor->last_name = $data['last_name'];
        if ($data["bio"]) $actor->bio = $data['bio'];

        $actor->update();
        $this->redirect('/actors');
    }

    function show(int $id): void
    {
        $actor = $this->model->find($id);
        if (!$actor) {
            $_SESSION['warning_message'] = "Actor with the id $id cannot be found.";
            $this->redirect('/actors');
        }
        $this->render('actors/show', ['actor' => $actor]);
    }

    function delete(int $id): void
    {
        $actor = $this->model->find($id);
        if ($actor) {
            $result = $actor->delete();
            echo $result;
            if ($result) {
                $_SESSION['success_message'] = 'Actor deleted successfully.';
            }
        }

        $this->redirect('/actors');
    }
}
