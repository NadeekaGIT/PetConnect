<?php
require_once "admin/conn.php";

$type = $_GET['type'] ?? 'all';

$sql = "SELECT * FROM pets";

$valid_types = ['dog', 'cat', 'bird', 'other'];
if ($type !== 'all' && in_array($type, $valid_types)) {
    $sql .= " WHERE type = ?";
}

$sql .= " ORDER BY created_at DESC";

$stmt = $mysqli->prepare($sql);

if ($type !== 'all' && in_array($type, $valid_types)) {
    $stmt->bind_param("s", $type);
}

$stmt->execute();
$result = $stmt->get_result();

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Adopt a Pet</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="cssfile.css">
</head>
<body>
    <div class="container">
        <nav class="navbar">
            <div class="logo">PetConnect</div>
            <div class="nav-links">
                <a href="webproject.html">Home</a>
                <a href="adopt.php" class="active">Adopt</a>
                <a href="help.html">Help</a>
                <a href="webproject.html">Logout</a>
            </div>
        </nav>

        <section class="filter-section">
            <h2>Pick a pet type</h2>
            <div class="filter-buttons">
                <a href="adopt.php?type=all" class="btn <?php echo ($type == 'all') ? 'active' : ''; ?>">All</a>
                <a href="adopt.php?type=dog" class="btn <?php echo ($type == 'dog') ? 'active' : ''; ?>">Dogs</a>
                <a href="adopt.php?type=cat" class="btn <?php echo ($type == 'cat') ? 'active' : ''; ?>">Cats</a>
                <a href="adopt.php?type=bird" class="btn <?php echo ($type == 'bird') ? 'active' : ''; ?>">Birds</a>
                <a href="adopt.php?type=other" class="btn <?php echo ($type == 'other') ? 'active' : ''; ?>">Other</a>
            </div>
        </section>

        <section class="pet-gallery">
        <?php
        if ($result->num_rows > 0) {
            while ($pet = $result->fetch_assoc()) {
                echo "<div style='border:1px solid #ccc; padding:10px; margin:10px;'>";
                
                // Fix for image path. Assuming the path from the screenshot is correct.
                echo "<img src='admin/img/" . htmlspecialchars($pet['image']) . "' alt='" . htmlspecialchars($pet['name']) . "' style='width:150px; height:auto;'><br>";
                
                echo "<strong>Name:</strong> " . htmlspecialchars($pet['name']) . "<br>";
                echo "<strong>Type:</strong> " . htmlspecialchars($pet['type']) . "<br>";
                echo "<strong>Age:</strong> " . htmlspecialchars($pet['age']) . "<br>";
                echo "<strong>Gender:</strong> " . ucfirst(htmlspecialchars($pet['gender'])) . "<br>";
                
                //warning fix
                if (isset($pet['breed'])) {
                    echo "<strong>Breed:</strong> " . htmlspecialchars($pet['breed']) . "<br>";
                }
                
                echo "<strong>Health Status:</strong> " . htmlspecialchars($pet['health_status']) . "<br>";
                
                
                echo "<form action='confirm_adopt.php' method='get'>";
                echo "<input type='hidden' name='pet_id' value='" . $pet['pet_id'] . "'>";
                echo "<button type='submit' class='btn'>Adopt</button>";
                echo "</form>";
                echo "</div>";
            }
        } else {
            echo "<p>No pets available at the moment.</p>";
        }
        ?>
        </section>

        <footer class="footer">
            <div class="footer-column">
                <div class="footer-logo">PetConnect</div>
                <p style="font-size:14px; color:#666; max-width: 250px;">
                    We connect pets in need with loving homes and support animal welfare.
                </p>
                <div class="footer-social-icons"></div>
            </div>
            <div class="footer-column">
                <h4>Company</h4>
                <a href="#">About Us</a>
                <a href="#">Careers</a>
                <a href="#">Contact</a>
            </div>
            <div class="footer-column">
                <h4>Resources</h4>
                <a href="#">Adoption Guide</a>
                <a href="#">Fostering Stories</a>
                <a href="#">Success Stories</a>
            </div>
            <div class="footer-column">
                <h4>Legal</h4>
                <a href="#">Privacy Policy</a>
                <a href="#">Terms of Service</a>
            </div>
        </footer>
    </div>

    <script src="script.js"></script>
</body>
</html>