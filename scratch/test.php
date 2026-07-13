<?php
$dsn = "mysql:host=localhost;dbname=trazabilidad;charset=utf8mb4";
try {
    $pdo = new PDO($dsn, "root", "12345678", [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
    $stmt = $pdo->query("DESCRIBE rol");
    $columns = $stmt->fetchAll();
    echo json_encode(["status" => "ok", "columns" => $columns]);
} catch (PDOException $e) {
    echo json_encode(["status" => "error", "message" => $e->getMessage()]);
}
?>
