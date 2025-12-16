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

// Handle Delete request
if (isset($_POST['delete_user'])) {
    $user_id = $_POST['delete_user'];
    $stmt = $conn->prepare("DELETE FROM patients WHERE id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $stmt->close();
    header("Location: registered_users.php");
    exit;
}

// Handle Edit (Update) request
if (isset($_POST['edit_user'])) {
    $user_id    = $_POST['user_id'];
    $first_name = $_POST['first_name'];
    $last_name  = $_POST['last_name'];
    $gender     = $_POST['gender'];
    $dob        = $_POST['dob'];
    $email      = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);

    // Validate email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "Invalid email format.";
        exit;
    }

    // Prepare the UPDATE query
    $stmt = $conn->prepare("UPDATE patients SET first_name = ?, last_name = ?, gender = ?, dob = ?, email = ? WHERE id = ?");
    $stmt->bind_param("sssssi", $first_name, $last_name, $gender, $dob, $email, $user_id);
    $stmt->execute();
    $stmt->close();
    header("Location: registered_users.php");
    exit;
}

// Fetch users from the database
$sql = "SELECT id, first_name, last_name, gender, dob, email, created_at FROM patients";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registered Users</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free/js/all.min.js"></script>
    <style>
        table {
            table-layout: auto; /* Automatically adjusts column width based on content */
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            text-align: center;
            padding: 12px;
            max-width: 550px;
        }
        th {
            background-color: #007bff;
            color: white;
        }
        tr:nth-child(even) {
            background-color: #f3f4f6;
        }
        input, select {
            width: 100%;
            padding: 8px;
            border-radius: 4px;
        }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-6">
    <div class="w-full max-w-3xl container">
        <h2 class="text-3xl font-bold text-center mb-6 text-gray-700">
            <i class="fas fa-users icon"></i> Registered Users
        </h2>

        <table class="min-w-full divide-y divide-gray-300 shadow-lg rounded-lg overflow-hidden">
            <thead class="bg-blue-600">
                <tr>
                    <th class="px-4 py-3 text-sm font-semibold text-white">#</th>
                    <th class="px-4 py-3 text-sm font-semibold text-white"><i class="fas fa-user"></i> First Name</th>
                    <th class="px-4 py-3 text-sm font-semibold text-white"><i class="fas fa-user"></i> Last Name</th>
                    <th class="px-4 py-3 text-sm font-semibold text-white"><i class="fas fa-venus-mars"></i> Gender</th>
                    <th class="px-4 py-3 text-sm font-semibold text-white"><i class="fas fa-calendar-alt"></i> Date of Birth</th>
                    <th class="px-4 py-3 text-sm font-semibold text-white"><i class="fas fa-envelope"></i> Email</th>
                    <th class="px-4 py-3 text-sm font-semibold text-white"><i class="fas fa-clock"></i> Registered At</th>
                    <th class="px-4 py-3 text-sm font-semibold text-white"><i class="fas fa-cogs"></i> Actions</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                <?php
                if ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        // If this row is in edit mode, show an inline form.
                        if (isset($_GET['edit']) && $_GET['edit'] == $row['id']) {
                            echo "<tr>";
                            echo "<form method='post' action='registered_users.php'>";
                            echo "<td class='px-4 py-3'>" . $row["id"] . "<input type='hidden' name='user_id' value='" . $row["id"] . "'></td>";
                            echo "<td class='px-4 py-3'><input type='text' name='first_name' value='" . $row["first_name"] . "' class='border rounded p-1'></td>";
                            echo "<td class='px-4 py-3'><input type='text' name='last_name' value='" . $row["last_name"] . "' class='border rounded p-1'></td>";
                            echo "<td class='px-4 py-3'><select name='gender' class='border rounded p-1'>
                                    <option value='Male'" . ($row["gender"] == "Male" ? " selected" : "") . ">Male</option>
                                    <option value='Female'" . ($row["gender"] == "Female" ? " selected" : "") . ">Female</option>
                                  </select></td>";
                            echo "<td class='px-4 py-3'><input type='date' name='dob' value='" . $row["dob"] . "' class='border rounded p-1'></td>";
                            echo "<td class='px-4 py-3'><input type='email' name='email' value='" . $row["email"] . "' class='border rounded p-1'></td>";
                            echo "<td class='px-4 py-3'>" . $row["created_at"] . "</td>";
                            echo "<td class='px-4 py-3'>
                                    <button type='submit' name='edit_user' class='bg-green-500 text-white px-3 py-1 rounded'>Save</button>
                                    <a href='registered_users.php' class='bg-gray-500 text-white px-3 py-1 rounded'>Cancel</a>
                                  </td>";
                            echo "</form>";
                            echo "</tr>";
                        } else {
                            // Display normal row with Edit and Delete buttons
                            echo "<tr>";
                            echo "<td class='px-4 py-3'>" . $row["id"] . "</td>";
                            echo "<td class='px-4 py-3'>" . $row["first_name"] . "</td>";
                            echo "<td class='px-4 py-3'>" . $row["last_name"] . "</td>";
                            echo "<td class='px-4 py-3'>" . $row["gender"] . "</td>";
                            echo "<td class='px-4 py-3'>" . $row["dob"] . "</td>";
                            echo "<td class='px-4 py-3'>" . $row["email"] . "</td>";
                            echo "<td class='px-4 py-3'>" . $row["created_at"] . "</td>";
                            echo "<td class='px-4 py-3'>
                                    <a href='registered_users.php?edit=" . $row["id"] . "' class='bg-green-500 text-white px-3 py-1 rounded'>Edit</a>
                                    <form method='post' action='registered_users.php' class='inline-block' onsubmit='return confirm(\"Are you sure you want to delete this user?\")'>
                                        <input type='hidden' name='delete_user' value='" . $row["id"] . "'>
                                        <button type='submit' class='bg-red-500 text-white px-3 py-1 rounded'>Delete</button>
                                    </form>
                                  </td>";
                            echo "</tr>";
                        }
                    }
                } else {
                    echo "<tr><td colspan='8' class='text-center p-4'>No users found</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</body>
</html>

<?php
$conn->close();
?>
