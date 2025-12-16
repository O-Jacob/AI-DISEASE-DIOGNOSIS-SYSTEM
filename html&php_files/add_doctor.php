<?php
include 'db_connect.php';

$first = $_POST['FirstName'];
$last = $_POST['LastName'];
$email = $_POST['Email'];
$phone = $_POST['Telephone'];
$password = password_hash($_POST['Password'], PASSWORD_DEFAULT);

$stmt = $conn->prepare("INSERT INTO doctors (FirstName, LastName, Email, Telephone, Password) VALUES (?, ?, ?, ?, ?)");
$stmt->bind_param("sssss", $first, $last, $email, $phone, $password);

if ($stmt->execute()) {
    header("Location: view_doctors.php");
} else {
    echo "Error adding doctor.";
}
$conn->close();
