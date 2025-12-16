<?php
header("Content-Type: application/json");

// Database connection
$conn = new mysqli("localhost", "root", "", "HealthSystem");

// Check connection
if ($conn->connect_error) {
    echo json_encode(["success" => false, "message" => "Connection failed: " . $conn->connect_error]);
    exit();
}

// Fetch doctors with specialization
$sql = "SELECT Doc_id, FirstName, LastName, Specialization FROM doctors";
$result = $conn->query($sql);

$doctors = [];
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $doctors[] = $row;
    }
}

echo json_encode($doctors);
$conn->close();
?>
