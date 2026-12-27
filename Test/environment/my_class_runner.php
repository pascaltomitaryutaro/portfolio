<?php
require_once("MySubClass.php");

$mySubClass = new MySubClass("Hello");
$mySubClass->myMethod("Andy"); #=> Hello Andy
$mySubClass->myMethod2(); #=> Hello World!

