<?php
// Database config - PDO (OOP)
// --- student code start ---
$db_host = 'localhost';
$db_name = 'st_alphonsus_school';
$db_user = 'root';
$db_pass = '';
$dsn = "mysql:host=$db_host;dbname=$db_name;charset=utf8mb4";
$options = array(
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
);
try {
    $pdo = new PDO($dsn, $db_user, $db_pass, $options);
} catch (PDOException $e) {
    die('Connection failed: ' . $e->getMessage());
}
// --- student code end ---
?>
