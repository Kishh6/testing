<?php
session_start();
include "db_connect.php";

if (!isset($_SESSION['adminID'])) {
    header("Location: index.html");
    exit;
}

$staffID = $_POST['staffID'];
$fullName = $_POST['fullName'];
$role = $_POST['role'];
$phone = $_POST['phone_number'];
$email = $_POST['email'];
$specialization = $_POST['specialization'];

$sql = "UPDATE Staff SET
        fullName='$fullName',
        role='$role',
        phone_number='$phone',
        email='$email',
        specialization='$specialization'
        WHERE staffID='$staffID'";

if (mysqli_query($conn, $sql)) {
    header("Location: admin_dashboard.php");
} else {
    echo "Update failed";
}
