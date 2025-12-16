<?php
include 'db_connection.php';
$query = "SELECT id, name FROM doctors";
$result = $conn->query($query);

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo "Doctor ID: " . $row['id'] . " - Name: " . $row['name'] . "<br>";
    }
} else {
    echo "No doctors found.";
}

$conn->close();
?>
