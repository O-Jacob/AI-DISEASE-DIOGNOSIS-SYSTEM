<?php
session_start();
include 'db_connect.php'; // Ensure this file exists and is correctly configured

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    if (!empty($email) && !empty($password)) {
        // Query to check if the doctor exists
        $stmt = $conn->prepare("SELECT Doc_id, FirstName, LastName, Password FROM doctors WHERE Email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $stmt->bind_result($doc_id, $firstName, $lastName, $hashed_password);
            $stmt->fetch();

            // Verify password
            if (password_verify($password, $hashed_password)) {
                $_SESSION['doctor_id'] = $doc_id;
                $_SESSION['doctor_name'] = $firstName . " " . $lastName;
                
                header("Location: doc_dashboard.php");
                exit();
            } else {
                echo "<script>alert('Invalid email or password!'); window.location.href='doc_login.html';</script>";
            }
        } else {
            echo "<script>alert('Invalid email or password!'); window.location.href='doc_login.html';</script>";
        }
        $stmt->close();
    } else {
        echo "<script>alert('All fields are required!'); window.location.href='doc_login.html';</script>";
    }
}
?>
