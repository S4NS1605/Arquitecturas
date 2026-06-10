<?php

require_once __DIR__ . '/TaskModel.php';
require_once __DIR__ . '/TaskView.php';
require_once __DIR__ . '/TaskController.php';

$model      = new TaskModel();
$view       = new TaskView();
$controller = new TaskController($model, $view);

echo "\n▶ 1. Formulario de creación\n";
$view->renderForm();

echo "▶ 2. Intentar crear tarea con título vacío\n";
$controller->store(['title' => '   ']);

echo "▶ 3. Crear tareas válidas\n";
$controller->store(['title' => 'Comprar leche']);
$controller->store(['title' => 'Estudiar patrones MVC']);
$controller->store(['title' => 'Hacer ejercicio']);
$controller->store(['title' => 'Leer un capítulo del libro']);

echo "▶ 4. Listado inicial (todas pendientes)\n";
$controller->index();

echo "▶ 5. Completar tareas #1 y #3\n";
$controller->update(1, ['done' => true]);
$controller->update(3, ['done' => true]);

echo "▶ 6. Actualizar título de tarea #2\n";
$controller->update(2, ['title' => 'Estudiar patrones MVC y CQRS']);

echo "▶ 7. Intentar actualizar tarea #4 con título vacío\n";
$controller->update(4, ['title' => '']);

echo "▶ 8. Eliminar tarea #1\n";
$controller->destroy(1);

echo "▶ 9. Intentar eliminar tarea #99 (no existe)\n";
$controller->destroy(99);

echo "▶ 10. Listado final\n";
$controller->index();
