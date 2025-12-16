<?php
// Connect to the HealthSystem database (not 'appointments')
$conn = new mysqli("localhost", "root", "", "HealthSystem");

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle status update
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update'])) {
    $code = $_POST['appointment_code'];
    $new_status = $_POST['status'];

    $stmt = $conn->prepare("UPDATE appointments SET status = ? WHERE appointment_code = ?");
    $stmt->bind_param("ss", $new_status, $code);
    $stmt->execute();
    $stmt->close();
}

// Handle deletion
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['delete'])) {
    $code = $_POST['appointment_code'];

    $stmt = $conn->prepare("DELETE FROM appointments WHERE appointment_code = ?");
    $stmt->bind_param("s", $code);
    $stmt->execute();
    $stmt->close();
}

// Fetch appointments
$result = $conn->query("SELECT appointment_code, id, doctor_id, appointment_datetime, status, doctor_name, response FROM appointments");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View Appointments and Responses</title>
    <style>
    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background-color: #f2f5f9;
        margin: 0;
        padding: 20px;
    }

    h2 {
        text-align: center;
        color: #333;
        margin-bottom: 30px;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        background-color: #fff;
        border-radius: 8px;
        overflow: hidden;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.06);
    }

    th, td {
        padding: 14px 16px;
        text-align: left;
        border-bottom: 1px solid #e0e0e0;
    }

    th {
        background-color: #007BFF;
        color: white;
        font-weight: normal;
    }

    tr:hover {
        background-color: #f9f9f9;
    }

    select {
        padding: 6px 8px;
        font-size: 14px;
        border-radius: 4px;
        border: 1px solid #ccc;
        width: 100%;
        background-color: #fdfdfd;
    }

    input[type="submit"] {
        padding: 6px 12px;
        font-size: 14px;
        margin: 2px 4px;
        border: none;
        border-radius: 4px;
        cursor: pointer;
        transition: background-color 0.3s;
    }

    input[type="submit"][name="update"] {
        background-color: #28a745;
        color: white;
    }

    input[type="submit"][name="update"]:hover {
        background-color: #218838;
    }

    input[type="submit"][name="delete"] {
        background-color: #dc3545;
        color: white;
    }

    input[type="submit"][name="delete"]:hover {
        background-color: #c82333;
    }

    @media (max-width: 768px) {
        table, thead, tbody, th, td, tr {
            display: block;
        }

        tr {
            margin-bottom: 15px;
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 10px;
        }

        td {
            position: relative;
            padding-left: 50%;
        }

        td:before {
            content: attr(data-label);
            position: absolute;
            left: 10px;
            font-weight: bold;
            color: #555;
        }

        th {
            display: none;
        }
    }
</style>

</head>
<body>
    <h2>Appointments List</h2>
    <table>
        <tr>
            <th>Appointment Code</th>
            <th>Patient ID</th>
            <th>Doctor ID</th>
            <th>Appointment Date & Time</th>
            <th>Status</th>
            <th>Doctor Name</th>
            <th>Response</th>
            <th>Actions</th>
        </tr>

        <?php while ($row = $result->fetch_assoc()) { ?>
            <tr>
                <form method="post">
                    <td><?= htmlspecialchars($row['appointment_code']) ?></td>
                    <td><?= htmlspecialchars($row['id']) ?></td>
                    <td><?= htmlspecialchars($row['doctor_id']) ?></td>
                    <td><?= htmlspecialchars($row['appointment_datetime']) ?></td>
                    <td>
                        <select name="status">
                            <option value="Pending" <?= $row['status'] == 'Pending' ? 'selected' : '' ?>>Pending</option>
                            <option value="Completed" <?= $row['status'] == 'Completed' ? 'selected' : '' ?>>Completed</option>
                        </select>
                    </td>
                    <td><?= htmlspecialchars($row['doctor_name']) ?></td>
                    <td><?= htmlspecialchars($row['response']) ?></td>
                    <td>
                        <input type="hidden" name="appointment_code" value="<?= $row['appointment_code'] ?>">
                        <input type="submit" name="update" value="Save Changes">
                        <input type="submit" name="delete" value="Delete Appointment" onclick="return confirm('Are you sure you want to delete this appointment?');">
                    </td>
                </form>
            </tr>
        <?php } ?>
    </table>
</body>
</html>

<?php
$conn->close();
?>
