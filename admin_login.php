<?php
session_start();
include "db_connect.php";

if (isset($_POST['admin_login'])) {

    $email    = $_POST['adminEmail'];
    $password = $_POST['password'];

    if (empty($email) || empty($password)) {
        echo "Email and password required";
        exit;
    }

    $sql = "SELECT * FROM Admin WHERE adminEmail = '$email'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) === 1) {

        $admin = mysqli_fetch_assoc($result);

        if (password_verify($password, $admin['password'])) {

            // Admin session
            $_SESSION['adminID'] = $admin['adminID'];
            $_SESSION['adminEmail'] = $admin['adminEmail'];

            header("Location: admin_dashboard.php");
            exit;

        } else {
            echo "Invalid admin password";
        }

    } else {
        echo "Admin account not found";
    }
}
?>
