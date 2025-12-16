<?php
// Include database connection
include 'db_connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Process the form submission
    $patient_id = $_POST['id'];
    $diagnosis = $_POST['diagnosis'];
    $prescription = $_POST['prescription'];
    $notes = $_POST['notes'];

    $sql = "INSERT INTO medical_history (patient_id, diagnosis, prescription, notes) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("isss", $patient_id, $diagnosis, $prescription, $notes);
    
    if ($stmt->execute()) {
        echo "<script>alert('Medical record added successfully!'); window.location.href='doctor_dashboard.html';</script>";
    } else {
        echo "<script>alert('Error adding medical record');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Medical History</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>

<body class="bg-gray-100 min-h-screen">

    <nav class="bg-blue-600 p-4 text-white flex justify-between items-center shadow-md">
        <h1 class="text-xl font-bold">Add Medical History</h1>
    </nav>

    <div class="max-w-3xl mx-auto mt-6 p-6 bg-white rounded-lg shadow-lg">
        <h2 class="text-2xl font-semibold mb-6">Add Medical Record</h2>

        <!-- Form for Adding Medical History -->
        <form action="add_medical_history.php" method="POST">

            <!-- Patient Selection Dropdown -->
            <div class="mb-4">
                <label for="id" class="block text-lg font-medium mb-2">Select Patient</label>
                <select name="id" id="id" class="w-full p-2 border rounded-lg" required>
                    <option value="" disabled selected>Select a patient</option>
                    <?php
                    // Fetch all patients from the database and display them in the dropdown
                    $sql = "SELECT id, first_name, last_name FROM patients";
                    $result = $conn->query($sql);

                    if ($result->num_rows > 0) {
                        while ($row = $result->fetch_assoc()) {
                            echo "<option value='{$row['id']}'>".$row['first_name']." ".$row['last_name']."</option>";
                        }
                    } else {
                        echo "<option disabled>No patients available</option>";
                    }
                    ?>
                </select>
            </div>

            <!-- Diagnosis -->
            <div class="mb-4">
                <label for="diagnosis" class="block text-lg font-medium mb-2">Diagnosis</label>
                <input type="text" id="diagnosis" name="diagnosis" class="w-full p-2 border rounded-lg" required>
            </div>

            <!-- Prescription -->
            <div class="mb-4">
                <label for="prescription" class="block text-lg font-medium mb-2">Prescription</label>
                <input type="text" id="prescription" name="prescription" class="w-full p-2 border rounded-lg" required>
            </div>

            <!-- Notes -->
            <div class="mb-6">
                <label for="notes" class="block text-lg font-medium mb-2">Notes</label>
                <textarea id="notes" name="notes" class="w-full p-2 border rounded-lg" rows="4" placeholder="Add any additional comments here..."></textarea>
            </div>

            <!-- Submit Button -->
            <div class="text-center">
                <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded-lg hover:bg-blue-600 transition">Save</button>
            </div>

        </form>
    </div>

</body>

</html>
