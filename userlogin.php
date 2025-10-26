<?php
session_start();
$error = $_GET['error'] ?? '';  // get error message if redirected back
?>
<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="cssfile.css">
    <title>Login</title>
</head>
<body>
    <div class="login-container">
        <div class="logo">Login to Your Account</div>
        <h2>Login</h2>
        <form action="login.php" method="post">
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" required>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
            </div>
            <button type="submit" class="btn-login">Log In</button>
        </form>
        <?php if ($error): ?>
            <p style="color:red;"><?php echo htmlspecialchars($error); ?></p>
        <?php endif; ?>
    </div>
</body>
</html>
