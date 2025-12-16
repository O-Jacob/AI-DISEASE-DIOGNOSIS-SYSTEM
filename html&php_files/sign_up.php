<?php
// Database configuration
$servername = "localhost";
$username = "root"; // Change this if necessary
$password = ""; // Your MySQL password
$dbname = "HealthSystem";

// Create a connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get POST data from the form
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $firstName = mysqli_real_escape_string($conn, $_POST['firstName']);
    $lastName = mysqli_real_escape_string($conn, $_POST['lastName']);
    $gender = mysqli_real_escape_string($conn, $_POST['gender']);
    $dob = mysqli_real_escape_string($conn, $_POST['dob']);
    $email = mysqli_real_escape_string($conn, $_POST['signUpEmail']);
    $password = mysqli_real_escape_string($conn, $_POST['signUpPassword']);

    // Simple validation
    if (empty($firstName) || empty($lastName) || empty($gender) || empty($dob) || empty($email) || empty($password)) {
        echo "All fields are required!";
        exit();
    }

    // Ensure password is at least 8 characters long
    if (strlen($password) < 8) {
        echo "Password must be at least 8 characters!";
        exit();
    }

    // Check if email already exists
    $checkEmail = "SELECT * FROM patients WHERE email='$email'";
    $result = $conn->query($checkEmail);

    if ($result->num_rows > 0) {
        echo "Email is already registered! <a href='login.html'>Login here</a>";
        exit();
    }

    // Hash the password (security best practice)
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    // Insert into database
    $sql = "INSERT INTO patients (first_name, last_name, gender, dob, email, password) VALUES ('$firstName', '$lastName', '$gender', '$dob', '$email', '$hashedPassword')";

    if ($conn->query($sql) === TRUE) {
        echo "Sign-up successful! Redirecting...";
        header("refresh:3;url=login.html"); // Redirects to login page after 3 seconds
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}

$conn->close();
?>
