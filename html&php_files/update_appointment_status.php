<?php
// Start session
session_start();

// Check if the doctor is logged in
if (!isset($_SESSION['Doc_id'])) {
    echo "You must be logged in to update the appointment status.";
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

// Get POST data
$appointment_code = $_POST['appointment_code'];
$action = $_POST['action'];

// Update the status
$sql = "UPDATE appointments SET status = ? WHERE appointment_code = ? AND doctor_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ssi", $action, $appointment_code, $_SESSION['Doc_id']);
$stmt->execute();

// Redirect back to the appointments page
header("Location: doctor_appointments.php");
exit();
?>