<?php
session_start();
if(!isset($_SESSION['admin'])){
    header("Location: login.php");
}

$type = $_GET['type'];
$cat  = $_GET['cat'];
$name = $_GET['name'];
$path = "../uploads/$type/$cat/$name";

if(isset($_POST['replace'])){
    unlink($path);
    move_uploaded_file($_FILES['file']['tmp_name'], $path);
    header("Location: upload.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Media</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="main">
<h2>Replace File: <?= $name ?></h2>

<form method="POST" enctype="multipart/form-data">
    <input type="file" name="file" required>
    <button name="replace">Replace</button>
</form>

<a href="upload.php">⬅ Back</a>
</div>

</body>
</html>
