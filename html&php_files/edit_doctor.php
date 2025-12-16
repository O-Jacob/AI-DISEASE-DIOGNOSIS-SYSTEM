<?php
include 'db_connect.php';

$id = $_POST['Doc_id'];
$first = $_POST['FirstName'];
$last = $_POST['LastName'];
$email = $_POST['Email'];
$phone = $_POST['Telephone'];
$password = $_POST['Password'];

if (!empty($password)) {
    $hashed = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $conn->prepare("UPDATE doctors SET FirstName=?, LastName=?, Email=?, Telephone=?, Password=? WHERE Doc_id=?");
    $stmt->bind_param("sssssi", $first, $last, $email, $phone, $hashed, $id);
} else {
    $stmt = $conn->prepare("UPDATE doctors SET FirstName=?, LastName=?, Email=?, Telephone=? WHERE Doc_id=?");
    $stmt->bind_param("ssssi", $first, $last, $email, $phone, $id);
}

if ($stmt->execute()) {
    header("Location: view_doctors.php");
} else {
    echo "Error updating doctor.";
}
$conn->close();
