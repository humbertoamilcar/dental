<?php
$dir = new RecursiveDirectoryIterator(__DIR__ . '/..');
$iterator = new RecursiveIteratorIterator($dir);
$count = 0;
foreach ($iterator as $file) {
    if ($file->isFile() && $file->getExtension() === 'php') {
        // skip vendor/node_modules/etc if they exist
        if (strpos($file->getPathname(), 'node_modules') !== false || strpos($file->getPathname(), 'vendor') !== false) {
            continue;
        }
        $content = file_get_contents($file->getPathname());
        if (strpos($content, 'BASE_URL') !== false || strpos($content, 'base_url') !== false) {
            $count++;
            echo "Found in: " . $file->getPathname() . "\n";
            if ($count > 30) {
                echo "Truncating list...\n";
                break;
            }
        }
    }
}
