<?php
require_once "../src/ProductRepository.php";

if(!isset($_GET['id'])){
    header("Location: index.php");
    exit;
}

$repo = new ProductRepository();
$repo->delete($_GET['id']);

header("Location: index.php");
exit;
