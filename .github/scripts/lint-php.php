<?php

declare(strict_types=1);

$root = dirname(__DIR__, 2);
$iterator = new RecursiveIteratorIterator(
    new RecursiveDirectoryIterator($root, FilesystemIterator::SKIP_DOTS)
);
$count = 0;

foreach ($iterator as $file) {
    if (!$file->isFile() || strtolower($file->getExtension()) !== 'php') {
        continue;
    }

    $path = $file->getPathname();
    if (str_contains($path, DIRECTORY_SEPARATOR . '.git' . DIRECTORY_SEPARATOR)) {
        continue;
    }
    if (str_contains($path, DIRECTORY_SEPARATOR . 'html2pdf' . DIRECTORY_SEPARATOR)) {
        continue;
    }

    $source = file_get_contents($path);
    if ($source === false) {
        fwrite(STDERR, "Unable to read {$path}." . PHP_EOL);
        exit(1);
    }

    try {
        token_get_all($source, TOKEN_PARSE);
    } catch (ParseError $error) {
        fwrite(STDERR, $path . ': ' . $error->getMessage() . PHP_EOL);
        exit(1);
    }

    $count++;
}

echo "Linted {$count} PHP files." . PHP_EOL;
