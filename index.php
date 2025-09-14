<?php
require_once 'config.php';
require_once 'controllers/RegistroController.php';

$controller = new RegistroController($pdo);
$registros = $controller->obtenerRegistros();

include 'views/header.php';
include 'views/dashboard.php';
include 'views/footer.php';
?>
