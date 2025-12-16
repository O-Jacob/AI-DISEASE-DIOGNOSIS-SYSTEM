<?php
// reset-password.php

header("Content-Type: application/json");
include 'db_connect.php';

$data = json_decode(file_get_contents("php://input"));
$reset_code = $data->resetCode;
$new_password = $data->newPassword;

// Check if the reset code exists and matches
$stmt = $conn->prepare("SELECT id FROM patients WHERE reset_code = ?");
$stmt->bind_param("s", $reset_code);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows > 0) {
    // Proceed to update the password
    $hashed_password = password_hash($new_password, PASSWORD_BCRYPT);
    $stmt = $conn->prepare("UPDATE patients SET password = ?, reset_code = NULL WHERE reset_code = ?");
    $stmt->bind_param("ss", $hashed_password, $reset_code);
    $stmt->execute();

    echo json_encode(["success" => true, "message" => "Password has been successfully reset!"]);
} else {
    echo json_encode(["success" => false, "message" => "Invalid reset code."]);
}

$stmt->close();
$conn->close();
?>
