<?php
session_start();

if (!isset($_SESSION['adminID'])) {
    header("Location: ../index.html");
    exit;
}

include_once "../db_connect.php";

if (!isset($_GET['patientID'])) {
    header("Location: admin_patients.php");
    exit;
}

$patientID = $_GET['patientID'];

$sql = "DELETE FROM Patients WHERE patientID = $patientID";
mysqli_query($conn, $sql);

header("Location: admin_patients.php");
exit;
