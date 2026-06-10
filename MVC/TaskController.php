<?php

require_once __DIR__ . '/TaskModel.php';
require_once __DIR__ . '/TaskView.php';

class TaskController
{
    private TaskModel $model;
    private TaskView  $view;

    public function __construct(TaskModel $model, TaskView $view)
    {
        $this->model = $model;
        $this->view  = $view;
    }

    public function index(): void
    {
        $tasks = $this->model->all();
        $this->view->renderList($tasks);
    }

    public function store(array $data): void
    {
        $errors = $this->validateTitle($data);

        if (!empty($errors)) {
            $this->view->renderForm($errors);
            return;
        }

        $title = trim($data['title']);
        $task  = $this->model->create($title);

        echo "✔ Tarea #{$task['id']} «{$task['title']}» creada correctamente.\n\n";
        $this->index();
    }

    public function update(int $id, array $data): void
    {
        if (array_key_exists('title', $data)) {
            $errors = $this->validateTitle($data);

            if (!empty($errors)) {
                $this->view->renderErrors($errors);
                return;
            }

            $data['title'] = trim($data['title']);
        }

        $updated = $this->model->update($id, $data);

        if ($updated === null) {
            $this->view->renderErrors(["No existe ninguna tarea con id {$id}."]);
            return;
        }

        $status = $updated['done'] ? '✓' : '✗';
        echo "✔ Tarea #{$updated['id']} actualizada → [{$status}] {$updated['title']}\n\n";
        $this->index();
    }

    public function destroy(int $id): void
    {
        $deleted = $this->model->delete($id);

        if (!$deleted) {
            $this->view->renderErrors(["No existe ninguna tarea con id {$id}."]);
            return;
        }

        echo "✔ Tarea #{$id} eliminada correctamente.\n\n";
        $this->index();
    }

    private function validateTitle(array $data): array
    {
        $errors = [];

        if (!array_key_exists('title', $data) || trim($data['title']) === '') {
            $errors[] = 'El campo "title" es obligatorio y no puede estar vacío.';
        }

        return $errors;
    }
}
