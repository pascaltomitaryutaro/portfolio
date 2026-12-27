<?php
try {
    $dsn = "mysql:host=localhost;dbname=eldb;charset=utf8mb4";
    $username = "root";
    $password = "admin";
    $pdo = new PDO($dsn, $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Invalid SQL
    $sql = "select id, title from categorie";
    $st = $pdo->query($sql); // throw PDOException
    var_dump($st);

} catch (PDOException $e) {
    echo "catch" . PHP_EOL;
    echo $e->getCode() . PHP_EOL;
    echo $e->getMessage() . PHP_EOL;
}
echo "end" . PHP_EOL;