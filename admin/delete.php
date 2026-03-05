<?php
session_start();
if(!isset($_SESSION['admin'])){
    header("Location: login.php");
}

$type = $_GET['type'];
$cat  = $_GET['cat'];
$name = $_GET['name'];

$path = "../uploads/$type/$cat/$name";

if(file_exists($path)){
    unlink($path);
}

header("Location: upload.php");
