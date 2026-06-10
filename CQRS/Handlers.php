<?php

class CreateProductHandler
{
    public function __invoke(CreateProductCommand $command): void
    {
        echo "Producto creado: {$command->name} - \${$command->price}\n";
    }
}

class UpdateProductHandler
{
    public function __invoke(UpdateProductCommand $command): void
    {
        echo "Producto #{$command->id} actualizado: {$command->name} - \${$command->price}\n";
    }
}
