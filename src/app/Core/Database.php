<?php
// Database: gives one shared connection to PostgreSQL.

class Database
{
    // The connection, created the first time it's needed
    private static $pdo = null;

    // Get the connection
    public static function get()
    {
        if (self::$pdo === null) {
            // NEW PDO(): PHP CLASS THAT CONNECTS TO A DATABASE (ADDRESS, USER, PASSWORD, OPTIONS)
            // GETENV(): READS A VALUE FROM THE ENVIRONMENT (OUR .ENV FILE)
            self::$pdo = new PDO(
                'pgsql:host=' . getenv('DB_HOST') . ';dbname=' . getenv('DB_NAME'),
                getenv('DB_USER'),
                getenv('DB_PASS'),
                [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // SQL ERRORS STOP THE SCRIPT
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // ROWS AS ['COLUMN' => VALUE]
                    PDO::ATTR_EMULATE_PREPARES   => false,                  // REAL PREPARED STATEMENTS
                ]
            );
        }
        return self::$pdo;
    }
}
