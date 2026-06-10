<?php

class TaskModel
{
    private array $tasks = [];
    private int $nextId = 1;

    public function all(): array
    {
        return array_values($this->tasks);
    }

    public function find(int $id): ?array
    {
        return $this->tasks[$id] ?? null;
    }

    public function create(string $title): array
    {
        $task = [
            'id'    => $this->nextId,
            'title' => $title,
            'done'  => false,
        ];

        $this->tasks[$this->nextId] = $task;
        $this->nextId++;

        return $task;
    }

    public function update(int $id, array $data): ?array
    {
        if (!isset($this->tasks[$id])) {
            return null;
        }

        if (array_key_exists('title', $data)) {
            $this->tasks[$id]['title'] = $data['title'];
        }

        if (array_key_exists('done', $data)) {
            $this->tasks[$id]['done'] = (bool) $data['done'];
        }

        return $this->tasks[$id];
    }

    public function delete(int $id): bool
    {
        if (!isset($this->tasks[$id])) {
            return false;
        }

        unset($this->tasks[$id]);
        return true;
    }
}
