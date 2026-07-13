<?php
$host = 'localhost';
$dbname = 'dental';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->exec("ALTER TABLE pacientes ADD COLUMN foto VARCHAR(255) DEFAULT 'default.png'");
    echo "Columna foto agregada con éxito.";
} catch (PDOException $e) {
    if (strpos($e->getMessage(), 'Duplicate column name') !== false) {
        echo "La columna foto ya existe.";
    } else {
        echo "Error: " . $e->getMessage();
    }
}
?>
