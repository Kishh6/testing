<?php
session_start();

// Block access if not logged in
if (!isset($_SESSION['patientID'])) {
    header("Location: index.html");
    exit;
}

include "db_connect.php";

// Fetch patient information
$patientID = $_SESSION['patientID'];
$sql = "SELECT patientID, fullName, IC_number, phone_number, email, address, dateofBirth, gender, RegisterDate
        FROM Patients
        WHERE patientID = '$patientID'";

$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>User Dashboard</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f8;
            padding: 20px;
        }
        h2 {
            margin-bottom: 5px;
        }
        p {
            margin-bottom: 15px;
            color: #555;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background: #fff;
        }
        th, td {
            border: 1px solid #ccc;
            padding: 8px;
            text-align: left;
        }
        th {
            background: #4a63f3;
            color: #fff;
        }
        tr:nth-child(even) {
            background: #f2f2f2;
        }
        .logout {
            display: inline-block;
            margin-top: 15px;
            text-decoration: none;
            color: #fff;
            background: #e74c3c;
            padding: 8px 12px;
            border-radius: 4px;
        }
        .logout:hover {
            background: #c0392b;
        }
    </style>
</head>
<body>

<h2>Welcome, <?php echo $_SESSION['fullName']; ?></h2>
<div class="nav">
    <button onclick="location.href='user_dashboard.php'">My Profile</button>
    <button onclick="location.href='user/user_appointment.php'">My Appointments</button>
    <button onclick="location.href='queue_status.php'">Queue Status</button>
</div>

<p>Patients Information</p>
<a href="edit_profile.php">Edit Profile</a>

<table>
    <tr>
        <th>ID</th>
        <th>Full Name</th>
        <th>IC Number</th>
        <th>Phone</th>
        <th>Email</th>
        <th>Address</th>
        <th>Date of Birth</th>
        <th>Gender</th>
        <th>Register Date</th>
    </tr>

    <?php
    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            echo "<tr>
                    <td>{$row['patientID']}</td>
                    <td>{$row['fullName']}</td>
                    <td>{$row['IC_number']}</td>
                    <td>{$row['phone_number']}</td>
                    <td>{$row['email']}</td>
                    <td>{$row['address']}</td>
                    <td>{$row['dateofBirth']}</td>
                    <td>{$row['gender']}</td>
                    <td>{$row['RegisterDate']}</td>
                  </tr>";
        }
    } else {
        echo "<tr><td colspan='9'>No patients found</td></tr>";
    }
    ?>
</table>

<a href="logout.php" class="logout">Logout</a>

</body>
</html>
