<?php
session_start();
include "db_connect.php";

$role = $_POST['role'];
$email = $_POST['email'];

if ($role === "user") {
    $sql = "SELECT patientID FROM Patients WHERE email='$email'";
} else {
    $sql = "SELECT adminID FROM Admin WHERE adminEmail='$email'";
}

$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) === 1) {
    $_SESSION['reset_email'] = $email;
    $_SESSION['reset_role'] = $role;
    header("Location: reset_password.php");
} else {
    echo "Email not found.";
}
