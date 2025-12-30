<?php
session_start();
include "db_connect.php";

if (!isset($_SESSION['adminID'])) {
    header("Location: index.html");
    exit;
}

$staffID = $_GET['staffID'];

$sql = "SELECT * FROM Staff WHERE staffID = '$staffID'";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) !== 1) {
    echo "Staff not found";
    exit;
}

$staff = mysqli_fetch_assoc($result);
?>

<h2>Edit Staff</h2>

<form action="update_staff.php" method="POST">
    <input type="hidden" name="staffID" value="<?php echo $staff['staffID']; ?>">

    Full Name:<br>
    <input type="text" name="fullName" value="<?php echo $staff['fullName']; ?>" required><br><br>

    Role:<br>
    <select name="role">
        <option <?php if($staff['role']=="Clerk") echo "selected"; ?>>Clerk</option>
        <option <?php if($staff['role']=="Dental Surgery Assistant") echo "selected"; ?>>Dental Surgery Assistant</option>
        <option <?php if($staff['role']=="Dentist") echo "selected"; ?>>Dentist</option>
    </select><br><br>

    Phone:<br>
    <input type="text" name="phone_number" value="<?php echo $staff['phone_number']; ?>"><br><br>

    Email:<br>
    <input type="email" name="email" value="<?php echo $staff['email']; ?>"><br><br>

    Specialization:<br>
    <input type="text" name="specialization" value="<?php echo $staff['specialization']; ?>"><br><br>

    <button type="submit">Update</button>
    <a href="admin_dashboard.php">Cancel</a>
</form>
