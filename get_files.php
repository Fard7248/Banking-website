<?php
$dir = __DIR__;
$exclude = ['vendor', 'node_modules', '.git', 'storage', 'bootstrap/cache'];

$iterator = new RecursiveIteratorIterator(
    new RecursiveCallbackFilterIterator(
        new RecursiveDirectoryIterator($dir, RecursiveDirectoryIterator::SKIP_DOTS),
        function ($fileInfo, $key, $iterator) use ($exclude) {
            if ($fileInfo->isDir() && in_array($fileInfo->getFilename(), $exclude)) {
                return false;
            }
            return true;
        }
    )
);

$files = [];
foreach ($iterator as $file) {
    if ($file->isFile()) {
        $path = str_replace($dir . DIRECTORY_SEPARATOR, '', $file->getPathname());
        $files[] = str_replace('\\', '/', $path);
    }
}

file_put_contents('all_files_list.txt', implode("\n", $files));
echo "Done! Found " . count($files) . " files.\n";
