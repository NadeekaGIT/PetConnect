<?php
include "conn.php";

if (!isset($_GET['id'])) {
    die("Pet ID not provided.");
}

$pet_id = intval($_GET['id']);

// Fetch existing pet data using prepared statement
$stmt = $mysqli->prepare("SELECT * FROM pets WHERE pet_id = ?");
$stmt->bind_param("i", $pet_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows != 1) {
    die("Pet not found.");
}

$pet = $result->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $type = $_POST['type'];
    $age = $_POST['age'];
    $gender = $_POST['gender'];
    $health_status = $_POST['health_status'];

    // Handle image upload if any
    if (!empty($_FILES['image']['name'])) {
        $image_name = time() . "_" . basename($_FILES['image']['name']);
        move_uploaded_file($_FILES['image']['tmp_name'], "img/" . $image_name);

        // Prepared statement for update with image
        $stmt_update = $mysqli->prepare("UPDATE pets SET name=?, type=?, age=?, gender=?, health_status=?, image=? WHERE pet_id=?");
        $stmt_update->bind_param("ssisssi", $name, $type, $age, $gender, $health_status, $image_name, $pet_id);
    } else {
        // Prepared statement for update without image
        $stmt_update = $mysqli->prepare("UPDATE pets SET name=?, type=?, age=?, gender=?, health_status=? WHERE pet_id=?");
        $stmt_update->bind_param("ssissi", $name, $type, $age, $gender, $health_status, $pet_id);
    }

    if ($stmt_update->execute()) {
        header("Location: view_pets.php");
        exit;
    } else {
        echo "Error updating pet: " . $stmt_update->error;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Pet</title>
</head>
<body>
    <h2>Edit Pet</h2>
    <form method="post" enctype="multipart/form-data">
        Name: <input type="text" name="name" value="<?php echo htmlspecialchars($pet['name']); ?>" required><br><br>
        Type: <input type="text" name="type" value="<?php echo htmlspecialchars($pet['type']); ?>" required><br><br>
        Age: <input type="number" name="age" value="<?php echo htmlspecialchars($pet['age']); ?>" required><br><br>
        Gender: 
        <select name="gender" required>
            <option value="Male" <?php if($pet['gender']=='Male') echo 'selected'; ?>>Male</option>
            <option value="Female" <?php if($pet['gender']=='Female') echo 'selected'; ?>>Female</option>
        </select><br><br>
        Health Status: <input type="text" name="health_status" value="<?php echo htmlspecialchars($pet['health_status']); ?>" required><br><br>
        Photo: <input type="file" name="image"><br>
        <?php if (!empty($pet['image'])) { echo "<img src='img/".$pet['image']."' width='100'>"; } ?><br><br>
        <input type="submit" value="Update Pet">
    </form>
</body>
</html>
