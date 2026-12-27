<?php
$dsn = "mysql:host=localhost;dbname=eldb;charset=utf8mb4";
$username = "root";
$password = "admin";
$pdo = new PDO($dsn, $username, $password);

$sql = "delete from categories where id = 4";
$count = $pdo->exec($sql);
echo "Count: $count" . PHP_EOL;