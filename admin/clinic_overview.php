<?php
session_start();

// Block access if not admin
if (!isset($_SESSION['adminID'])) {
    header("Location: ../index.html");
    exit;
}

include "../db_connect.php";

// Fetch all appointments with JOIN to get patient, doctor, service info
$sql = "SELECT a.appointmentID, a.appointmentDate, a.appointmentTime, a.status, a.notes,
               p.fullName AS patientName,
               s.fullName AS doctorName,
               srv.serviceName
        FROM Appointments a
        JOIN Patients p ON a.patientID = p.patientID
        JOIN Staff s ON a.staffID = s.staffID
        JOIN Service srv ON a.serviceID = srv.serviceID
        ORDER BY a.appointmentDate, a.appointmentTime";

$result = mysqli_query($conn, $sql);

// Prepare events array for JS calendar
$events = [];
while ($row = mysqli_fetch_assoc($result)) {
    $events[] = [
        'title' => $row['patientName'] . ' - ' . $row['serviceName'],
        'start' => $row['appointmentDate'] . 'T' . $row['appointmentTime'],
        'status' => $row['status'],
        'doctor' => $row['doctorName'],
        'notes' => $row['notes']
    ];
}

$events_json = json_encode($events);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin - Clinic Overview</title>
    <link href='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/main.min.css' rel='stylesheet' />
    <script src='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/main.min.js'></script>
    <style>
        body { font-family: Arial; padding: 20px; background: #f4f6f8; }
        h2 { margin-bottom: 10px; }
        table { width: 100%; border-collapse: collapse; background: #fff; margin-top: 20px; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
        th { background: #4a63f3; color: #fff; }
        tr:nth-child(even) { background: #f2f2f2; }
        .nav button { margin-right: 10px; padding: 8px 12px; border-radius: 4px; }
        .logout { display: inline-block; margin-top: 15px; text-decoration: none; color: #fff; background: #e74c3c; padding: 8px 12px; border-radius: 4px; }
    </style>
</head>
<body>

<h2>Clinic Overview</h2>
<div class="nav">
    <button onclick="location.href='../admin_dashboard.php'">Staff Info</button>
    <button onclick="location.href='admin_patients.php'">Patients Info</button>
    <button onclick="location.href='admin_overview.php'">Clinic Overview</button>
    <button onclick="location.href='admin_appointments.php'">Manage Appointments</button>
    <button onclick="location.href='admin_queue.php'">Queue Management</button>
</div>

<div id='calendar' style="max-width:900px;margin-top:20px;"></div>

<h3>Appointments List</h3>
<table>
    <tr>
        <th>Patient</th>
        <th>Doctor</th>
        <th>Service</th>
        <th>Date</th>
        <th>Time</th>
        <th>Status</th>
        <th>Notes</th>
    </tr>
    <?php
    mysqli_data_seek($result, 0); // Reset result pointer for table display
    while ($row = mysqli_fetch_assoc($result)) {
        echo "<tr>
                <td>{$row['patientName']}</td>
                <td>{$row['doctorName']}</td>
                <td>{$row['serviceName']}</td>
                <td>{$row['appointmentDate']}</td>
                <td>{$row['appointmentTime']}</td>
                <td>{$row['status']}</td>
                <td>{$row['notes']}</td>
              </tr>";
    }
    ?>
</table>

<a href="../logout.php" class="logout">Logout</a>

<script>
document.addEventListener('DOMContentLoaded', function() {
    var calendarEl = document.getElementById('calendar');
    var events = <?php echo $events_json; ?>;

    var calendar = new FullCalendar.Calendar(calendarEl, {
        initialView: 'dayGridMonth',
        headerToolbar: {
            left: 'prev,next today',
            center: 'title',
            right: 'dayGridMonth,timeGridWeek,timeGridDay'
        },
        events: events,
        eventClick: function(info) {
            alert('Patient: ' + info.event.title.split(' - ')[0] + '\n' +
                  'Service: ' + info.event.title.split(' - ')[1] + '\n' +
                  'Doctor: ' + info.event.extendedProps.doctor + '\n' +
                  'Status: ' + info.event.extendedProps.status + '\n' +
                  'Notes: ' + info.event.extendedProps.notes);
        }
    });

    calendar.render();
});
</script>

</body>
</html>
