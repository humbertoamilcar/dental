<?php
// Script para crear la tabla pago_servicios
$host = 'localhost';
$db   = 'dental';
$user = 'root';
$pass = '12345678';

$pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$sql = "CREATE TABLE IF NOT EXISTS `pago_servicios` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_pago` int(11) NOT NULL,
  `id_servicio` int(11) NOT NULL,
  `cantidad` int(11) NOT NULL DEFAULT 1,
  `precio_unitario` decimal(10,2) NOT NULL,
  `subtotal` decimal(10,2) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `id_pago` (`id_pago`),
  KEY `id_servicio` (`id_servicio`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;";

$pdo->exec($sql);
echo "✅ Tabla <b>pago_servicios</b> creada correctamente.<br>";

// Verificar si ya existe la tabla pago_productos (para referencia)
$check = $pdo->query("SHOW TABLES LIKE 'pago_productos'")->fetchAll();
if ($check) {
    echo "✅ Tabla <b>pago_productos</b> también existe.<br>";
}

echo "<br><b>Listo.</b>";
?>
