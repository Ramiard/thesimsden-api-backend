<?php
require_once __DIR__ . '/../src/Database/DatabaseConnection.php';
$pdo = DatabaseConnection::getInstance();
if ($pdo->getAttribute(PDO::ATTR_CONNECTION_STATUS)) {
    echo "Connected to the mariadb dockerised container!\n";
} else {
    echo "Could not connect to database!\n";
}