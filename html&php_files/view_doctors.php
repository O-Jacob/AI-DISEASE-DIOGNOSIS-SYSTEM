<?php
include 'db_connect.php';

// Fetch doctors from the database
$query = "SELECT Doc_id, FirstName, LastName, Email, Telephone, Specialisation FROM doctors";
$result = $conn->query($query);

// Backend logic for adding doctor
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['addDoctor'])) {
    // Retrieve form data
    $firstName = $conn->real_escape_string($_POST['FirstName']);
    $lastName = $conn->real_escape_string($_POST['LastName']);
    $email = $conn->real_escape_string($_POST['Email']);
    $telephone = $conn->real_escape_string($_POST['Telephone']);
    $specialisation = $conn->real_escape_string($_POST['Specialisation']);
    $password = password_hash($_POST['Password'], PASSWORD_BCRYPT); // Encrypt the password

    // Insert into the doctors table
    $query = "INSERT INTO doctors (FirstName, LastName, Email, Telephone, Specialisation, Password) 
              VALUES ('$firstName', '$lastName', '$email', '$telephone', '$specialisation', '$password')";

    if ($conn->query($query) === TRUE) {
        echo "<script>window.location.href = window.location.href;</script>"; // Reload page to reflect changes
    } else {
        echo "Error: " . $conn->error;
    }
}

// Backend logic for editing doctor
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['editDoctor'])) {
    // Retrieve form data
    $docId = $conn->real_escape_string($_POST['Doc_id']);
    $firstName = $conn->real_escape_string($_POST['FirstName']);
    $lastName = $conn->real_escape_string($_POST['LastName']);
    $email = $conn->real_escape_string($_POST['Email']);
    $telephone = $conn->real_escape_string($_POST['Telephone']);
    $specialisation = $conn->real_escape_string($_POST['Specialisation']);
    $password = !empty($_POST['Password']) ? password_hash($_POST['Password'], PASSWORD_BCRYPT) : null;

    // Update the doctor details in the database
    $query = "UPDATE doctors SET FirstName='$firstName', LastName='$lastName', Email='$email', 
              Telephone='$telephone', Specialisation='$specialisation'";

    if ($password) {
        $query .= ", Password='$password'";
    }

    $query .= " WHERE Doc_id='$docId'";

    if ($conn->query($query) === TRUE) {
        echo "<script>window.location.href = window.location.href;</script>"; // Reload page to reflect changes
    } else {
        echo "Error: " . $conn->error;
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Doctors</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="p-4 bg-light">
    <div class="container">
        <div class="card p-4 rounded shadow">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2>Manage Doctors</h2>
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addDoctorModal">Add Doctor</button>
            </div>

            <?php if ($result && $result->num_rows > 0): ?>
                <table class="table table-bordered">
                    <thead class="table-dark">
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Telephone</th>
                            <th>Specialisation</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td><?= htmlspecialchars($row['FirstName'] . ' ' . $row['LastName']) ?></td>
                                <td><?= htmlspecialchars($row['Email']) ?></td>
                                <td><?= htmlspecialchars($row['Telephone']) ?></td>
                                <td><?= htmlspecialchars($row['Specialisation']) ?></td>
                                <td>
                                    <button class="btn btn-success btn-sm" onclick="editDoctor(
                                        <?= $row['Doc_id'] ?>, 
                                        '<?= htmlspecialchars($row['FirstName']) ?>', 
                                        '<?= htmlspecialchars($row['LastName']) ?>', 
                                        '<?= htmlspecialchars($row['Email']) ?>', 
                                        '<?= htmlspecialchars($row['Telephone']) ?>',
                                        '<?= htmlspecialchars($row['Specialisation']) ?>'
                                    )">Edit</button>
                                    <button class="btn btn-danger btn-sm" onclick="deleteDoctor(<?= $row['Doc_id'] ?>)">Delete</button>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p>No doctors found.</p>
            <?php endif; ?>
        </div>
    </div>

    <!-- Add Doctor Modal -->
    <div class="modal fade" id="addDoctorModal" tabindex="-1">
        <div class="modal-dialog">
            <form id="addDoctorForm" class="modal-content" method="POST">
                <div class="modal-header">
                    <h5 class="modal-title">Add Doctor</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input required type="text" name="FirstName" placeholder="First Name" class="form-control mb-2">
                    <input required type="text" name="LastName" placeholder="Last Name" class="form-control mb-2">
                    <input required type="email" name="Email" placeholder="Email" class="form-control mb-2">
                    <input required type="text" name="Telephone" placeholder="Telephone" class="form-control mb-2">
                    <select required name="Specialisation" class="form-control mb-2">
                        <option value="">Select Specialisation</option>
                        <option value="General Medicine">General Medicine</option>
                        <option value="Pediatrics">Pediatrics</option>
                        <option value="Orthopedics">Orthopedics</option>
                        <option value="Cardiology">Cardiology</option>
                        <option value="Dermatology">Dermatology</option>
                        <option value="Neurology">Neurology</option>
                    </select>
                    <input required type="password" name="Password" placeholder="Password" class="form-control mb-2">
                </div>
                <div class="modal-footer">
                    <button type="submit" name="addDoctor" class="btn btn-primary">Add Doctor</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Edit Doctor Modal -->
    <div class="modal fade" id="editDoctorModal" tabindex="-1">
        <div class="modal-dialog">
            <form id="editDoctorForm" class="modal-content" method="POST">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Doctor</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="Doc_id" id="editDocId">
                    <input required type="text" name="FirstName" id="editFirstName" class="form-control mb-2" placeholder="First Name">
                    <input required type="text" name="LastName" id="editLastName" class="form-control mb-2" placeholder="Last Name">
                    <input required type="email" name="Email" id="editEmail" class="form-control mb-2" placeholder="Email">
                    <input required type="text" name="Telephone" id="editTelephone" class="form-control mb-2" placeholder="Telephone">
                    <select required name="Specialisation" id="editSpecialisation" class="form-control mb-2">
                        <option value="General Medicine">General Medicine</option>
                        <option value="Pediatrics">Pediatrics</option>
                        <option value="Orthopedics">Orthopedics</option>
                        <option value="Cardiology">Cardiology</option>
                        <option value="Dermatology">Dermatology</option>
                        <option value="Neurology">Neurology</option>
                    </select>
                    <input type="password" name="Password" id="editPassword" class="form-control mb-2" placeholder="New Password (optional)">
                </div>
                <div class="modal-footer">
                    <button type="submit" name="editDoctor" class="btn btn-success">Save Changes</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function editDoctor(id, firstName, lastName, email, telephone, specialisation) {
            document.getElementById('editDocId').value = id;
            document.getElementById('editFirstName').value = firstName;
            document.getElementById('editLastName').value = lastName;
            document.getElementById('editEmail').value = email;
            document.getElementById('editTelephone').value = telephone;
            document.getElementById('editSpecialisation').value = specialisation;
            document.getElementById('editPassword').value = '';
            new bootstrap.Modal(document.getElementById('editDoctorModal')).show();
        }

        function deleteDoctor(id) {
            if (confirm("Are you sure you want to delete this doctor?")) {
                fetch('delete_doctor.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: `Doc_id=${id}`
                }).then(r => r.text()).then(res => {
                    if (res === 'success') location.reload();
                    else alert('Failed to delete doctor.');
                });
            }
        }
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php $conn->close(); ?>
