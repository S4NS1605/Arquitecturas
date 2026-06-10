<?php

class TaskView
{
    public function renderList(array $tasks): void
    {
        echo "==============================================\n";
        echo "  LISTA DE TAREAS\n";
        echo "==============================================\n";

        if (empty($tasks)) {
            echo "  (no hay tareas registradas)\n";
            echo "==============================================\n\n";
            return;
        }

        $pending   = array_filter($tasks, fn($t) => !$t['done']);
        $completed = array_filter($tasks, fn($t) =>  $t['done']);

        if (!empty($pending)) {
            echo "\n  📋 Pendientes\n";
            echo "  ----------------------------------------------\n";
            foreach ($pending as $task) {
                printf("  ✗  [#%d] %s\n", $task['id'], $task['title']);
            }
        }

        if (!empty($completed)) {
            echo "\n  ✅ Completadas\n";
            echo "  ----------------------------------------------\n";
            foreach ($completed as $task) {
                printf("  ✓  [#%d] %s\n", $task['id'], $task['title']);
            }
        }

        echo "\n==============================================\n\n";
    }

    public function renderForm(array $errors = []): void
    {
        echo "==============================================\n";
        echo "  NUEVA TAREA\n";
        echo "==============================================\n";

        if (!empty($errors)) {
            $this->renderErrors($errors);
        }

        echo "  Rellena los datos para crear una tarea:\n\n";
        echo "  Campo requerido:\n";
        echo "    title  → texto descriptivo de la tarea (no vacío)\n";
        echo "\n  Ejemplo de llamada:\n";
        echo '    $controller->store([\'title\' => \'Mi nueva tarea\']);' . "\n";
        echo "==============================================\n\n";
    }

    public function renderErrors(array $errors): void
    {
        echo "\n  ⚠  Errores:\n";
        foreach ($errors as $error) {
            echo "     • {$error}\n";
        }
        echo "\n";
    }
}
