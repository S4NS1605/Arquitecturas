<?php
class ApiGateway {
    public function route($service) {
        $services = [
            "users" => "http://localhost:8001",
            "orders" => "http://localhost:8002",
            "payments" => "http://localhost:8003"
        ];

        if(!isset($services[$service])) {
            return "Servicio no encontrado";
        }

        echo "Redirigiendo a: " . $services[$service];
    }
}
?>