<?php
$pdo = new PDO('mysql:host=localhost;dbname=dental', 'root', '12345678');
$pdo->exec("CREATE TABLE IF NOT EXISTS accesos_pacientes (id INT AUTO_INCREMENT PRIMARY KEY, id_paciente INT NOT NULL, fecha_acceso DATETIME DEFAULT CURRENT_TIMESTAMP, FOREIGN KEY (id_paciente) REFERENCES pacientes(id) ON DELETE CASCADE)");
echo 'OK';
?>
