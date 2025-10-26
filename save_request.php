<?php
require_once "admin/conn.php";

$user_id = $_POST['user_id'] ?? 0;
$pet_id = $_POST['pet_id'] ?? 0;

if ($user_id && $pet_id) {
    $stmt = $mysqli->prepare("INSERT INTO requests (user_id, pet_id, status, created_at) VALUES (?, ?, 'pending', NOW())");
    $stmt->bind_param("ii", $user_id, $pet_id);

    if ($stmt->execute()) {
        echo "<script>alert('Pet Requested successfully!'); window.location='adopt.php';</script>";
    } else {
        echo "Database error: " . $mysqli->error;
    }
    $stmt->close();
} else {
    echo "Missing information!";
}
?>
