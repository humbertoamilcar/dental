<?php
$lines = file(__DIR__ . '/../Views/Templates/header.php');
foreach ($lines as $i => $line) {
    if (strpos($line, 'app-calendar') !== false || strpos($line, 'calendar') !== false) {
        echo ($i + 1) . ": " . trim($line) . "\n";
    }
}
