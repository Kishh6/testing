<?php
session_start();

if (!isset($_SESSION['patientID'])) {
    header("Location: index.html");
    exit;
}

include "db_connect.php";

$patientID = $_SESSION['patientID'];

$sql = "SELECT fullName, phone_number, email, address
        FROM Patients
        WHERE patientID = $patientID";

$result = mysqli_query($conn, $sql);
$user = mysqli_fetch_assoc($result);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Profile</title>
</head>
<body>

<h2>Edit Your Profile</h2>

<form action="update_profile.php" method="POST">
    <label>Full Name</label><br>
    <input type="text" name="fullName" value="<?php echo $user['fullName']; ?>" required><br><br>

    <label>Phone Number</label><br>
    <input type="text" name="phone_number" value="<?php echo $user['phone_number']; ?>" required><br><br>

    <label>Email</label><br>
    <input type="email" name="email" value="<?php echo $user['email']; ?>" required><br><br>

    <label>Address</label><br>
    <textarea name="address" required><?php echo $user['address']; ?></textarea><br><br>

    <button type="submit">Update</button>
</form>

<br>
<a href="user_dashboard.php">Back to Dashboard</a>

</body>
</html>
