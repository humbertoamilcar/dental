<?php
define('BASE_PATH', dirname(__DIR__));

session_start();
$_SESSION["activo"] = true;
$_SESSION["rol"] = "Administrador"; // Probemos como Administrador
$_SESSION["id_usuario"] = 1;
$_SESSION["nombre"] = "Admin";
$_SESSION["apellidos"] = "User";

require_once BASE_PATH . '/Config/Config.php';
require_once BASE_PATH . '/Config/App/Autoload.php';

// Cargar el controlador de Citas
require_once BASE_PATH . '/Controllers/Citas.php';

$citas = new Citas();
$citas->listarEventos();
