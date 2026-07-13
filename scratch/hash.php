<?php
$texto = "melisa";

// Generar hash SHA-256
$hash = hash('SHA256', $texto);

echo $hash;