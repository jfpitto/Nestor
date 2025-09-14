<?php
class Registro {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function obtenerTodos() {
        $stmt = $this->pdo->query("SELECT * FROM registros ORDER BY fecha_entrada DESC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>
