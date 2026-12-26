<?php
require_once("../libs/functions.php");

$sweets = get_sweets();
?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>PHP Training</title>
</head>
<body>
    <h3>Sweets - List</h3>
    <hr>
    <table border="1">
        <tr>
            <th>ID</th>
            <th>NAME</th>
            <th>PRICE</th>
            <th>EDIT</th>
            <th>DESTROY</th>
        </tr>
        <?php foreach ($sweets as $sweet) { ?>
        <tr>
            <td><?php echo htmlspecialchars($sweet["id"]); ?></td>
            <td><?php echo htmlspecialchars($sweet["name"]); ?></td>
            <td><?php echo htmlspecialchars($sweet["price"]); ?></td>
            <td><a href="sweets_admin_edit.php?id=<?php echo htmlspecialchars($sweet['id']); ?>">EDIT</a></td>
            <td>
                <form action="sweets_admin_destroy.php" method="post">
                    <input type="hidden" name="id" value="<?php echo htmlspecialchars($sweet["id"]); ?>">
                    <input type="submit" value="DESTROY">
                </form>
            </td>
        </tr>
        <?php } ?>
    </table>
    <hr>
    <a href="sweets_admin_create.php">CREATE</a>
</body>
</html>
