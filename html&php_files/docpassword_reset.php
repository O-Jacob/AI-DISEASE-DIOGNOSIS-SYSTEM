<?php
session_start();
$conn = new mysqli("localhost", "root", "", "HealthSystem");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Request Reset Code
if (isset($_POST['request_code'])) {
    $email = trim($_POST['email']);

    // Prepared statement to check if email exists
    $stmt = $conn->prepare("SELECT email FROM doctors WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $reset_code = rand(100000, 999999); // Generate 6-digit code
        $_SESSION['reset_code'] = $reset_code;
        $_SESSION['email'] = $email;

        // Store reset code in the database
        $updateStmt = $conn->prepare("UPDATE doctors SET reset_code = ? WHERE email = ?");
        $updateStmt->bind_param("ss", $reset_code, $email);
        $updateStmt->execute();

        echo "<p style='color: green; font-weight: bold;'>Your reset code: $reset_code</p>";
    } else {
        echo "<p style='color: red;'>Email not found!</p>";
    }
    $stmt->close();
}

// Reset Password
if (isset($_POST['reset_password'])) {
    if (!isset($_SESSION['email'])) {
        echo "<p style='color: red;'>Session expired. Request a new code.</p>";
        exit;
    }

    $entered_code = trim($_POST['code']);
    $new_password = password_hash(trim($_POST['new_password']), PASSWORD_DEFAULT);
    $email = $_SESSION['email'];

    // Verify the code
    $stmt = $conn->prepare("SELECT reset_code FROM doctors WHERE email = ? AND reset_code = ?");
    $stmt->bind_param("ss", $email, $entered_code);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        // Update password and clear reset code
        $updateStmt = $conn->prepare("UPDATE doctors SET password = ?, reset_code = NULL WHERE email = ?");
        $updateStmt->bind_param("ss", $new_password, $email);
        $updateStmt->execute();

        echo "<p style='color: green; font-weight: bold;'>Password reset successfully!</p>";
        session_destroy();
    } else {
        echo "<p style='color: red;'>Invalid code!</p>";
    }
    $stmt->close();
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password</title>
</head>
<body>
    <h2>Forgot Password</h2>
    <form method="POST">
        <input type="email" name="email" placeholder="Enter your email" required>
        <button type="submit" name="request_code">Get Reset Code</button>
    </form>

    <h2>Enter Reset Code</h2>
    <form method="POST">
        <input type="text" name="code" placeholder="Enter code" required>
        <input type="password" name="new_password" placeholder="New password" required>
        <button type="submit" name="reset_password">Reset Password</button>
    </form>
</body>
</html>
