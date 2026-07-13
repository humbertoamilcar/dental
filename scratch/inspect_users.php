<?php
require_once __DIR__ . '/../Config/Config.php';

try {
    $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET, DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

    echo "--- pacietes Table Columns ---\n";
    $stmt = $pdo->query("SHOW COLUMNS FROM pacientes");
    while ($row = $stmt->fetch()) {
        echo "  " . $row['Field'] . " (" . $row['Type'] . ")\n";
    }

    echo "\n--- usuarios Table Columns ---\n";
    $stmt = $pdo->query("SHOW COLUMNS FROM usuarios");
    while ($row = $stmt->fetch()) {
        echo "  " . $row['Field'] . " (" . $row['Type'] . ")\n";
    }

    echo "\n--- Sample Pacientes ---\n";
    $stmt = $pdo->query("SELECT id, nombres, apellidos, dni FROM pacientes LIMIT 5");
    print_r($stmt->fetchAll());

    echo "\n--- Sample Usuarios ---\n";
    $stmt = $pdo->query("SELECT id_usuario, nombres, apellidos, usuario, rol FROM usuarios LIMIT 5");
    print_r($stmt->fetchAll());

} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
