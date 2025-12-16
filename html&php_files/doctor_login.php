<?php
session_start();
$host = "localhost";
$user = "root";  
$pass = "";      
$dbname = "HealthSystem";

// Connect to database
$conn = new mysqli($host, $user, $pass, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if form data is submitted
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    // Prepare SQL query to fetch doctor details
    $sql = "SELECT id, name, password FROM doctors WHERE email = ? LIMIT 1";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $doctor = $result->fetch_assoc();
        if (password_verify($password, $doctor['password'])) {
            // Store doctor details in session
            $_SESSION['doctor_id'] = $doctor['id'];
            $_SESSION['doctor_name'] = $doctor['name'];

            // Redirect to dashboard
            header("Location: doc_dashboard.html");
            exit();
        } else {
            echo "<script>alert('Incorrect password'); window.location.href='doc_login.html';</script>";
            exit();
        }
    } else {
        echo "<script>alert('No account found with this email'); window.location.href='doc_login.html';</script>";
        exit();
    }

    $stmt->close();
}

$conn->close();
?>
