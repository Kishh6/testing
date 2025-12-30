<?php
session_start();

if (!isset($_SESSION['reset_email'])) {
    header("Location: index.html");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Reset Password</title>
</head>
<body>

<h2>Reset Password</h2>

<form action="update_password.php" method="POST">
    <label>New Password</label><br>
    <input type="password" name="password" required><br><br>

    <label>Confirm Password</label><br>
    <input type="password" name="confirm" required><br><br>

    <button type="submit">Update Password</button>
</form>

</body>
</html>
