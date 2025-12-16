<?php
// request-reset.php

header("Content-Type: application/json");
include 'db_connect.php';

$email = json_decode(file_get_contents("php://input"))->email;

// Check if email exists in the database
$stmt = $conn->prepare("SELECT id FROM patients WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows > 0) {
    // Generate a reset code
    $reset_code = rand(100000, 999999); // Numeric code (can be improved)

    // Save reset code in the database
    $stmt = $conn->prepare("UPDATE patients SET reset_code = ? WHERE email = ?");
    $stmt->bind_param("is", $reset_code, $email);
    $stmt->execute();

    // Here you can send the reset code to the user's email (you can configure an email service)
    // mail($email, "Password Reset Code", "Your reset code is: $reset_code");

    echo json_encode(["success" => true, "message" => "A reset code has been sent to your email."]);
} else {
    echo json_encode(["success" => false, "message" => "Email not found."]);
}

$stmt->close();
$conn->close();
?>
