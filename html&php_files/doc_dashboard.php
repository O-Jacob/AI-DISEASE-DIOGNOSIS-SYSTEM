<?php
session_start();
include 'db_connect.php'; // Database connection file

// Check if doctor is logged in
if (!isset($_SESSION['doctor_id'])) {
    header('Location: doc_login.html');
    exit();
}

$doctor_id = $_SESSION['doctor_id']; // Corrected session variable

// Fetch doctor details (removing last_login if it does not exist)
$sql = "SELECT FirstName, LastName, Email, last_login, profile_pic FROM doctors WHERE Doc_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $doctor_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $doctor = $result->fetch_assoc();
} else {
    echo "<p>Error fetching doctor details.</p>";
    exit();
}
$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Doctor Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free/js/all.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
  <style>
    /* Add background image and style */
    body {
      background-image: url('AI_pic8.jpg'); /* Path to your image */
      background-size: cover;
      background-position: center center;
      background-attachment: fixed;
    }
  </style>
</head>
<body class="bg-gray-100 min-h-screen">

  <!-- Navigation Bar -->
  <nav class="bg-blue-600 p-4 text-white flex justify-between items-center shadow-md">
    <h1 class="text-xl font-bold flex items-center">
      <i class="fas fa-user-md mr-2"></i> Doctor Dashboard
    </h1>
    <a href="doc_login.html" class="bg-red-500 px-4 py-2 rounded-lg hover:bg-red-600 transition">Logout</a>
  </nav>

  <!-- Main Dashboard -->
  <div class="max-w-6xl mx-auto mt-6 p-4">
    <div class="bg-white p-6 rounded-lg shadow-lg flex items-center relative">
      <div class="relative">
        <label for="profile-pic" class="cursor-pointer">
            <img id="profile-image" 
                 src="<?php echo htmlspecialchars('../pics/' . $doctor['profile_pic']); ?>" 
                 alt="Doctor Profile" 
                 class="w-20 h-20 rounded-full border-2 border-blue-500 object-cover">
            <!-- Camera Icon -->
            <span class="absolute bottom-0 right-0 bg-blue-500 text-white p-1 rounded-full cursor-pointer">
                <i class="fas fa-camera"></i>
            </span>
        </label>
        <input type="file" id="profile-pic" accept="image/*" class="hidden" onchange="uploadProfilePicture(event)">
      </div>
      <div class="ml-4">
        <h2 class="text-2xl font-semibold">Welcome, Dr. <?php echo htmlspecialchars($doctor['FirstName'] . ' ' . $doctor['LastName']); ?></h2>
        <p class="text-gray-600">Your last login: <?php echo htmlspecialchars($doctor['last_login'] ?? 'N/A'); ?></p>
      </div>
    </div>

    <!-- Dashboard Sections -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mt-6">

      <!-- Appointments Card -->
      <div class="bg-white p-4 shadow rounded-lg hover:shadow-lg transition duration-300">
        <h3 class="text-xl font-semibold mb-2 flex items-center">
          <i class="fas fa-calendar-alt mr-2 text-blue-500"></i> Upcoming Appointments
        </h3>
        <ul class="text-gray-600" id="appointments-list"></ul>
        <a href="view_appointments.php" class="text-blue-500 hover:underline mt-2 block">View All</a>
        <a href="submit_response.php#respond" class="text-purple-600 hover:underline mt-1 block">Respond to Appointment</a>
      </div>

      <!-- Patient Records Card -->
      <div class="bg-white p-4 shadow rounded-lg hover:shadow-lg transition duration-300">
        <h3 class="text-xl font-semibold mb-2 flex items-center">
          <i class="fas fa-file-medical mr-2 text-green-500"></i> Patient Records
        </h3>
        <p class="text-gray-600">Access and update patient medical records.</p>
        <a href="add_medical_history.php" class="text-blue-500 hover:underline mt-2 block">Add Records</a>
        <a href="view_medical_history.php" class="text-blue-500 hover:underline mt-2 block">View Medical History</a>
      </div>

    </div>
  </div>

  <script>
    function uploadProfilePicture(event) {
      let file = event.target.files[0];
      if (!file) return;

      let formData = new FormData();
      formData.append("profile_pic", file);

      fetch("<?php echo $_SERVER['PHP_SELF']; ?>", { // Use current file to handle request
          method: "POST",
          body: formData,
      })
      .then(response => response.json())
      .then(data => {
          if (data.success) {
              // Update profile image source dynamically without reloading the page
              document.getElementById("profile-image").src = "../pics/" + data.filename;

              alert("Profile picture updated successfully!");
          } else {
              alert("Error: " + data.error);
          }
      })
      .catch(error => {
          console.error("Error uploading profile picture:", error);
          alert("Error uploading the profile picture.");
      });
    }
  </script>

</body>
</html>
