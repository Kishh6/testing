<?php
session_start();
include "db_connect.php";

if (!isset($_SESSION['adminID'])) {
    header("Location: index.html");
    exit;
}

if (!isset($_GET['staffID'])) {
    header("Location: admin_dashboard.php");
    exit;
}

$staffID = $_GET['staffID'];

// Delete the staff
$sql = "DELETE FROM Staff WHERE staffID = '$staffID'";

if (mysqli_query($conn, $sql)) {
    header("Location: admin_dashboard.php");
    exit;
} else {
    echo "Failed to delete staff: " . mysqli_error($conn);
}
