<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "healthsystem";

// Create DB connection
$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get user input and sanitize
$inputText = isset($_POST['symptom']) ? strtolower(trim($_POST['symptom'])) : '';
$inputText = $conn->real_escape_string($inputText);

// Step 1: Fetch all distinct keywords
$keywordQuery = "SELECT DISTINCT keyword FROM symptoms_diseases";
$keywordResult = $conn->query($keywordQuery);

$matchedKeywords = [];

if ($keywordResult->num_rows > 0) {
    while ($row = $keywordResult->fetch_assoc()) {
        $keyword = strtolower($row['keyword']);
        if (strpos($inputText, $keyword) !== false) {
            $matchedKeywords[] = $keyword;
        }
    }
}

// Step 2: If any keyword matches found, fetch related disease info
if (!empty($matchedKeywords)) {
    $placeholders = implode(',', array_fill(0, count($matchedKeywords), '?'));
    $stmt = $conn->prepare("SELECT keyword AS disease, symptoms, treatment FROM symptoms_diseases WHERE keyword IN ($placeholders)");
    $stmt->bind_param(str_repeat('s', count($matchedKeywords)), ...$matchedKeywords);
    $stmt->execute();
    $result = $stmt->get_result();

    echo '<table style="width: 100%; border-collapse: collapse; margin-top: 10px;">';

    while ($row = $result->fetch_assoc()) {
        echo '<tr>
                <td style="padding: 10px; border: 1px solid #ddd;"><strong>Symptom:</strong> ' . htmlspecialchars($row['symptoms']) . '</td>
              </tr>
              <tr>
                <td style="padding: 10px; border: 1px solid #ddd;"><strong>Disease:</strong> ' . htmlspecialchars($row['disease']) . '</td>
              </tr>
              <tr>
                <td style="padding: 10px; border: 1px solid #ddd;"><strong>Treatment:</strong> ' . nl2br(htmlspecialchars($row['treatment'])) . '</td>
              </tr>
              <tr><td colspan="1" style="height: 10px;"></td></tr>';
    }

    echo '</table>';
} else {
    echo '<p style="padding: 10px; color: red;">No matching records found.</p>';
}

$conn->close();
?>
