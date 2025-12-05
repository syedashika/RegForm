<?php
// submit.php
require 'db.php';

$fullname = trim($_POST['fullname'] ?? '');
$email    = trim($_POST['email'] ?? '');
$phone    = trim($_POST['phone'] ?? '');
$address  = trim($_POST['address'] ?? '');

// Basic server-side validation
$errors = [];
if ($fullname === '') $errors[] = "Full name is required.";
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Valid email is required.";
if ($phone === '') $errors[] = "Phone is required.";

if (!empty($errors)) {
  // show errors and back link
  echo "<link rel='stylesheet' href='style.css'>";
  echo "<div class='result-box'><h2>Submission Error</h2><ul>";
  foreach ($errors as $e) echo "<li>" . htmlspecialchars($e) . "</li>";
  echo "</ul><p><a href='index.php'>Back to form</a></p></div>";
  exit;
}

// Insert into DB securely
$stmt = $mysqli->prepare("INSERT INTO applicants (fullname, email, phone, address) VALUES (?, ?, ?, ?)");
if (!$stmt) {
    die('Prepare failed: ' . $mysqli->error);
}
$stmt->bind_param('ssss', $fullname, $email, $phone, $address);

if ($stmt->execute()) {
    // Success display nicely
    echo "<link rel='stylesheet' href='style.css'>";
    echo "<div class='result-box'><h2>Registration Successful 🎉</h2>";
    echo "<p><strong>Full Name:</strong> " . htmlspecialchars($fullname) . "</p>";
    echo "<p><strong>Email:</strong> " . htmlspecialchars($email) . "</p>";
    echo "<p><strong>Phone:</strong> " . htmlspecialchars($phone) . "</p>";
    echo "<p><strong>Address:</strong><br>" . nl2br(htmlspecialchars($address)) . "</p>";
    echo "<p><a href='index.php'>Register Another</a> | <a href='view.php'>View All Applicants</a></p></div>";
} else {
    echo "Error inserting: " . htmlspecialchars($stmt->error);
}
$stmt->close();
$mysqli->close();
?>
