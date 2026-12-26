<?php
require_once("../libs/functions.php");

$id = (string)filter_input(INPUT_GET, "id");
if ($id === "") {
    die("Input error. id is required.");
}
if (mb_strlen($id) > 5) {
    die("Input error. id length > 5.");
}
if (filter_var($id, FILTER_VALIDATE_INT) === false) {
    die("Input error. id is not int.");
}
if (validate_exist_id($id) === false) {
    die("Input error. invalid id.");
}

# TODO 引数に$idを指定して、get_sweet_by_id 関数を呼び出す
$sweet = get_sweet_by_id($id);
?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>PHP Training</title>
</head>
<body>
    <h3>Sweets - Edit</h3>
    <hr>
    <form action="sweets_admin_update.php" method="post">
        ID: <br>
        <?php echo htmlspecialchars($sweet["id"]) ?>
        <input type="hidden" name="id" value="<?php echo htmlspecialchars($sweet['id']) ?>"/><br>
        NAME:<br>
        <input type="text" name="name" value="<?php echo htmlspecialchars($sweet['name']) ?>"/><br>
        PRICE:<br>
        <input type="number" name="price" value="<?php echo htmlspecialchars($sweet['price']) ?>"/><br>
        <input type="submit" value="UPDATE"/><br>
    </form>
</body>
</html>
