<?php
require_once "admin/conn.php";
session_start();

// For now, assume user is logged in and user_id stored in session
$user_id = $_SESSION['user_id'] ?? 1;
$pet_id = $_GET['pet_id'] ?? 0;

// fetch pet details
$pet = null;
if ($pet_id) {
    $sql = "SELECT * FROM pets WHERE pet_id = $pet_id";
    $result = $mysqli->query($sql);
    $pet = $result->fetch_assoc();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Confirm Adoption</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<div class="form-container">
    <?php if ($pet): ?>
        <h1>Confirm Adoption</h1>
        <p>You are requesting to adopt: <strong><?php echo htmlspecialchars($pet['name']); ?></strong></p>
        <form action="save_request.php" method="post">
            <input type="hidden" name="pet_id" value="<?php echo $pet['pet_id']; ?>">
            <input type="hidden" name="user_id" value="<?php echo $user_id; ?>">
            <button type="submit" class="btn">Confirm Adoption</button>
        </form>
    <?php else: ?>
        <p>Pet not found!</p>
    <?php endif; ?>
</div>
</body>
</html>
