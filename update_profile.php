<?php
session_start();

if (!isset($_SESSION['patientID'])) {
    header("Location: index.html");
    exit;
}

include "db_connect.php";

$patientID = $_SESSION['patientID'];

$fullName = $_POST['fullName'];
$phone = $_POST['phone_number'];
$email = $_POST['email'];
$address = $_POST['address'];

$sql = "UPDATE Patients
        SET fullName='$fullName',
            phone_number='$phone',
            email='$email',
            address='$address'
        WHERE patientID = $patientID";

if (mysqli_query($conn, $sql)) {
    $_SESSION['fullName'] = $fullName; // update session name
    header("Location: user_dashboard.php");
} else {
    echo "Update failed.";
}
