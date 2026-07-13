<?php
$pdo = new PDO('mysql:host=localhost;dbname=dental;charset=utf8mb4', 'root', '12345678');
$stmt = $pdo->query('SHOW CREATE TABLE usuarios');
$row = $stmt->fetch(PDO::FETCH_ASSOC);
echo $row['Create Table'];
?>
