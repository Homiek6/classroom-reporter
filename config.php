<?php

session_start();

const DB_PATH = __DIR__ . '/database/database.sqlite';

// jednoduche nacitani trid ze slozky src
spl_autoload_register(function ($class) {
    $file = __DIR__ . '/src/' . $class . '.php';

    if (file_exists($file)) {
        require $file;
    }
});
