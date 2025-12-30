<?php
session_start();

// Block access if not logged in as admin
if (!isset($_SESSION['adminID'])) {
    header("Location: ../index.html");
    exit;
}

include_once "../db_connect.php";

// Check if patientID is provided
if (!isset($_GET['patientID'])) {
    echo "Invalid patient";
    exit;
}

$patientID = intval($_GET['patientID']); // cast to int for safety

// Fetch patient info
$sql = "SELECT * FROM Patients WHERE patientID = $patientID";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) !== 1) {
    echo "Patient not found";
    exit;
}

$patient = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Patient</title>
</head>
<body>

<h2>Edit Patient</h2>

<form method="POST" action="">
    <input type="hidden" name="patientID" value="<?= $patient['patientID']; ?>">

    Full Name:<br>
    <input type="text" name="fullName" value="<?= htmlspecialchars($patient['fullName']); ?>" required><br><br>

    IC Number:<br>
    <input type="text" name="IC_number" value="<?= htmlspecialchars($patient['IC_number']); ?>" required><br><br>

    Phone:<br>
    <input type="text" name="phone_number" value="<?= htmlspecialchars($patient['phone_number']); ?>" required><br><br>

    Email:<br>
    <input type="email" name="email" value="<?= htmlspecialchars($patient['email']); ?>" required><br><br>

    Address:<br>
    <input type="text" name="address" value="<?= htmlspecialchars($patient['address']); ?>" required><br><br>

    Gender:<br>
    <select name="gender" required>
        <option value="Male" <?= $patient['gender']=='Male'?'selected':''; ?>>Male</option>
        <option value="Female" <?= $patient['gender']=='Female'?'selected':''; ?>>Female</option>
    </select><br><br>

    <button type="submit" name="update">Update</button>
    <a href="admin_patients.php">Cancel</a>
</form>

<?php
// Handle the update
if (isset($_POST['update'])) {
    $patientID     = intval($_POST['patientID']);
    $fullName      = mysqli_real_escape_string($conn, $_POST['fullName']);
    $IC_number     = mysqli_real_escape_string($conn, $_POST['IC_number']);
    $phone_number  = mysqli_real_escape_string($conn, $_POST['phone_number']);
    $email         = mysqli_real_escape_string($conn, $_POST['email']);
    $address       = mysqli_real_escape_string($conn, $_POST['address']);
    $gender        = mysqli_real_escape_string($conn, $_POST['gender']);

    $update_sql = "UPDATE Patients SET
                    fullName='$fullName',
                    IC_number='$IC_number',
                    phone_number='$phone_number',
                    email='$email',
                    address='$address',
                    gender='$gender'
                    WHERE patientID=$patientID";

    if (mysqli_query($conn, $update_sql)) {
        echo "<script>alert('Patient updated successfully'); window.location='admin_patients.php';</script>";
        exit;
    } else {
        echo "Error updating patient: " . mysqli_error($conn);
    }
}
?>

</body>
</html>
