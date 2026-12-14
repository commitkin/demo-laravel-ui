<?php
register_shutdown_function(static function () {
    $case = PHPUnit\Framework\TestCase::class;
    if (!class_exists($case, false)) {
        return;
    }
    $file = (new ReflectionClass($case))->getFileName();
    $expected = realpath(__DIR__.'/../vendor/phpunit/phpunit/src/Framework/TestCase.php');
    printf("Child PHPUnit %s, loaded %s, SHA256 %s, final maxAttempts %s\n",
        PHPUnit\Runner\Version::id(), $file, hash_file('sha256', $file),
        method_exists($case, 'maxAttempts') && (new ReflectionMethod($case, 'maxAttempts'))->isFinal() ? 'yes' : 'no');
    if ($file !== $expected) {
        throw new RuntimeException('Unexpected TestCase path');
    }
});
register_shutdown_function(static function () {
    $root = realpath(__DIR__.'/../vendor/phpunit/phpunit');
    $files = [];
    foreach (new RecursiveIteratorIterator(new RecursiveDirectoryIterator($root, FilesystemIterator::SKIP_DOTS)) as $file) {
        $files[substr($file->getPathname(), strlen($root) + 1)] = hash_file('sha256', $file->getPathname());
    }
    ksort($files);
    printf("PHPUnit tree (%d files) SHA256 %s\n", count($files), hash('sha256', json_encode($files, JSON_THROW_ON_ERROR)));
});
