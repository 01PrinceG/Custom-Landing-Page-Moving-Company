<?php

// Database connection
$host = "localhost";
$user = "root";       // change if needed
$pass = "";           // change if needed
$db   = "moving_db";  // must exist in MySQL

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("DB connection failed: " . $conn->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo "Invalid request.";
    exit;
}

// Sanitize inputs
$name   = $_POST['name']   ?? '';
$email  = $_POST['email']  ?? '';
$phone  = $_POST['phone']  ?? '';

/**
 * Handle both manual and audio form field names.
 * Manual form uses: from_postcode, to_postcode, move_date
 * Audio form uses: backup_from_postcode, backup_to_postcode, backup_move_date
 */
$backup_from = $_POST['backup_from_postcode'] ?? ($_POST['from_postcode'] ?? '');
$backup_to   = $_POST['backup_to_postcode']   ?? ($_POST['to_postcode'] ?? '');
$backup_date = $_POST['backup_move_date']     ?? ($_POST['move_date'] ?? '');

$consent = $_POST['consent'] ?? '';
if ($consent !== 'yes') {
    echo "Consent is required.";
    exit;
}

// Handle audio file upload
$audioFileName = '';
if (isset($_FILES['audio']) && $_FILES['audio']['error'] === UPLOAD_ERR_OK) {
    $uploadDir = __DIR__ . '/../uploads/recordings/';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }
    $audioFileName = uniqid('audio_') . '.wav';
    $destination = $uploadDir . $audioFileName;
    move_uploaded_file($_FILES['audio']['tmp_name'], $destination);
}

// Save to database
$stmt = $conn->prepare("INSERT INTO leads 
    (name, email, phone, backup_from, backup_to, backup_date, audio_file) 
    VALUES (?, ?, ?, ?, ?, ?, ?)");
$stmt->bind_param("sssssss", $name, $email, $phone, $backup_from, $backup_to, $backup_date, $audioFileName);
$stmt->execute();
$stmt->close();

// Send email notification (optional, may fail on localhost without SMTP)
$to = "kahuhipeter0@gmail.com";
$subject = "New Moving Lead";
$message = "A new lead has been submitted:\n\n";
$message .= "Name: $name\nEmail: $email\nPhone: $phone\n";
$message .= "From: $backup_from\nTo: $backup_to\nDate: $backup_date\n";
$message .= "Audio File: $audioFileName\n";

$headers = "From: no-reply@yourdomain.com";

@mail($to, $subject, $message, $headers);

// Redirect to success page
header("Location: success.php");
exit;

?>
