<?php
require_once 'Config/Config.php';
try {
    $pdo = new PDO("mysql:host=".DB_HOST.";dbname=".DB_NAME.";charset=".DB_CHARSET, DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Agregar columnas a la tabla de pagos
    $sql = "ALTER TABLE `pagos` 
            ADD COLUMN IF NOT EXISTS `tipo_documento` varchar(50) DEFAULT 'Ticket', 
            ADD COLUMN IF NOT EXISTS `num_documento` varchar(50) DEFAULT ''";
    $pdo->exec($sql);
    echo "Tabla 'pagos' modificada con éxito (se añadieron 'tipo_documento' y 'num_documento').<br>";
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>
