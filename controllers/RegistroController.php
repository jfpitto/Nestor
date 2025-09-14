<?php
require_once __DIR__ . '/../models/Registro.php';

class RegistroController {
    private $model;

    public function __construct($pdo) {
        $this->model = new Registro($pdo);
    }

    public function obtenerRegistros() {
        return $this->model->obtenerTodos();
    }
}
?>
