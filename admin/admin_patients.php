<?php
session_start();

// Block access if not logged in as admin
if (!isset($_SESSION['adminID'])) {
    header("Location: ../index.html");
    exit;
}

include_once "../db_connect.php";

$search = $_GET['search'] ?? '';
$ic_number = $_GET['ic_number'] ?? '';

$sql = "SELECT patientID, fullName, IC_number, phone_number, email , address, dateofBirth, gender, RegisterDate 
        FROM Patients WHERE 1";

if (!empty($search)) {
    $search_safe = mysqli_real_escape_string($conn, $search);
    $sql .= " AND (fullName LIKE '%$search_safe%' OR email LIKE '%$search_safe%')";
}

if (!empty($ic_number)) {
    $ic_safe = mysqli_real_escape_string($conn, $ic_number);
    $sql .= " AND IC_number LIKE '%$ic_safe%'";
}

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin - Patients Information</title>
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
        a.action {
            margin-right: 8px;
            text-decoration: none;
            color: #4a63f3;
            font-weight: bold;
        }
        a.action.delete {
            color: #e74c3c;
        }
        .back {
            display: inline-block;
            margin-bottom: 15px;
            text-decoration: none;
            color: #fff;
            background: #555;
            padding: 6px 10px;
            border-radius: 4px;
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

<h2>Patients Information</h2>
<div class="nav">
    <button 
        onclick="location.href='SmartDental/admin_dashboard.php'" 
        <?php if(basename($_SERVER['PHP_SELF'])=='admin_dashboard.php') echo 'disabled style=\"background:#ccc; color:#333; cursor:default;\"'; ?>>
        Staff Info
    </button>

    <button 
        onclick="location.href='admin_patients.php'" 
        <?php if(basename($_SERVER['PHP_SELF'])=='admin_patients.php') echo 'disabled style=\"background:#ccc; color:#333; cursor:default;\"'; ?>>
        Patients Info
    </button>

    <button 
        onclick="location.href='admin/clinic_overview.php'" 
        <?php if(basename($_SERVER['PHP_SELF'])=='admin_overview.php') echo 'disabled style=\"background:#ccc; color:#333; cursor:default;\"'; ?>>
        Clinic Overview
    </button>

    <button 
        onclick="location.href='admin_appointments.php'" 
        <?php if(basename($_SERVER['PHP_SELF'])=='admin_appointments.php') echo 'disabled style=\"background:#ccc; color:#333; cursor:default;\"'; ?>>
        Manage Appointments
    </button>

    <button 
        onclick="location.href='admin_queue.php'" 
        <?php if(basename($_SERVER['PHP_SELF'])=='admin_queue.php') echo 'disabled style=\"background:#ccc; color:#333; cursor:default;\"'; ?>>
        Queue Management
    </button>
</div>
<p>Admin view – manage registered patients</p>
    <form method="GET" style="margin-bottom: 15px;">
        <input type="text" name="search" placeholder="Search name or email"
            value="<?php echo htmlspecialchars($_GET['search'] ?? '', ENT_QUOTES); ?>">
        <input type="text" name="ic_number" placeholder="IC number"
            value="<?php echo htmlspecialchars($_GET['ic_number'] ?? '', ENT_QUOTES); ?>">
        <button type="submit">Search</button>
        <a href="admin_patients.php">Reset</a>
    </form>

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
        <th>Action</th>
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
                    <td>
                        <a class='action' href='edit_patients.php?patientID={$row['patientID']}'>Edit</a>
                        <a class='action delete' 
                           href='delete_patients.php?patientID={$row['patientID']}'
                           onclick=\"return confirm('Delete this patient?');\">
                           Delete
                        </a>
                    </td>
                  </tr>";
        }
    } else {
        echo "<tr><td colspan='10'>No patients found</td></tr>";
    }
    ?>
</table>

<a href="logout.php" class="logout">Logout</a>

</body>
</html>
