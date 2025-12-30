<?php
session_start();
include "db_connect.php";

if (!isset($_SESSION['adminID'])) {
    header("Location: index.html");
    exit;
}

// Collect POST data
$fullName = $_POST['fullName'];
$role = $_POST['role'];
$phone = $_POST['phone_number'];
$email = $_POST['email'];
$specialization = $_POST['specialization'];

// Insert into Staff table
$sql = "INSERT INTO Staff (fullName, role, phone_number, email, specialization) 
        VALUES ('$fullName', '$role', '$phone', '$email', '$specialization')";

if (mysqli_query($conn, $sql)) {
    header("Location: admin_dashboard.php");
} else {
    echo "Failed to add staff: " . mysqli_error($conn);
}
