<?php
include "conn.php";

if (!isset($_GET['id'])) {
    die("Pet ID not provided.");
}

$pet_id = intval($_GET['id']);

// Optionally, delete the image file
$result = $mysqli->query("SELECT image FROM pets WHERE pet_id=$pet_id");
if ($result->num_rows == 1) {
    $row = $result->fetch_assoc();
    if (!empty($row['image']) && file_exists("img/".$row['image'])) {
        unlink("img/".$row['image']);
    }
}

// Delete the pet from DB
if ($mysqli->query("DELETE FROM pets WHERE pet_id=$pet_id")) {
    header("Location: view_pets.php");
    exit;
} else {
    echo "Error deleting pet: " . $mysqli->error;
}
?>
