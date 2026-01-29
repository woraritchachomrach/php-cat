<?php
// config.php
declare(strict_types=1);

$host = "localhost";
$db   = "cat_db";
$user = "root";
$pass = ""; // ใส่รหัสผ่านของคุณ
$charset = "utf8mb4";

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";

$options = [
  PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
  PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
  PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
  $pdo = new PDO($dsn, $user, $pass, $options);
} catch (PDOException $e) {
  http_response_code(500);
  exit("DB connection failed: " . htmlspecialchars($e->getMessage()));
}
