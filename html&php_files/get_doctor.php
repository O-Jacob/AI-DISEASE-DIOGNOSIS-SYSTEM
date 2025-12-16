<?php
include 'db_connect.php';

// Get the doctor ID from the URL
$doctor_id = $_GET['id'];

// Prepare and execute the SQL query to fetch the doctor's details by ID
$sql = "SELECT Doc_id, FirstName, LastName, Email, Telephone FROM doctors WHERE Doc_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $doctor_id);
$stmt->execute();
$result = $stmt->get_result();

// Check if doctor exists and return details
if ($result->num_rows > 0) {
    $doctor = $result->fetch_assoc();
    echo json_encode(['status' => 'success', 'data' => $doctor]);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Doctor not found']);
}

$stmt->close();
$conn->close();
?>
