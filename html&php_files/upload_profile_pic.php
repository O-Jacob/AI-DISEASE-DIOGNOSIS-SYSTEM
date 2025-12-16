<?php
// Include your database connection
require_once 'db_connection.php'; // Make sure the path is correct

header('Content-Type: application/json');

// Check if a file was uploaded
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['profile_pic'])) {
    $file = $_FILES['profile_pic'];

    // Validate file type
    $allowed_exts = ['jpg', 'jpeg', 'png', 'gif'];
    $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
    if (!in_array(strtolower($ext), $allowed_exts)) {
        echo json_encode(['success' => false, 'error' => 'Invalid file type.']);
        exit();
    }

    // Create a unique file name to avoid collisions
    $newFileName = uniqid('profile_', true) . '.' . $ext;
    $uploadDir = '../pics/'; // Ensure this directory exists and is writable
    $uploadPath = $uploadDir . $newFileName;

    // Move the uploaded file
    if (move_uploaded_file($file['tmp_name'], $uploadPath)) {
        // Assuming you have a way to get the doctor ID
        // Replace this with the actual doctor ID (e.g., from session or authentication)
        $doctor_id = 445585; // Example doctor ID

        // Create the SQL query to update the profile picture in the database
        $sql = "UPDATE doctors SET profile_pic = ? WHERE Doc_id = ?";

        // Prepare the query
        if ($stmt = $conn->prepare($sql)) {
            // Bind the parameters (string for filename, integer for doctor ID)
            $stmt->bind_param("si", $newFileName, $doctor_id);

            // Execute the query
            if ($stmt->execute()) {
                // Return the new filename to the frontend
                echo json_encode(['success' => true, 'filename' => $newFileName]);
            } else {
                // Database update failed
                echo json_encode(['success' => false, 'error' => 'Database update failed.']);
            }

            // Close the statement
            $stmt->close();
        } else {
            // Query preparation failed
            echo json_encode(['success' => false, 'error' => 'Database query preparation failed.']);
        }
    } else {
        // File upload failed
        echo json_encode(['success' => false, 'error' => 'Failed to upload file.']);
    }
} else {
    // No file uploaded
    echo json_encode(['success' => false, 'error' => 'No file uploaded.']);
}
?>
