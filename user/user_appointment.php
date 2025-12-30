<?php
session_start();

if (!isset($_SESSION['patientID'])) {
    header("Location: ../index.html");
    exit;
}

include "../db_connect.php";

$patientID = $_SESSION['patientID'];
$patientName = $_SESSION['fullName'];

// Fetch dentists only
$doctors = mysqli_query($conn,
    "SELECT staffID, fullName FROM Staff WHERE role = 'Dentist'"
);

// Fetch services
$services = mysqli_query($conn,
    "SELECT serviceID, serviceName FROM Service"
);

// Handle form submit
if (isset($_POST['book'])) {

    $staffID = $_POST['staffID'];
    $serviceID = $_POST['serviceID'];
    $date = $_POST['appointmentDate'];
    $time = $_POST['appointmentTime'];
    $notes = $_POST['notes'];

    $sql = "INSERT INTO Appointments
            (patientID, staffID, serviceID, appointmentDate, appointmentTime, status, notes)
            VALUES
            ('$patientID', '$staffID', '$serviceID', '$date', '$time', 'confirmed', '$notes')";

    mysqli_query($conn, $sql);

    // After successfully inserting appointment
    header("Location: user_appointment.php?success=1");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Schedule Appointment</title>
    <style>
        body { font-family: Arial; background:#f4f6f8; padding:20px; }
        form { background:#fff; padding:20px; width:400px; border-radius:6px; }
        input, select, textarea { width:100%; padding:8px; margin-bottom:12px; }
    </style>
</head>
<body>

<h2>Schedule Appointment</h2>
<div class="nav">
    <button onclick="location.href='../user_dashboard.php'">My Profile</button>
    <button onclick="location.href='user_appointment.php'">My Appointments</button>
    <button onclick="location.href='../queue_status.php'">Queue Status</button>
</div>
<?php if(isset($_GET['success']) && $_GET['success'] == 1): ?>
<script>
    alert("Appointment scheduled successfully!");
</script>
<?php endif; ?>

<form method="POST">
    <label>Patient</label>
    <input type="text" value="<?= $patientName ?>" readonly>

    <label>Service</label>
    <select name="serviceID" required>
        <option value="">-- Select Service --</option>
        <?php while ($s = mysqli_fetch_assoc($services)) { ?>
            <option value="<?= $s['serviceID'] ?>">
                <?= $s['serviceName'] ?>
            </option>
        <?php } ?>
    </select>

    <label>Doctor</label>
    <select name="staffID" required>
        <option value="">-- Select Doctor --</option>
        <?php while ($d = mysqli_fetch_assoc($doctors)) { ?>
            <option value="<?= $d['staffID'] ?>">
                <?= $d['fullName'] ?>
            </option>
        <?php } ?>
    </select>

    <label>Date</label>
    <input type="date" name="appointmentDate" required>

    <label>Time</label>
    <input type="time" name="appointmentTime" required>

    <label>Notes</label>
    <textarea name="notes"></textarea>

    <button type="submit" name="book">Book Appointment</button>
    
</form>

</body>
</html>
