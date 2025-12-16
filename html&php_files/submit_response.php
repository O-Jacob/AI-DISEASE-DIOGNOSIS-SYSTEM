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

// Fetch all appointments with patient and doctor details
$sql = "SELECT a.appointment_code, p.first_name AS patient_first_name, p.last_name AS patient_last_name, 
                d.FirstName AS doctor_first_name, d.LastName AS doctor_last_name, a.appointment_datetime
        FROM appointments a
        JOIN HealthSystem.patients p ON a.id = p.id
        JOIN HealthSystem.doctors d ON a.doctor_id = d.Doc_id
        ORDER BY a.appointment_datetime DESC";
$stmt = $conn->prepare($sql);
$stmt->execute();
$result = $stmt->get_result();

// If a response is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['appointment_code']) && isset($_POST['response'])) {
    $appointment_code = $_POST['appointment_code'];
    $response = $_POST['response'];

    // Insert the response into the database or update the appointment status if needed
    $update_sql = "UPDATE appointments SET response = ? WHERE appointment_code = ?";
    $update_stmt = $conn->prepare($update_sql);
    $update_stmt->bind_param("ss", $response, $appointment_code);
    
    if ($update_stmt->execute()) {
        echo "Response submitted successfully!";
    } else {
        echo "Error submitting response: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Submit Appointment Response</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-6">

    <div class="max-w-6xl mx-auto bg-white p-6 rounded-lg shadow-md">
        <h2 class="text-2xl font-bold mb-4 text-center">Appointments and Responses</h2>
        
        <table class="min-w-full bg-white border border-gray-300">
            <thead>
                <tr class="bg-gray-200 text-gray-700">
                    <th class="border px-4 py-2">Appointment Code</th>
                    <th class="border px-4 py-2">Patient</th>
                    <th class="border px-4 py-2">Doctor</th>
                    <th class="border px-4 py-2">Date & Time</th>
                    <th class="border px-4 py-2">Respond</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result->num_rows > 0): ?>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <tr class="text-center">
                            <td class="border px-4 py-2"><?php echo htmlspecialchars($row["appointment_code"]); ?></td>
                            <td class="border px-4 py-2"><?php echo htmlspecialchars($row["patient_first_name"] . " " . $row["patient_last_name"]); ?></td>
                            <td class="border px-4 py-2"><?php echo htmlspecialchars($row["doctor_first_name"] . " " . $row["doctor_last_name"]); ?></td>
                            <td class="border px-4 py-2"><?php echo date('D, M j, Y g:i A', strtotime($row["appointment_datetime"])); ?></td>
                            <td class="border px-4 py-2">
                                <button class="bg-blue-500 text-white px-3 py-1 rounded hover:bg-blue-600 transition openModalBtn" data-code="<?php echo htmlspecialchars($row["appointment_code"]); ?>" data-patient="<?php echo htmlspecialchars($row["patient_first_name"] . ' ' . $row["patient_last_name"]); ?>">
                                    Respond
                                </button>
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

    <!-- Modal for response -->
    <div id="respondModal" class="fixed inset-0 bg-gray-500 bg-opacity-75 flex items-center justify-center hidden">
        <div class="bg-white p-6 rounded-lg shadow-md w-1/3">
            <h3 class="text-xl font-semibold mb-4">Respond to Appointment</h3>
            <form action="submit_response.php" method="POST">
                <input type="hidden" name="appointment_code" id="appointment_code">
                <div class="mb-4">
                    <label for="response" class="block text-gray-700">Your Response:</label>
                    <textarea name="response" id="response" rows="4" class="w-full border border-gray-300 p-2 rounded" required></textarea>
                </div>
                <div class="flex justify-end">
                    <button type="button" id="closeModal" class="bg-gray-500 text-white px-4 py-2 rounded mr-2">Cancel</button>
                    <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded">Submit Response</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        const openModalBtns = document.querySelectorAll('.openModalBtn');
        const modal = document.getElementById('respondModal');
        const closeModalBtn = document.getElementById('closeModal');
        const appointmentCodeInput = document.getElementById('appointment_code');

        // Open the modal and set the appointment code
        openModalBtns.forEach(button => {
            button.addEventListener('click', function() {
                const appointmentCode = this.getAttribute('data-code');
                appointmentCodeInput.value = appointmentCode;
                modal.classList.remove('hidden');
            });
        });

        // Close the modal
        closeModalBtn.addEventListener('click', () => {
            modal.classList.add('hidden');
        });
    </script>

</body>
</html>

<?php
$conn->close();
?>
