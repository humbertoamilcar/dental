<?php
require_once 'Config/Config.php';
try {
    $pdo = new PDO("mysql:host=".DB_HOST.";dbname=".DB_NAME.";charset=".DB_CHARSET, DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // 1. Tabla de Productos
    $sql1 = "CREATE TABLE IF NOT EXISTS `productos` (
      `id` int(11) NOT NULL AUTO_INCREMENT,
      `codigo` varchar(50) NOT NULL UNIQUE,
      `nombre` varchar(150) NOT NULL,
      `descripcion` varchar(255) DEFAULT '',
      `precio_venta` decimal(10,2) NOT NULL DEFAULT 0.00,
      `stock_actual` int(11) NOT NULL DEFAULT 0,
      `estado` tinyint(1) DEFAULT 1,
      `creado_en` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
      PRIMARY KEY (`id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;";
    $pdo->exec($sql1);
    echo "Tabla 'productos' creada exitosamente.<br>";

    // 2. Tabla de Kardex (Movimientos)
    $sql2 = "CREATE TABLE IF NOT EXISTS `kardex` (
      `id` int(11) NOT NULL AUTO_INCREMENT,
      `id_producto` int(11) NOT NULL,
      `tipo_movimiento` enum('Entrada','Salida') NOT NULL,
      `cantidad` int(11) NOT NULL,
      `precio_unitario` decimal(10,2) NOT NULL,
      `tipo_documento` varchar(50) NOT NULL, -- Boleta, Factura, Guia, Ajuste, etc.
      `numero_documento` varchar(50) NOT NULL,
      `id_pago` int(11) DEFAULT NULL, -- Nulo si es entrada, o si es salida independiente
      `fecha` datetime NOT NULL,
      `stock_anterior` int(11) NOT NULL,
      `stock_nuevo` int(11) NOT NULL,
      `descripcion` varchar(255) DEFAULT '',
      PRIMARY KEY (`id`),
      FOREIGN KEY (`id_producto`) REFERENCES `productos` (`id`) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;";
    $pdo->exec($sql2);
    echo "Tabla 'kardex' creada exitosamente.<br>";

    // 3. Tabla de Productos vendidos en Pagos (Detalle de pago)
    $sql3 = "CREATE TABLE IF NOT EXISTS `pago_productos` (
      `id` int(11) NOT NULL AUTO_INCREMENT,
      `id_pago` int(11) NOT NULL,
      `id_producto` int(11) NOT NULL,
      `cantidad` int(11) NOT NULL,
      `precio_unitario` decimal(10,2) NOT NULL,
      `subtotal` decimal(10,2) NOT NULL,
      PRIMARY KEY (`id`),
      FOREIGN KEY (`id_pago`) REFERENCES `pagos` (`id`) ON DELETE CASCADE,
      FOREIGN KEY (`id_producto`) REFERENCES `productos` (`id`) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;";
    $pdo->exec($sql3);
    echo "Tabla 'pago_productos' creada exitosamente.<br>";

    // Insertar algunos productos de prueba si no existen
    $check = $pdo->query("SELECT COUNT(*) FROM productos")->fetchColumn();
    if ($check == 0) {
        $stmt = $pdo->prepare("INSERT INTO productos (codigo, nombre, descripcion, precio_venta, stock_actual, estado) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute(['PROD-001', 'Cepillo Dental Orthodontic', 'Cepillo especial para ortodoncia', 15.00, 50, 1]);
        $stmt->execute(['PROD-002', 'Pasta Dental Colgate Total 12', 'Pasta dental 75ml protección total', 12.50, 40, 1]);
        $stmt->execute(['PROD-003', 'Enjuague Bucal Listerine Cool Mint', 'Enjuague bucal 250ml menta fresca', 18.00, 30, 1]);
        $stmt->execute(['PROD-004', 'Hilo Dental Oral-B Essential Floss', 'Hilo dental encerado 50 metros', 9.00, 60, 1]);
        
        // Registrar entradas iniciales en el Kardex
        $db_products = $pdo->query("SELECT id, precio_venta, stock_actual FROM productos")->fetchAll(PDO::FETCH_ASSOC);
        $stmtKardex = $pdo->prepare("INSERT INTO kardex (id_producto, tipo_movimiento, cantidad, precio_unitario, tipo_documento, numero_documento, fecha, stock_anterior, stock_nuevo, descripcion) VALUES (?, 'Entrada', ?, ?, 'Guia', 'G-001', NOW(), 0, ?, 'Inventario Inicial')");
        foreach ($db_products as $p) {
            $stmtKardex->execute([$p['id'], $p['stock_actual'], $p['precio_venta'], $p['stock_actual']]);
        }
        echo "Productos de prueba e inventario inicial registrados.<br>";
    }

} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>
