<?php
$host = 'localhost';  // Usually 'localhost' or 'sqlXXX.infinityfree.com'
$dbname = 'if0_41651405_automoschitto';  // YOUR ACTUAL DATABASE NAME
$username = 'if0_41651405';  // Your database username
$password = 'xrbslia0el';  // Your database password

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}
?>