<?php
 include "admin/conn.php";
/*error_reporting(E_ALL);
ini_set('display_errors', 1);

// Correct path to conn.php inside admin folder
require_once __DIR__ . '/admin/conn.php';

// Check if connection variable exists
$db = null;
if (isset($conn) && $conn instanceof mysqli) {
    $db = $conn;
} elseif (isset($mysqli) && $mysqli instanceof mysqli) {
    $db = $mysqli;
} else {
    // fallback if conn.php didn't define one
    $db = new mysqli("localhost", "root", "", "pet_rescue");
    if ($db->connect_error) {
        die("Connection failed: " . $db->connect_error);
    }
}

// Check for POST request
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: userregister.html');
    exit;
} */

// Get form data
$first_name = trim($_POST['first_name'] ?? '');
$last_name  = trim($_POST['last_name'] ?? '');
$username   = trim($_POST['username'] ?? '');
$password   = $_POST['password'] ?? '';
$email      = trim($_POST['email'] ?? '');
$address    = trim($_POST['address'] ?? '');
$gender     = trim($_POST['gender'] ?? '');
$birth_date = trim($_POST['birth_date'] ?? '');

// Validation
$errors = [];
if ($username === '') $errors[] = 'Username is required';
if ($password === '') $errors[] = 'Password is required';
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Valid email is required';
if (!in_array($gender, ['male','female','other'])) $errors[] = 'Valid gender is required';
if ($birth_date === '') $errors[] = 'Birth date is required';

if (!empty($errors)) {
    echo "<script>alert('Error:\\n" . implode("\\n", $errors) . "'); window.history.back();</script>";
    exit;
}

// Check for existing username
$stmt = $mysqli->prepare("SELECT user_id FROM users WHERE username = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
$stmt->store_result();
if ($stmt->num_rows > 0) {
    echo "<script>alert('Username already exists!'); window.history.back();</script>";
    exit;
}
$stmt->close();

// Hash the password
$hashed_password = password_hash($password, PASSWORD_BCRYPT);

// Insert new user
$sql = "INSERT INTO users (username, password, first_name, last_name, email, Address, gender, birth_date, created_at)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW())";
$stmt = $mysqli->prepare($sql);
$stmt->bind_param("ssssssss", $username, $hashed_password, $first_name, $last_name, $email, $address, $gender, $birth_date);

if ($stmt->execute()) {
    echo "<script>alert('Registration successful!'); window.location.href='userlogin.php';</script>";
} else {
    echo "<script>alert('Database error: " . addslashes($stmt->error) . "'); window.history.back();</script>";
}

$stmt->close();
$mysqli->close();
?>
