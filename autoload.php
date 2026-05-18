<?php

spl_autoload_register(function (string $class): void {
    $dirs = [
        __DIR__ . '/src/',
        __DIR__ . '/',
    ];

    foreach (glob(__DIR__ . '/src/*.php') as $file) {
        require_once $file;
    }

    echo "Неможливо завантажити клас: {$class}\n";
});
