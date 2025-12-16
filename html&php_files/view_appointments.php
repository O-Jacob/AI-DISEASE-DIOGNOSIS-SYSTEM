<?php
// Start session
session_start();

// Database connection
$servername = "localhost";
$username = "root";  // Change if needed
$password = "";      // Change if needed
$dbname = "HealthSystem";

$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get appointments (for both patients and doctors)
$sql = "SELECT a.appointment_code, p.first_name, p.last_name, d.FirstName AS doctor_name, a.appointment_datetime
        FROM appointments a
        JOIN HealthSystem.patients p ON a.id = p.id
        JOIN HealthSystem.doctors d ON a.doctor_id = d.Doc_id
        ORDER BY a.appointment_datetime DESC";

$stmt = $conn->prepare($sql);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Appointments</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-6">
    <div class="max-w-6xl mx-auto bg-white p-6 rounded-lg shadow-md">
        <h2 class="text-2xl font-bold mb-4 text-center">Appointments</h2>
        <table class="min-w-full bg-white border border-gray-300">
            <thead>
                <tr class="bg-gray-200 text-gray-700">
                    <th class="border px-4 py-2">Appointment Code</th>
                    <th class="border px-4 py-2">Patient</th>
                    <th class="border px-4 py-2">Doctor</th>
                    <th class="border px-4 py-2">Date & Time</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result->num_rows > 0): ?>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <tr class="text-center">
                            <td class="border px-4 py-2"><?php echo htmlspecialchars($row["appointment_code"]); ?></td>
                            <td class="border px-4 py-2"><?php echo htmlspecialchars($row["first_name"] . " " . $row["last_name"]); ?></td>
                            <td class="border px-4 py-2"><?php echo htmlspecialchars($row["doctor_name"]); ?></td>
                            <td class="border px-4 py-2"><?php echo date('D, M j, Y g:i A', strtotime($row["appointment_datetime"])); ?></td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="4" class="text-center border px-4 py-2 text-gray-500">No appointments found.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

</body>
</html>

<?php
$conn->close();
?>
