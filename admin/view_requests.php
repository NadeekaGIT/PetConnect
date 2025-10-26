<?php include 'admin_nav.php'; ?>
<?php
require_once "conn.php";

// Fetch all requests with user and pet details
$sql = "SELECT r.request_id, r.user_id, r.pet_id, r.status, r.created_at,
               u.username, u.first_name, u.last_name,
               p.name AS pet_name, p.type AS pet_type
        FROM requests r
        LEFT JOIN users u ON r.user_id = u.user_id
        LEFT JOIN pets p ON r.pet_id = p.pet_id
        ORDER BY r.created_at DESC";

$result = $mysqli->query($sql);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Adoption Requests</title>
    <style>
        body { font-family: Arial; margin: 20px; }
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: center; }
        th { background-color: #f2f2f2; }
        tr:hover { background-color: #f9f9f9; }
        .btn { padding: 5px 10px; margin: 2px; border: none; cursor: pointer; border-radius: 3px; }
        .accept { background-color: #4CAF50; color: white; }
        .decline { background-color: #f44336; color: white; }
    </style>
</head>
<body>
    <h2>Adoption Requests</h2>
    <table>
        <tr>
            <th>Request ID</th>
            <th>User</th>
            <th>Pet</th>
            <th>Status</th>
            <th>Requested At</th>
            <th>Action</th>
        </tr>
        <?php
        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()){
                echo "<tr>";
                echo "<td>" . $row['request_id'] . "</td>";
                echo "<td>" . htmlspecialchars($row['username']) . " (" . htmlspecialchars($row['first_name']) . " " . htmlspecialchars($row['last_name']) . ")</td>";
                echo "<td>" . htmlspecialchars($row['pet_name']) . " (" . htmlspecialchars($row['pet_type']) . ")</td>";
                echo "<td>" . htmlspecialchars($row['status']) . "</td>";
                echo "<td>" . $row['created_at'] . "</td>";
                echo "<td>";
                if($row['status'] == 'pending'){
                    echo "<a href='update_request.php?id=" . $row['request_id'] . "&action=approved' class='btn accept'>Accept</a>";
                    echo "<a href='update_request.php?id=" . $row['request_id'] . "&action=declined' class='btn decline'>Decline</a>";
                } else {
                    echo "-";
                }
                echo "</td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='7'>No adoption requests found.</td></tr>";
        }
        ?>
    </table>
</body>
</html>
