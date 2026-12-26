<?php

function get_sweets()
{
    $fp = fopen("../data/sweets.csv", "r");
    $sweets = [];
    $line = fgetcsv($fp);
    while ($line !== false) {
        $sweet = ["id" => $line[0], "name" => $line[1], "price" => $line[2]];
        $sweets[] = $sweet;
        $line = fgetcsv($fp);    
    }
    fclose($fp);
    return $sweets;
}

function get_sweet_by_id($id)
{
    $sweets = get_sweets();
    foreach ($sweets as $sweet) {
        if ($sweet["id"] === $id) {
            return $sweet;
        }
    }
    return false;
}

function save_sweets($sweets)
{
    $fp = fopen("../data/sweets.csv", "w");
    foreach($sweets as $sweet) {
        $id = $sweet["id"];
        $name = $sweet["name"];
        $price = $sweet["price"];
        $line = "$id,$name,$price" . PHP_EOL;
        fwrite($fp, $line);
    }
    fclose($fp);
}

function validate_exist_id($id)
{
    $sweets = get_sweets();
    foreach ($sweets as $sweet) {
        if ($sweet["id"] === $id) {
            return true;
        }
    }
    return false;
}