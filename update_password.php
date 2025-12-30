<?php
session_start();
include "db_connect.php";

$password = $_POST['password'];
$confirm = $_POST['confirm'];

if ($password !== $confirm) {
    echo "Passwords do not match.";
    exit;
}

$email = $_SESSION['reset_email'];
$role = $_SESSION['reset_role'];

// OPTIONAL but STRONGLY recommended
$hashed = password_hash($password, PASSWORD_DEFAULT);

if ($role === "user") {
    $sql = "UPDATE Patients SET password='$hashed' WHERE email='$email'";
} else {
    $sql = "UPDATE Admin SET password='$hashed' WHERE adminEmail='$email'";
}

if (mysqli_query($conn, $sql)) {
    session_destroy();
    header("Location: index.html");
} else {
    echo "Password update failed.";
}
