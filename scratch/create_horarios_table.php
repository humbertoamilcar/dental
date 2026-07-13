<?php
require_once 'Config/Config.php';
try {
    $pdo = new PDO("mysql:host=".DB_HOST.";dbname=".DB_NAME.";charset=".DB_CHARSET, DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $sql = "CREATE TABLE IF NOT EXISTS `horarios` (
      `id` int(11) NOT NULL AUTO_INCREMENT,
      `id_usuario` bigint(20) UNSIGNED NOT NULL,
      `dia` varchar(20) NOT NULL,
      `hora_inicio` time NOT NULL,
      `hora_fin` time NOT NULL,
      `estado` tinyint(1) DEFAULT 1,
      PRIMARY KEY (`id`),
      FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id_usuario`) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;";

    $pdo->exec($sql);
    echo "Tabla 'horarios' creada exitosamente.";
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>
