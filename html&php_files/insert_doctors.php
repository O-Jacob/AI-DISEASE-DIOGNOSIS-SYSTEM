<?php
$host = "localhost"; // Database host
$user = "root"; // Database username
$password = ""; // Database password
$database = "HealthSystem"; // Database name

$conn = new mysqli($host, $user, $password, $database);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Array of doctors to insert
$doctors = [
  
    ["Jane", "Akinyi", "jane@gmail.com", "0754638796", "jane1234"]
];

$stmt = $conn->prepare("INSERT INTO Doctors (FirstName, LastName, Email, Telephone, Password) VALUES (?, ?, ?, ?, ?)");
$stmt->bind_param("sssss", $firstName, $lastName, $email, $telephone, $hashed_password);

foreach ($doctors as $doctor) {
    [$firstName, $lastName, $email, $telephone, $password] = $doctor;
    $hashed_password = password_hash($password, PASSWORD_DEFAULT); // Secure hashing
    $stmt->execute();
}

echo "Doctors inserted successfully!";
$stmt->close();
$conn->close();
?>
