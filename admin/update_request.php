<?php
require_once "conn.php";

$request_id = $_GET['id'] ?? 0;
$action = $_GET['action'] ?? '';

if($request_id && in_array($action, ['approved','declined'])){
    $stmt = $mysqli->prepare("UPDATE requests SET status=? WHERE request_id=?");
    $stmt->bind_param("si", $action, $request_id);
    if($stmt->execute()){
        echo "<script>alert('Request updated successfully!'); window.location='view_requests.php';</script>";
    } else {
        echo "Database error: " . $mysqli->error;
    }
    $stmt->close();
} else {
    echo "Invalid request!";
}
?>
