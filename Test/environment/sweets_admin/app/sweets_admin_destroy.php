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
    die("Input error.  is not int.");
}
if (validate_exist_id($id) === false) {
    die("Input error. invalid id.");
}

$sweets = get_sweets();
$saved_sweets = [];
foreach ($sweets as $sweet) {
    if ($sweet["id"] !== $id) {
        $saved_sweets[] = $sweet;
    }
}
save_sweets($saved_sweets);

header("location: sweets_admin_list.php");