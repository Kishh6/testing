<!DOCTYPE html>
<html>
<head>
    <title>Forgot Password</title>
</head>
<body>

<h2>Forgot Password</h2>

<form action="verify_email.php" method="POST">
    <label>Select Account Type</label><br>
    <select name="role" required>
        <option value="">-- Select --</option>
        <option value="user">User</option>
        <option value="admin">Admin</option>
    </select><br><br>

    <label>Email</label><br>
    <input type="email" name="email" required><br><br>

    <button type="submit">Verify</button>
</form>

<a href="index.html">Back to Login</a>

</body>
</html>
