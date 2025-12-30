<?php
session_start();
include "db_connect.php";

if (!isset($_SESSION['adminID'])) {
    header("Location: index.html");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add New Staff</title>
</head>
<body>
<h2>Add New Staff</h2>

<form action="insert_staff.php" method="POST">
    Full Name:<br>
    <input type="text" name="fullName" required><br><br>

    Role:<br>
    <select name="role" required>
        <option value="Clerk">Clerk</option>
        <option value="Dental Surgery Assistant">Dental Surgery Assistant</option>
        <option value="Dentist">Dentist</option>
    </select><br><br>

    Phone Number:<br>
    <input type="text" name="phone_number"><br><br>

    Email:<br>
    <input type="email" name="email"><br><br>

    Specialization:<br>
    <input type="text" name="specialization"><br><br>

    <button type="submit">Add Staff</button>
</form>

<a href="admin_dashboard.php">Back to Dashboard</a>

</body>
</html>
