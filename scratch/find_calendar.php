<?php
$dir = new RecursiveDirectoryIterator(__DIR__ . '/../Views');
$iterator = new RecursiveIteratorIterator($dir);
foreach ($iterator as $file) {
    if ($file->isFile() && $file->getExtension() === 'php') {
        $content = file_get_contents($file->getPathname());
        if (strpos($content, 'app-calendar') !== false) {
            echo "Found in: " . $file->getPathname() . "\n";
        }
        if (strpos($content, 'calendar') !== false) {
            echo "Found calendar in: " . $file->getPathname() . "\n";
        }
    }
}
