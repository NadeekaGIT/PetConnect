<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: ../adminlogin.php");
    exit();
}
?>
<?php
// admin_nav.php
?>
<style>
.navbar {
    background-color: #333;
    overflow: hidden;
    padding: 10px 20px;
}
.navbar a {
    float: left;
    color: white;
    text-align: center;
    padding: 10px 15px;
    text-decoration: none;
    font-weight: bold;
    transition: 0.3s;
}
.navbar a:hover {
    background-color: #ddd;
    color: black;
}
.navbar a.active {
    background-color: #4CAF50;
    color: white;
}
</style>

<div class="navbar">
    <a href="view_users.php">Users</a>
    <a href="view_pets.php">Pets</a>
    <a href="view_requests.php">Requests</a>
</div>
