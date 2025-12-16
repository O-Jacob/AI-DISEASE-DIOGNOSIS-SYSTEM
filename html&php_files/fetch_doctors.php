<?php
header("Content-Type: application/json");

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "HealthSystem";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    echo json_encode(["success" => false, "message" => "Connection failed: " . $conn->connect_error]);
    exit();
}

$sql = "SELECT Doc_id, FirstName, LastName, Specialisation FROM doctors";
$result = $conn->query($sql);

$doctors = [];

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $doctors[] = [
            "Doc_id" => $row['Doc_id'],
            "DisplayName" => "Dr. " . $row['FirstName'] . " " . $row['LastName'] . " - " . $row['Specialisation']
        ];
    }
    echo json_encode($doctors);
} else {
    echo json_encode([]);
}

$conn->close();
?>
