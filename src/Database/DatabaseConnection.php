<?php
namespace App\Database;
// DatabaseConnection is a singleton that manage the connection to the database
// it's a singleton because we only want one connection to the database
use PDO;

class DatabaseConnection {
    // ATTRIBUTES
    // Contain the unique instance of the PDO connection to the database
    private static ?PDO $pdo = null;

    // CONSTRUCTOR
    // Private constructor to prevent instantiation of the class
    private function __construct() {}

    // GETTERS
    // Static method to get the PDO connection to the database
    // If the connection does not exist yet, it creates it and returns it
    public static function getInstance() : PDO {
        if (self::$pdo == null) {

            $host = getenv('DATABASE_HOST');
            $dbname = getenv('MARIADB_DATABASE');
            $username = getenv('MARIADB_USER');
            $password = getenv('MARIADB_PASSWORD');

            // Create the PDO object to connect to the mariaDB(mySQL) database
            self::$pdo = new PDO("mysql:host=" . $host . ";dbname=" . $dbname . ";charset=utf8mb4", $username, $password);

            // Set the error mode to exceptions (if not set, PDO will fail withou saying anything)
            self::$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            // Set the default fetch mode to associative array (so that we can access the columns by their name)
            self::$pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

        }
        // Return the PDO connection to the database
        return self::$pdo;
    }
}