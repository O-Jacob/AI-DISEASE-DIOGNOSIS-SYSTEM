<?php
$conn = new mysqli("localhost", "root", "", "HealthSystem");

$data = json_decode(file_get_contents("php://input"), true);
$email = $data['email'];

// Generate a reset code
$resetCode = rand(100000, 999999);

// Prepare the query to update reset code in the database
$query = $conn->prepare("UPDATE patients SET reset_code=? WHERE email=?");
$query->bind_param("ss", $resetCode, $email);
$query->execute();

// Send reset code to the user (This is just a placeholder; implement your email system)
if ($query->affected_rows > 0) {
    echo json_encode(["success" => true, "message" => "Reset code sent to $email."]);
} else {
    echo json_encode(["success" => false, "message" => "Email not found."]);
}
?>
