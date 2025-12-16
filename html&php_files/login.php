<?php
header("Content-Type: application/json");
session_start();

// Include the database connection file
include 'db_connect.php'; // Ensure this file contains the correct database connection

// Get email and password from the POST request
$email = isset($_POST['email']) ? trim($_POST['email']) : '';
$password = isset($_POST['password']) ? trim($_POST['password']) : '';

// Validate the input
if (empty($email) || empty($password)) {
    echo json_encode(["success" => false, "message" => "Please fill in all fields"]);
    exit(); // Stop further execution if fields are empty
}

// Check if patient credentials are correct
$stmt = $conn->prepare("SELECT id, password FROM patients WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows > 0) {
    $stmt->bind_result($patient_id, $hashed_password);
    $stmt->fetch();

    // Verify the password
    if (password_verify($password, $hashed_password)) {
        // Correct credentials: start the session
        session_regenerate_id(true);  // Prevent session fixation
        $_SESSION['id'] = $patient_id;  // Store the patient ID in the session
        $_SESSION['email'] = $email;   // Store the email in the session
        
        echo json_encode(["success" => true, "message" => "Login successful"]);
    } else {
        echo json_encode(["success" => false, "message" => "Incorrect password"]);
    }
} else {
    echo json_encode(["success" => false, "message" => "Email not found"]);
}

$stmt->close();
$conn->close();
?>
