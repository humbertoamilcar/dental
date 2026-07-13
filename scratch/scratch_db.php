<?php
require_once 'c:\xampp\htdocs\dental\Config\Config.php';
$pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET, DB_USER, DB_PASS);
$stmt = $pdo->query("DESCRIBE servicios");
$result = $stmt->fetchAll(PDO::FETCH_ASSOC);
print_r($result);
