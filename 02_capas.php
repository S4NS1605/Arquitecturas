<?php
class Product {
    public function __construct(
        public int $id,
        public string $name,
        public float $price
    ) {}
}

class ProductRepository {
    public function findAll() { return []; }
    public function save(Product $product) {
        echo "Producto guardado";
    }
}

class CreateProductUseCase {
    public function __construct(private ProductRepository $repo) {}

    public function execute(Product $product) {
        if($product->price <= 0) {
            throw new Exception("Precio inválido");
        }
        $this->repo->save($product);
    }
}
?>