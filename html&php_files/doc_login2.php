<?php
session_start();
include_once "../db_connection.php"; // Ensure correct path

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT Doc_id, Password FROM doctors WHERE Email = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
        if (password_verify($password, $row['Password'])) {
            $_SESSION['doctor_id'] = $row['Doc_id']; // Store doctor ID in session
            echo json_encode(["success" => true]);
            exit();
        } else {
            echo json_encode(["error" => "Invalid credentials."]);
        }
    } else {
        echo json_encode(["error" => "Doctor not found."]);
    }

    $stmt->close();
}

$conn->close();
?>
