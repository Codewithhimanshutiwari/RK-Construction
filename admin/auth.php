<?php
session_start();

$admin_user = "admin";
$admin_pass = "admin123"; // change later

if($_POST['username'] == $admin_user && $_POST['password'] == $admin_pass){
    $_SESSION['admin'] = true;
    header("Location: dashboard.php");
} else {
    echo "<script>alert('Invalid Login'); window.location='login.php';</script>";
}
