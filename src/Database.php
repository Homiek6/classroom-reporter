<?php

class Database
{
    private static $pdo = null;

    public static function get()
    {
        // jedno pripojeni k databazi staci pro cely request
        if (self::$pdo === null) {

            self::$pdo = new PDO('sqlite:' . DB_PATH);

            // chyby z databaze se pak lip hledaji
            self::$pdo->setAttribute(
                PDO::ATTR_ERRMODE,
                PDO::ERRMODE_EXCEPTION
            );

            // u SQLite si foreign keys zapinam rucne
            self::$pdo->exec('PRAGMA foreign_keys = ON');
        }

        return self::$pdo;
    }
}
