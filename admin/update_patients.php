<?php
session_start();

if (!isset($_SESSION['adminID'])) {
    header("Location: ../index.html");
    exit;
}

include_once "../db_connect.php";

$patientID     = $_POST['patientID'];
$fullName      = $_POST['fullName'];
$phone_number  = $_POST['phone_number'];
$email         = $_POST['email'];
$address       = $_POST['address'];
$gender        = $_POST['gender'];

$sql = "UPDATE Patients SET
        fullName='$fullName',
        phone_number='$phone_number',
        email='$email',
        address='$address',
        gender='$gender'
        WHERE patientID=$patientID";

mysqli_query($conn, $sql);

header("Location: admin_patients.php");
exit;
