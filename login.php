<?php
session_start();
include "db_connect.php";

if (isset($_POST['login'])) {

    $email    = $_POST['email'];
    $password = $_POST['password'];

    // 1️⃣ Check empty
    if (empty($email) || empty($password)) {
        echo "Email and password required";
        exit;
    }

    // 2️⃣ Find user by email
    $sql = "SELECT * FROM Patients WHERE email = '$email'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) === 1) {

        $user = mysqli_fetch_assoc($result);

        // 3️⃣ Verify hashed password
        if (password_verify($password, $user['password'])) {

            // 4️⃣ Start session
            $_SESSION['patientID'] = $user['patientID'];
            $_SESSION['fullName']  = $user['fullName'];
            $_SESSION['email']     = $user['email'];

            // 5️⃣ Redirect
            header("Location: user_dashboard.php");
            exit;

        } else {
            echo "Invalid password";
        }

    } else {
        echo "User not found";
    }
}
?>
