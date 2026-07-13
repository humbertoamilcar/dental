<?php
require_once 'c:\xampp\htdocs\dental\Config\Config.php';
try {
    $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET, DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $stmt = $pdo->query("ALTER TABLE servicios ADD COLUMN estado INT DEFAULT 1 AFTER descripcion");
    echo "Columna estado añadida exitosamente.";
} catch (PDOException $e) {
    if (strpos($e->getMessage(), 'Duplicate column name') !== false) {
        echo "La columna estado ya existe.";
    } else {
        echo "Error: " . $e->getMessage();
    }
}
?>
