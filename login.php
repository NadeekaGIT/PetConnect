<?php
session_start();
include 'admin/conn.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = mysqli_real_escape_string($mysqli, $_POST['username']);
    $password = $_POST['password']; // raw password

    // Get the user record by username
    $sql = "SELECT * FROM users WHERE username = '$username'";
    $result = $mysqli->query($sql);

    if ($result && $result->num_rows === 1) {
        $user = $result->fetch_assoc();

        // Verify the hashed password
        if (password_verify($password, $user['password'])) {
            $_SESSION['username'] = $username;
            header("Location: adopt.php");
            exit();
        }
    }

    // If no match or password fails → redirect back with error
    header("Location: userlogin.php?error=Invalid username or password!");
    exit();
}
?>
