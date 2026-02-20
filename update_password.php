<?php
session_start();
include 'includes/db_connect.php';

if (!isset($_SESSION['student_id'])) {
    echo "Session expired.";
    exit;
}

$student_id = $_SESSION['student_id'];
$current = $_POST['current'];
$new = $_POST['new'];

// Fetch current hashed password
$stmt = $conn->prepare("SELECT password FROM students WHERE id = ?");
$stmt->bind_param("i", $student_id);
$stmt->execute();
$stmt->bind_result($hashed);
$stmt->fetch();
$stmt->close();

// Verify current password
if (!password_verify($current, $hashed)) {
    echo "Current password is incorrect.";
    exit;
}

// Hash new password
$new_hashed = password_hash($new, PASSWORD_DEFAULT);

// Update password
$stmt = $conn->prepare("UPDATE students SET password = ? WHERE id = ?");
$stmt->bind_param("si", $new_hashed, $student_id);
if ($stmt->execute()) {
    echo "Password updated successfully.";
} else {
    echo "Error updating password.";
}
?>