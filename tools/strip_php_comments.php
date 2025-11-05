<?php
declare(strict_types=1);

function stripPhpCommentsFromString(string $code): string {
    $tokens = token_get_all($code);
    $output = '';
    foreach ($tokens as $token) {
        if (is_array($token)) {
            [$id, $text] = $token;
            if ($id === T_COMMENT || $id === T_DOC_COMMENT) {
                // drop PHP comments
                $output .= str_repeat("\n", substr_count($text, "\n"));
                continue;
            }
            $output .= $text;
        } else {
            $output .= $token;
        }
    }
    return $output;
}

function processDir(string $dir): void {
    $rii = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($dir, FilesystemIterator::SKIP_DOTS));
    foreach ($rii as $file) {
        /** @var SplFileInfo $file */
        if (!$file->isFile()) { continue; }
        $ext = strtolower(pathinfo($file->getFilename(), PATHINFO_EXTENSION));
        if ($ext !== 'php') { continue; }
        $path = $file->getPathname();
        $code = file_get_contents($path);
        if ($code === false) { continue; }
        $stripped = stripPhpCommentsFromString($code);
        if ($stripped !== $code) {
            file_put_contents($path, $stripped);
        }
    }
}

$base = dirname(__DIR__);
$targets = [
    $base . DIRECTORY_SEPARATOR . 'logic',
    $base . DIRECTORY_SEPARATOR . 'screens',
    $base . DIRECTORY_SEPARATOR . 'component',
];

foreach ($targets as $t) {
    if (is_dir($t)) { processDir($t); }
}

echo "Done stripping PHP comments.\n";


