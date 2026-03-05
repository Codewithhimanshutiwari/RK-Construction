<?php
session_start();
if(!isset($_SESSION['admin'])){
    header("Location: login.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Dashboard</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="sidebar">
    <h2>RC Rana Admin</h2>
    <a href="dashboard.php">Dashboard</a>
    <a href="upload.php">Upload Media</a>
    <a href="logout.php">Logout</a>
</div>

<div class="main">
    <h1>Welcome Admin 👋</h1>
    <p>From here you can upload images & videos for your website.</p>
</div>

</body>
</html>
