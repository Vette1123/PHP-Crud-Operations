<?php
// Credentials come from the environment, never from the repo.
$dsn = getenv('DB_DSN') ?: 'mysql:dbname=testing;host=localhost;port=3306;';
$user = getenv('DB_USER') ?: 'root';
$password = getenv('DB_PASSWORD') ?: '';

// Escape anything user-supplied before it goes into HTML.
function e($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

try {
    //code...
    $db = new PDO($dsn, $user, $password, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
    $table = "task4";

    $sql = "CREATE table IF NOT EXISTS $table(
    ID INT( 11 ) AUTO_INCREMENT PRIMARY KEY,
    fname VARCHAR( 50 ) NOT NULL, 
    lname VARCHAR( 250 ) NOT NULL,
    address VARCHAR( 150 ) NOT NULL, 
    gender VARCHAR( 150 ) NOT NULL, 
    email VARCHAR( 150 ) NOT NULL, 
    password VARCHAR( 100 ) NOT NULL);";
    $db->exec($sql);
} catch (PDOException $e) {
    $e->getMessage();
}
