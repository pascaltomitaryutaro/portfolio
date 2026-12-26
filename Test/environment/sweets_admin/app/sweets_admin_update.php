<?php
require_once("../libs/functions.php");

$id = (string)filter_input(INPUT_POST, "id");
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

$name = (string)filter_input(INPUT_POST, "name");
$name = (string)filter_input(INPUT_POST, "name");
if ($name === "") {
    die("Input error. name is required.");
}
if (mb_strlen($name) > 20) {
    die("Input error. name length > 20.");
}

$price = (string)filter_input(INPUT_POST, "price");
if ($price === "") {
    die("Input error. price is required.");
}
if (mb_strlen($price) > 5) {
    die("Input error. price length > 5.");
}
if (filter_var($price, FILTER_VALIDATE_INT) === false) {
    die("Input error. price is not int.");
}
$sweets = get_sweets();
$new_sweets = [];
foreach ($sweets as $sweet) {
    if ($sweet["id"] === $id) {
        $sweet["name"] = $name;
        $sweet["price"] = $price;
    }
    $new_sweets[] = $sweet;
}

save_sweets($new_sweets);

header("location: sweets_admin_list.php");
