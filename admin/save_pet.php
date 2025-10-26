<?php
include "conn.php";
// get form data
$name = $mysqli->real_escape_string($_POST['name']);
$type = $mysqli->real_escape_string($_POST['type']);
$age = $mysqli->real_escape_string($_POST['age']);
$gender = $mysqli->real_escape_string($_POST['gender']);
$health_status = $mysqli->real_escape_string($_POST['health_status']);

// handle image upload
$target_dir = "img/"; // folder to save images
$image_file = $_FILES['image']['name'];
$target_file = $target_dir . basename($image_file);

if(move_uploaded_file($_FILES['image']['tmp_name'], $target_file)){
    // save pet info in database
    $sql = "INSERT INTO pets (name, type, age, gender, health_status, image, created_at)
            VALUES ('$name', '$type', '$age', '$gender', '$health_status', '$image_file', NOW())";

    if($mysqli->query($sql)){
        echo "Pet added successfully!";
    } else {
        echo "Error: " . $mysqli->error;
    }
} else {
    echo "Failed to upload image.";
}

$mysqli->close();
?>
