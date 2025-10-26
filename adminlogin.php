<?php
session_start();
require_once 'admin/conn.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $mysqli->real_escape_string($_POST['username']);
    $password = $mysqli->real_escape_string($_POST['password']);

    $sql = "SELECT * FROM admin WHERE username = '$username' AND password = '$password'";
    $res = $mysqli->query($sql);

    if ($res && $res->num_rows === 1) {
        $_SESSION['admin'] = $username;
        header("Location: admin/admin_nav.php");
        exit();
    } else {
        header("Location: adminloginform.php?error=Invalid username or password!");
        exit();
    }
}
?>
