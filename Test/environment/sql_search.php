<?php
$dsn = "mysql:host=localhost;dbname=eldb;charset=utf8mb4";
$username = "root";
$password = "admin";
$pdo = new PDO($dsn, $username, $password);
$pdo->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);

$id = filter_input(INPUT_GET, "id");
$sql = "select id, title from categories where id = :id";
$st = $pdo->prepare($sql);
$st->bindValue(":id", $id, PDO::PARAM_INT);
$st->execute();
?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>SQL Injection Sample</title>
</head>
<body>
    <h3>Search</h3>
    <hr>
    <ul>
    <?php foreach($st as $row) { ?>
    <li><?= htmlspecialchars($row["title"]) ?></li>
    <?php }?>
    </ul>
</body>
</html>