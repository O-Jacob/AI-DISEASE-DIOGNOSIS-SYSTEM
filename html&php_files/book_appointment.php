<?php
session_start();
header("Content-Type: application/json");

// Check if patient is logged in
if (!isset($_SESSION['id'])) {
    echo json_encode(["success" => false, "message" => "Patient not logged in."]);
    exit();
}

// Database Connection
$servername = "localhost";
$username = "root";  
$password = "";       
$dbname = "HealthSystem";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    echo json_encode(["success" => false, "message" => "Database connection failed: " . $conn->connect_error]);
    exit();
}

// Get POST data
$patient_id = $_SESSION['id'];
$doctor_id = isset($_POST['doctor_id']) ? $_POST['doctor_id'] : null;
$appointment_datetime = isset($_POST['appointment_datetime']) ? $_POST['appointment_datetime'] : null;
$appointment_code = uniqid("APT-");

// Validate Inputs
if (empty($doctor_id) || empty($appointment_datetime)) {
    echo json_encode(["success" => false, "message" => "All fields are required."]);
    exit();
}

// Get Doctor's Name and Specialisation
$stmt = $conn->prepare("SELECT FirstName, LastName, Specialisation FROM doctors WHERE Doc_id = ?");
$stmt->bind_param("i", $doctor_id);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows == 0) {
    echo json_encode(["success" => false, "message" => "Selected doctor does not exist."]);
    exit();
}

$stmt->bind_result($doctor_first_name, $doctor_last_name, $doctor_specialisation);
$stmt->fetch();

$doctor_name = $doctor_first_name . " " . $doctor_last_name . " - " . $doctor_specialisation;

// Insert Appointment
$stmt = $conn->prepare("INSERT INTO appointments (id, appointment_code, doctor_id, doctor_name, appointment_datetime, status) VALUES (?, ?, ?, ?, ?, 'Pending')");

if ($stmt === false) {
    echo json_encode(["success" => false, "message" => "SQL Prepare failed: " . $conn->error]);
    exit();
}

$stmt->bind_param("issss", $patient_id, $appointment_code, $doctor_id, $doctor_name, $appointment_datetime);

if ($stmt->execute()) {
    echo json_encode(["success" => true, "message" => "Appointment booked successfully!", "appointment_code" => $appointment_code]);
} else {
    echo json_encode(["success" => false, "message" => "Failed to book appointment: " . $stmt->error]);
}

$stmt->close();
$conn->close();
?>
