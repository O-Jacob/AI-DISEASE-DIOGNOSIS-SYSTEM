<?php
include 'db_connect.php';

$id = $_POST['Doc_id'];
$stmt = $conn->prepare("DELETE FROM doctors WHERE Doc_id=?");
$stmt->bind_param("i", $id);

echo $stmt->execute() ? 'success' : 'error';

$conn->close();
