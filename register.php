<?php
include "db_connect.php";

if (isset($_POST['register'])) {

    $fullName     = $_POST['fullName'];
    $ic_number    = $_POST['ic_number'];
    $phone_number = $_POST['phone_number'];
    $email        = $_POST['email'];
    $dateofBirth  = $_POST['dateofBirth'];
    $gender       = $_POST['gender'];
    $password     = $_POST['password'];
    $confirm_pass = $_POST['confirm_password'];

    // 1️⃣ Check empty fields
    if (
        empty($fullName) || empty($ic_number) || empty($email) ||
        empty($password) || empty($confirm_pass)
    ) {
        echo "All fields are required";
        exit;
    }

    // 2️⃣ Password match
    if ($password !== $confirm_pass) {
        echo "Passwords do not match";
        exit;
    }

    // 3️⃣ Hash password
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    // 4️⃣ Auto date
    $registerDate = date("Y-m-d");

    // 5️⃣ Insert
    $sql = "INSERT INTO Patients
            (fullName, IC_number, phone_number, email, dateofBirth, gender, RegisterDate, password)
            VALUES
            ('$fullName', '$ic_number', '$phone_number', '$email',
             '$dateofBirth', '$gender', '$registerDate', '$hashedPassword')";

    if (mysqli_query($conn, $sql)) {
        echo "Registration successful!";
        // later redirect to login
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>
