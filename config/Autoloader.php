<?php
declare(strict_types=1);

function registerAutoloader(string $baseDirectory): void
{
    spl_autoload_register(static function (string $class) use ($baseDirectory): void {
        foreach (['app/models', 'app/controllers'] as $directory) {
            $file = $baseDirectory . '/' . $directory . '/' . $class . '.php';
            if (is_file($file)) {
                require $file;
                return;
            }
        }
    });
}
