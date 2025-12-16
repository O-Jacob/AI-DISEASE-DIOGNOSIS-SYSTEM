<?php
session_start();
header("Content-Type: application/json");

// Correct path to db_connection.php
include_once __DIR__ . "/../db_connection.php";

// Check if the doctor is logged in
if (!isset($_SESSION['doctor_id'])) {
    echo json_encode(["error" => "Doctor not logged in."]);
    exit();
}

$doctor_id = $_SESSION['doctor_id'];

$sql = "SELECT FirstName, LastName FROM doctors WHERE Doc_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $doctor_id);
$stmt->execute();
$result = $stmt->get_result();

if ($row = $result->fetch_assoc()) {
    echo json_encode([
        "first_name" => $row['FirstName'],
        "last_name" => $row['LastName']
    ]);
} else {
    echo json_encode(["error" => "Doctor not found."]);
}

$stmt->close();
$conn->close();
?>
