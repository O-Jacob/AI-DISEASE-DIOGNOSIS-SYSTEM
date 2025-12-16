<?php
// Start session
session_start();

// Check if the doctor is logged in
if (!isset($_SESSION['Doc_id'])) {
    echo "You must be logged in to view appointments.";
    exit();
}

// Database connection
$servername = "localhost";
$username = "root";  // Change if needed
$password = "";      // Change if needed
$dbname = "HealthSystem";  // Correct database name

$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get the logged-in doctor's ID
$doctor_id = $_SESSION['Doc_id'];

// Fetch appointments for the logged-in doctor
$sql = "SELECT a.appointment_code, p.first_name, p.last_name, a.appointment_datetime, a.status
        FROM appointments a
        JOIN patients p ON a.id = p.id
        WHERE a.doctor_id = ? ORDER BY a.appointment_datetime DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $doctor_id);
$stmt->execute();
$result = $stmt->get_result();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Doctor Appointments</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-6">
    <div class="max-w-6xl mx-auto bg-white p-6 rounded-lg shadow-md">
        <h2 class="text-2xl font-bold mb-4 text-center">Appointments for Dr. <?php echo $_SESSION['FirstName']; ?></h2>
        
        <table class="min-w-full bg-white border border-gray-300">
            <thead>
                <tr class="bg-gray-200 text-gray-700">
                    <th class="border px-4 py-2">Appointment Code</th>
                    <th class="border px-4 py-2">Patient</th>
                    <th class="border px-4 py-2">Date & Time</th>
                    <th class="border px-4 py-2">Status</th>
                    <th class="border px-4 py-2">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result->num_rows > 0): ?>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <tr class="text-center">
                            <td class="border px-4 py-2"><?php echo $row["appointment_code"]; ?></td>
                            <td class="border px-4 py-2"><?php echo $row["first_name"] . " " . $row["last_name"]; ?></td>
                            <td class="border px-4 py-2"><?php echo $row["appointment_datetime"]; ?></td>
                            <td class="border px-4 py-2 font-semibold
                                <?php echo ($row["status"] == 'Pending') ? 'text-yellow-500' : 
                                           (($row["status"] == 'Confirmed') ? 'text-green-500' : 
                                           (($row["status"] == 'Cancelled') ? 'text-red-500' : 
                                           (($row["status"] == 'Rescheduled') ? 'text-blue-500' : 'text-gray-500'))); ?>">
                                <?php echo $row["status"]; ?>
                            </td>
                            <td class="border px-4 py-2">
                                <form action="update_appointment_status.php" method="POST">
                                    <input type="hidden" name="appointment_code" value="<?php echo $row['appointment_code']; ?>">
                                    <select name="action" class="border px-4 py-2">
                                        <option value="Confirmed" <?php echo ($row["status"] == 'Pending') ? 'selected' : ''; ?>>Confirm</option>
                                        <option value="Cancelled" <?php echo ($row["status"] == 'Confirmed') ? 'selected' : ''; ?>>Cancel</option>
                                        <option value="Rescheduled" <?php echo ($row["status"] == 'Confirmed') ? 'selected' : ''; ?>>Reschedule</option>
                                        <option value="Completed" <?php echo ($row["status"] == 'Rescheduled') ? 'selected' : ''; ?>>Complete</option>
                                    </select>
                                    <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded">Update Status</button>
                                </form>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" class="text-center border px-4 py-2 text-gray-500">No appointments found.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</body>
</html>

<?php
// Close database connection
$conn->close();
?>
