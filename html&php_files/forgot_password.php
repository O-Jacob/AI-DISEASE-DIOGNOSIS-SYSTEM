<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_GET['action']) && $_GET['action'] === 'generate') {
    $data = json_decode(file_get_contents("php://input"), true);
    $email = trim($data['email']);

    if (empty($email)) {
        echo json_encode(["success" => false, "message" => "Email is required"]);
        exit;
    }

    // Simulate email check (optional real DB check can be added)
    $resetCode = rand(100000, 999999);
    $_SESSION['reset_code'] = $resetCode;
    $_SESSION['email'] = $email;

    echo json_encode(["success" => true, "code" => $resetCode]);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_GET['action']) && $_GET['action'] === 'reset') {
    $data = json_decode(file_get_contents("php://input"), true);
    $inputCode = trim($data['resetCode']);
    $newPassword = trim($data['newPassword']);
    $confirmPassword = trim($data['confirmPassword']);

    if (empty($inputCode) || empty($newPassword) || empty($confirmPassword)) {
        echo json_encode(["success" => false, "message" => "All fields are required"]);
        exit;
    }

    if ($newPassword !== $confirmPassword) {
        echo json_encode(["success" => false, "message" => "Passwords do not match"]);
        exit;
    }

    if (!isset($_SESSION['reset_code']) || $_SESSION['reset_code'] != $inputCode) {
        echo json_encode(["success" => false, "message" => "Invalid reset code"]);
        exit;
    }

    // Password reset simulation (you can hash and store in DB here)
    unset($_SESSION['reset_code']); // clear the session after successful reset

    echo json_encode(["success" => true, "message" => "Password has been reset successfully"]);
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Forgot Password</title>
  <style>
    body {
      font-family: Arial;
      background: #f8f8f8;
      padding: 30px;
    }
    .container {
      max-width: 400px;
      margin: auto;
      background: white;
      padding: 20px;
      border-radius: 8px;
      box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }
    input, button {
      width: 100%;
      padding: 10px;
      margin-top: 10px;
    }
    .hidden { display: none; }
    .code-box { font-size: 20px; color: green; text-align: center; margin-top: 10px; }
    .message { color: red; margin-top: 10px; text-align: center; }
  </style>
</head>
<body>
<div class="container">
  <h2>Forgot your password?</h2>
  <p>Reset it here</p>

  <input type="email" id="email" placeholder="Enter your registered email">
  <button onclick="requestResetCode()">Generate Reset Code</button>

  <div id="code-section" class="hidden">
    <p>Use the code below to reset your password:</p>
    <div class="code-box" id="display-code"></div>
  </div>

  <div id="reset-section" class="hidden">
    <input type="text" id="reset-code" placeholder="Enter reset code">
    <input type="password" id="new-password" placeholder="New password">
    <input type="password" id="confirm-password" placeholder="Confirm password">
    <button onclick="resetPassword()">Reset Password</button>
  </div>

  <div class="message" id="message"></div>
</div>

<script>
  function requestResetCode() {
    const email = document.getElementById('email').value.trim();
    const message = document.getElementById('message');
    message.textContent = '';

    fetch('?action=generate', {
      method: 'POST',
      headers: {'Content-Type': 'application/json'},
      body: JSON.stringify({ email })
    })
    .then(res => res.json())
    .then(data => {
      if (data.success) {
        document.getElementById('display-code').textContent = data.code;
        document.getElementById('code-section').classList.remove('hidden');
        document.getElementById('reset-section').classList.remove('hidden');
      } else {
        message.textContent = data.message;
      }
    });
  }

  function resetPassword() {
    const resetCode = document.getElementById('reset-code').value.trim();
    const newPassword = document.getElementById('new-password').value.trim();
    const confirmPassword = document.getElementById('confirm-password').value.trim();
    const message = document.getElementById('message');
    message.textContent = '';

    fetch('?action=reset', {
      method: 'POST',
      headers: {'Content-Type': 'application/json'},
      body: JSON.stringify({ resetCode, newPassword, confirmPassword })
    })
    .then(res => res.json())
    .then(data => {
      if (data.success) {
        message.style.color = "green";
        message.textContent = data.message;
        document.getElementById('reset-section').classList.add('hidden');
      } else {
        message.style.color = "red";
        message.textContent = data.message;
      }
    });
  }
</script>
</body>
</html>
