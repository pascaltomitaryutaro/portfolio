<?php
$dsn = "mysql:host=localhost;dbname=eldb;charset=utf8mb4";
$username = "root";
$password = "admin";
$pdo = new PDO($dsn, $username, $password);

$sql = "select id, title from categories";
$st = $pdo->query($sql);

$rows = $st->fetchAll(PDO::FETCH_OBJ);

foreach ($rows as $row) {
    echo $row->id . ":" . $row->title .  PHP_EOL;
}
