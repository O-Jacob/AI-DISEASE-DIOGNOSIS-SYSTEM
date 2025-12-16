<?php
include 'db_connect.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Medical History</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100 min-h-screen">

    <nav class="bg-blue-600 p-4 text-white flex justify-between items-center shadow-md">
        <h1 class="text-xl font-bold">View Medical History</h1>
        <a href="doc_dashboard.html" class="bg-gray-500 px-4 py-2 rounded-lg hover:bg-gray-600 transition">Back to Dashboard</a>
    </nav>

    <div class="max-w-4xl mx-auto mt-6 p-6 bg-white rounded-lg shadow-lg">
        <h2 class="text-2xl font-semibold mb-6">Select Patient</h2>

        <form method="GET" action="">
            <div class="mb-4">
                <label for="patient_id" class="block text-lg font-medium mb-2">Select a Patient</label>
                <select name="patient_id" id="patient_id" class="w-full p-2 border rounded-lg" required>
                    <option value="" disabled selected>Select a patient</option>
                    <?php
                    $sql = "SELECT id, first_name, last_name FROM patients";
                    $result = $conn->query($sql);
                    while ($row = $result->fetch_assoc()) {
                        echo "<option value='{$row['id']}'" . (isset($_GET['patient_id']) && $_GET['patient_id'] == $row['id'] ? " selected" : "") . ">{$row['first_name']} {$row['last_name']}</option>";
                    }
                    ?>
                </select>
            </div>
            <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded-lg hover:bg-blue-600 transition">View History</button>
        </form>
    </div>

    <div class="max-w-4xl mx-auto mt-6 p-6 bg-white rounded-lg shadow-lg">
        <h2 class="text-2xl font-semibold mb-6">Medical History</h2>

        <?php
        if (isset($_GET['patient_id'])) {
            $patient_id = $_GET['patient_id'];

            // Fetch medical history for selected patient
            $sql = "SELECT diagnosis, prescription, notes, date FROM medical_history WHERE patient_id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("i", $patient_id);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result->num_rows > 0) {
                echo '<table class="w-full border-collapse border border-gray-300">';
                echo '<thead>';
                echo '<tr class="bg-gray-200">';
                echo '<th class="border p-2">Date</th>';
                echo '<th class="border p-2">Diagnosis</th>';
                echo '<th class="border p-2">Prescription</th>';
                echo '<th class="border p-2">Notes</th>';
                echo '</tr>';
                echo '</thead>';
                echo '<tbody>';

                while ($row = $result->fetch_assoc()) {
                    echo '<tr class="border">';
                    echo '<td class="border p-2">' . $row['date'] . '</td>';
                    echo '<td class="border p-2">' . htmlspecialchars($row['diagnosis']) . '</td>';
                    echo '<td class="border p-2">' . htmlspecialchars($row['prescription']) . '</td>';
                    echo '<td class="border p-2">' . nl2br(htmlspecialchars($row['notes'])) . '</td>';
                    echo '</tr>';
                }

                echo '</tbody>';
                echo '</table>';
            } else {
                echo '<p class="text-gray-600">No medical history available for this patient.</p>';
            }
        }
        ?>

    </div>

</body>
</html>
