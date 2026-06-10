<?php

require_once __DIR__ . '/CommandBus.php';
require_once __DIR__ . '/CreateProductCommand.php';
require_once __DIR__ . '/UpdateProductCommand.php';
require_once __DIR__ . '/Handlers.php';

$bus = new CommandBus();

$bus->register(CreateProductCommand::class, new CreateProductHandler());
$bus->register(UpdateProductCommand::class, new UpdateProductHandler());

$bus->dispatch(new CreateProductCommand('Teclado', 49.99));
$bus->dispatch(new UpdateProductCommand(1, 'Teclado Mecánico', 79.99));

try {
    $bus->dispatch(new stdClass());
} catch (RuntimeException $e) {
    echo "Error: {$e->getMessage()}\n";
}
