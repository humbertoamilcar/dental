<?php
$host = 'localhost';
$user = 'root';
$pass = '12345678';
$db = 'dental';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // 1. Check if users table exists, if not, import trazabilidad.sql
    $stmt = $pdo->query("SHOW TABLES LIKE 'usuarios'");
    if (!$stmt->fetch()) {
        echo "Importing trazabilidad.sql...\n";
        $sqlFile = __DIR__ . '/trazabilidad.sql';
        if (file_exists($sqlFile)) {
            $sql = file_get_contents($sqlFile);
            $pdo->exec($sql);
            echo "trazabilidad.sql imported successfully.\n";
        } else {
            echo "Error: trazabilidad.sql not found.\n";
            exit;
        }
    } else {
        echo "Base tables already exist.\n";
    }

    // 2. Add Dental Tables
    $dentalSql = "
    CREATE TABLE IF NOT EXISTS pacientes (
        id INT(11) NOT NULL AUTO_INCREMENT,
        dni VARCHAR(20) NOT NULL,
        nombres VARCHAR(100) NOT NULL,
        apellidos VARCHAR(100) NOT NULL,
        telefono VARCHAR(20),
        correo VARCHAR(150),
        direccion VARCHAR(255),
        fecha_nacimiento DATE,
        historial_medico TEXT,
        estado TINYINT(1) DEFAULT 1,
        creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY (id)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

    CREATE TABLE IF NOT EXISTS citas (
        id INT(11) NOT NULL AUTO_INCREMENT,
        id_paciente INT(11) NOT NULL,
        id_odontologo INT(11) NOT NULL,
        fecha DATE NOT NULL,
        hora TIME NOT NULL,
        motivo VARCHAR(255),
        estado ENUM('Pendiente', 'Confirmada', 'Cancelada', 'Realizada') DEFAULT 'Pendiente',
        creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY (id)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

    CREATE TABLE IF NOT EXISTS odontogramas (
        id INT(11) NOT NULL AUTO_INCREMENT,
        id_paciente INT(11) NOT NULL,
        id_cita INT(11) DEFAULT NULL,
        datos_json LONGTEXT CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL,
        creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY (id)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

    CREATE TABLE IF NOT EXISTS pagos (
        id INT(11) NOT NULL AUTO_INCREMENT,
        id_paciente INT(11) NOT NULL,
        id_cita INT(11) DEFAULT NULL,
        monto DECIMAL(10,2) NOT NULL,
        metodo_pago ENUM('Efectivo', 'Tarjeta', 'Transferencia', 'Otro') DEFAULT 'Efectivo',
        fecha_pago DATETIME NOT NULL,
        estado ENUM('Pendiente', 'Completado', 'Anulado') DEFAULT 'Completado',
        creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY (id)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
    ";

    $pdo->exec($dentalSql);
    echo "Dental tables created successfully.\n";

    // 3. Add ODONTOLOGO role if it doesn't exist
    $stmt = $pdo->query("SELECT id_rol FROM rol WHERE descripcion = 'ODONTOLOGO'");
    if (!$stmt->fetch()) {
        $pdo->exec("INSERT INTO rol (descripcion, logo, estado) VALUES ('ODONTOLOGO', 'odontologo.png', 1)");
        echo "ODONTOLOGO role added.\n";
    } else {
        echo "ODONTOLOGO role already exists.\n";
    }

} catch (PDOException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
?>
