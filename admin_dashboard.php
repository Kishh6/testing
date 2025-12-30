<?php
session_start();

// Block access if not logged in
if (!isset($_SESSION['adminID'])) {
    header("Location: index.html");
    exit;
}

include "db_connect.php";

// Fetch staff information
$search = $_GET['search'] ?? '';
$role   = $_GET['role'] ?? '';

$sql = "SELECT staffID, fullName, role, phone_number, email, specialization FROM Staff WHERE 1";

if (!empty($search)) {
    $search = mysqli_real_escape_string($conn, $search);
    $sql .= " AND (fullName LIKE '%$search%' OR email LIKE '%$search%')";
}

if (!empty($role)) {
    $role = mysqli_real_escape_string($conn, $role);
    $sql .= " AND role = '$role'";
}
$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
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
        .add.staff {
            display: inline-block;
            margin-top: 15px;
            text-decoration: none;
            color: #4a63f3;
            padding: 8px 12px;
            border-radius: 4px;
        }
    </style>
</head>
<body>

<h2>Welcome Administrator</h2>
<div class="nav">
    <button 
        onclick="location.href='admin_dashboard.php'" 
        <?php if(basename($_SERVER['PHP_SELF'])=='admin_dashboard.php') echo 'disabled style=\"background:#ccc; color:#333; cursor:default;\"'; ?>>
        Staff Info
    </button>

    <button 
        onclick="location.href='admin/admin_patients.php'" 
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

<p>Staff Information</p>
    <form method="GET" style="margin-bottom: 15px;">
    <input type="text" name="search" placeholder="Search name or email"
           value="<?php echo $_GET['search'] ?? ''; ?>">

    <select name="role">
        <option value="">All Roles</option>
        <option value="Clerk" <?= $role=='Clerk' ? 'selected' : ''; ?>>Clerk</option>
        <option value="Dental Surgery Assistant" <?= $role=='Dental Surgery Assistant' ? 'selected' : ''; ?>>Dental Surgery Assistant</option>
        <option value="Dentist" <?= $role=='Dentist' ? 'selected' : ''; ?>>Dentist</option>
    </select>
    <button type="submit">Search</button>
    <a href="admin_dashboard.php">Reset</a>
    </form>

<table>
    <tr>
        <th>ID</th>
        <th>Full Name</th>
        <th>Role</th>
        <th>Phone</th>
        <th>Email</th>
        <th>Specialization</th>
        <th>Action</th>
    </tr>

    <?php
    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            echo "<tr>
                    <td>{$row['staffID']}</td>
                    <td>{$row['fullName']}</td>
                    <td>{$row['role']}</td>
                    <td>{$row['phone_number']}</td>
                    <td>{$row['email']}</td>
                    <td>{$row['specialization']}</td>
                    <td>
                        <a class='action' href='edit_staff.php?staffID={$row['staffID']}'>Edit</a>
                        <a class='action delete' href='delete_staff.php?staffID={$row['staffID']}' onclick=\"return confirm('Are you sure you want to delete this staff?');\">Delete</a>
                    </td>
                    </td>
                </tr>";
        }
    } else {
        echo "<tr><td colspan='9'>No staffs found</td></tr>";
    }
    ?>
</table>
<a href="add_staff.php" class="add staff" >Add New Staff</a>
<a href="logout.php" class="logout">Logout</a>

</body>
</html>
