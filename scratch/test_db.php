<?php
require_once __DIR__ . '/../Config/Config.php';

try {
    $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET, DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

    echo "--- Connection successful ---\n\n";

    // 1. Total row counts
    foreach (['citas', 'pacientes', 'usuarios', 'rol'] as $table) {
        try {
            $stmt = $pdo->query("SELECT COUNT(*) as cnt FROM $table");
            $row = $stmt->fetch();
            echo "Table '$table' has " . $row['cnt'] . " rows.\n";
        } catch (Exception $e) {
            echo "Table '$table' error: " . $e->getMessage() . "\n";
        }
    }
    echo "\n";

    // 2. Schema of citas
    echo "--- Schema of 'citas' table ---\n";
    $stmt = $pdo->query("DESCRIBE citas");
    while ($row = $stmt->fetch()) {
        echo "  " . $row['Field'] . " - " . $row['Type'] . " - Null: " . $row['Null'] . " - Key: " . $row['Key'] . "\n";
    }
    echo "\n";

    // 3. Schema of usuarios
    echo "--- Schema of 'usuarios' table ---\n";
    $stmt = $pdo->query("DESCRIBE usuarios");
    while ($row = $stmt->fetch()) {
        echo "  " . $row['Field'] . " - " . $row['Type'] . " - Null: " . $row['Null'] . " - Key: " . $row['Key'] . "\n";
    }
    echo "\n";

    // 4. Sample Citas
    echo "--- Sample 'citas' rows ---\n";
    $stmt = $pdo->query("SELECT * FROM citas LIMIT 5");
    $citas = $stmt->fetchAll();
    print_r($citas);
    echo "\n";

    // 5. Sample Usuarios
    echo "--- Sample 'usuarios' rows ---\n";
    $stmt = $pdo->query("SELECT id_usuario, nombres, apellidos, rol FROM usuarios LIMIT 5");
    $usuarios = $stmt->fetchAll();
    print_r($usuarios);
    echo "\n";

    // 6. Test the exact getCitas SQL
    echo "--- Running getCitas() query ---\n";
    $sql = "SELECT c.*, p.nombres AS paciente_nombres, p.apellidos AS paciente_apellidos, p.fecha_nacimiento, u.nombres AS odontologo_nombres, u.apellidos AS odontologo_apellidos 
            FROM citas c
            INNER JOIN pacientes p ON c.id_paciente = p.id
            INNER JOIN usuarios u ON c.id_odontologo = u.id_usuario";
    $stmt = $pdo->query($sql);
    $results = $stmt->fetchAll();
    echo "Query returned " . count($results) . " results.\n";
    print_r($results);

} catch (PDOException $e) {
    echo "Database Error: " . $e->getMessage() . "\n";
}
