<?php include 'admin_nav.php'; ?>
<?php
include "conn.php";

// Fetch all pets
$sql = "SELECT pet_id, name, type, age, image, health_status, gender, created_at FROM pets ORDER BY pet_id DESC";
$result = $mysqli->query($sql);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Registered Pets</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        h2 { text-align: center; }
        table { border-collapse: collapse; width: 100%; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: center; }
        th { background-color: #f2f2f2; }
        tr:hover { background-color: #f9f9f9; }
        img { width: 80px; height: 80px; object-fit: cover; border-radius: 5px; }
        a { text-decoration: none; padding: 5px 10px; border-radius: 3px; }
        .edit { background-color: #4CAF50; color: white; }
        .delete { background-color: #f44336; color: white; }
    </style>
</head>
<body>
    <h2>Registered Pets</h2>
    <table>
        <tr>
            <th>Pet ID</th>
            <th>Name</th>
            <th>Type</th>
            <th>Age</th>
            <th>Photo</th>
            <th>Health Status</th>
            <th>Gender</th>
            <th>Added At</th>
            <th>Actions</th>
        </tr>
        <?php
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo "<tr>";
                echo "<td>" . $row['pet_id'] . "</td>";
                echo "<td>" . htmlspecialchars($row['name']) . "</td>";
                echo "<td>" . htmlspecialchars($row['type']) . "</td>";
                echo "<td>" . htmlspecialchars($row['age']) . "</td>";
                echo "<td>";
                if (!empty($row['image'])) {
                    echo "<img src='img/" . htmlspecialchars($row['image']) . "' alt='Pet Photo'>";
                } else {
                    echo "No image";
                }
                echo "</td>";
                echo "<td>" . htmlspecialchars($row['health_status']) . "</td>";
                echo "<td>" . htmlspecialchars($row['gender']) . "</td>";
                echo "<td>" . $row['created_at'] . "</td>";
                echo "<td>
                        <a class='edit' href='edit_pet.php?id=" . $row['pet_id'] . "'>Edit</a>
                        <a class='delete' href='delete_pet.php?id=" . $row['pet_id'] . "' onclick='return confirm(\"Are you sure?\");'>Delete</a>
                      </td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='9'>No pets found</td></tr>";
        }
        ?>
    </table>
    <h2><a href="add_pet.php">Add Pets</a></h2>
</body>
</html>
<?php $mysqli->close(); ?>
