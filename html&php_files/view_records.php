<?php
// view_records.php

// Connect to the database
$host = 'localhost'; 
$user = 'root'; 
$password = ''; 
$db = 'Healthsystem'; 

$conn = new mysqli($host, $user, $password, $db);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Start the session and check if the patient is logged in
session_start();
if (!isset($_SESSION['id'])) {
    die("You must be logged in to view your records.");
}

$patient_id = $_SESSION['id']; // Patient ID stored in session after login

// SQL query to fetch medical history and join with patients table
$sql = "SELECT mh.diagnosis, mh.prescription, mh.notes, mh.date, p.first_name, p.last_name 
        FROM medical_history mh
        JOIN patients p ON mh.patient_id = p.id
        WHERE mh.patient_id = ?";
$stmt = $conn->prepare($sql);

// Check for errors with the prepared statement
if ($stmt === false) {
    die("Error in SQL query: " . $conn->error);
}

// Bind the patient_id as a parameter
$stmt->bind_param("i", $patient_id); // "i" means the variable is an integer

// Execute the query
$stmt->execute();
$result = $stmt->get_result();

// Check if any records are returned
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Medical History</title>
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        body {

            font-family: 'Arial', sans-serif;
            background-color:rgb(44, 98, 151);
            margin: 0;
            padding: 0;
        }
        header {
            background-color: #0066cc;
            color: white;
            padding: 10px 20px;
            text-align: center;
        }

        .container {
            width: 90%;
            max-width: 700px;
            margin: 20px auto;
            background-color: white;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            padding: 20px;
            border-radius: 8px;
        }
        h2 {
            font-size: 24px;
            color: #333;
            margin-bottom: 20px;
        }
        ul {
            list-style-type: none;
            padding: 0;
        }
        li {
            background-color: #f9f9f9;
            margin: 15px 0; /* Increased margin between items */
            padding: 20px; /* Increased padding for spacing */
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        li:hover {
            transform: scale(1.02);
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.2);
        }
        .record-details {
            font-size: 16px;
            color: #555;
            margin-bottom: 10px; /* Added spacing below each record detail */
        }
        .record-details strong {
            color: #0066cc;
        }
        footer {
            background-color: #333;
            color: white;
            text-align: center;
            padding: 10px;
            position: fixed;
            bottom: 0;
            width: 100%;
        }
        /* Date Formatting */
        .date {
            font-style: italic;
            color: #777;
        }
        /* Responsive Design */
        @media (max-width: 768px) {
            .container {
                width: 100%;
                padding: 15px;
            }
            h2 {
                font-size: 20px;
            }
        }
        /* Expand/Collapse Styling */
        .expandable {
            cursor: pointer;
            color: #0066cc;
            font-weight: bold;
        }
        .record-content {
            display: none;
            margin-top: 10px;
        }
        .record-content.open {
            display: block;
        }
        /* Icons Styling */
        .icon {
            color: #0066cc;
            margin-right: 10px;
        }
    </style>
    <script>
        // Toggle function for expandable records
        function toggleRecord(recordId) {
            var content = document.getElementById(recordId);
            content.classList.toggle('open');
        }

        // Format Date to a more readable format
        function formatDate(dateString) {
            const options = { year: 'numeric', month: 'long', day: 'numeric' };
            const date = new Date(dateString);
            return date.toLocaleDateString('en-US', options);
        }
    </script>
</head>
<body>

<header>
    <h1>Patient Medical Records</h1>
</header>

<div class="container">
    <?php
    // Check if any records are returned
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc(); // Get the first row for patient name
        echo "<h2>Medical History for " . htmlspecialchars($row['first_name']) . " " . htmlspecialchars($row['last_name']) . "</h2>";
        echo "<ul>";
        
        // Reset the result pointer to the first row for displaying records
        $result->data_seek(0);
        $recordId = 0;
        while ($row = $result->fetch_assoc()) {
            $recordId++;
            $formattedDate = date("F j, Y", strtotime($row['date'])); // PHP date formatting
            echo "<li>";
            echo "<div class='expandable' onclick='toggleRecord(\"record-$recordId\")'>+</div>";
            echo "<div class='record-details'><i class='fas fa-stethoscope icon'></i><strong>Diagnosis:</strong> " . htmlspecialchars($row['diagnosis']) . "</div>";
            echo "<div class='record-details'><i class='fas fa-pills icon'></i><strong>Prescription:</strong> " . htmlspecialchars($row['prescription']) . "</div>";
            echo "<div class='record-details'><i class='fas fa-notes-medical icon'></i><strong>Notes:</strong> " . htmlspecialchars($row['notes']) . "</div>";
            echo "<div class='date'>$formattedDate</div>";
            echo "<div id='record-$recordId' class='record-content'>";
            echo "<p><strong>Additional Details:</strong> " . htmlspecialchars($row['notes']) . "</p>";
            echo "</div>";
            echo "</li>";
        }
        echo "</ul>";
    } else {
        echo "<p>No medical records found.</p>";
    }
    ?>

</div>



</body>
</html>

<?php
// Close the statement and connection
$stmt->close();
$conn->close();
?>
