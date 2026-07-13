<?php
$pdo = new PDO('mysql:host=localhost;dbname=dental;charset=utf8mb4', 'root', '12345678');
try {
    $pdo->exec('ALTER TABLE usuarios DROP FOREIGN KEY fk_usuarios_empresa;');
} catch(Exception $e) {}
try {
    $pdo->exec('ALTER TABLE usuarios DROP COLUMN id_empresa;');
    echo "Columna id_empresa eliminada de usuarios.\n";
} catch(Exception $e) { echo $e->getMessage(); }
?>
