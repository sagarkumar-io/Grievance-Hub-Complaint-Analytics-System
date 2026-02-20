<?php
session_start();
include 'includes/db_connect.php';

echo "<pre>";
print_r($_FILES);
echo "</pre>";
exit;


if (!isset($_SESSION['student_id'])) {
    header("Location: login.php");
    exit;
}

$student_id = $_SESSION['student_id'];
$name = trim($_POST['name']);
$email = trim($_POST['email']);
$phone = trim($_POST['phone']);

// Handle image upload
$imageName = '';
if (isset($_FILES['profile_image']) && $_FILES['profile_image']['error'] === UPLOAD_ERR_OK) {
    $imageTmp = $_FILES['profile_image']['tmp_name'];
    $imageName = time() . '_' . basename($_FILES['profile_image']['name']); // unique filename
    $targetPath = 'uploads/' . $imageName;
    if (!move_uploaded_file($imageTmp, $targetPath)) {
    echo "❌ Failed to upload image.";
    exit;
}
}

// Update query
if ($imageName) {
    $stmt = $conn->prepare("UPDATE students SET name = ?, email = ?, phone = ?, profile_image = ? WHERE id = ?");
    $stmt->bind_param("ssssi", $name, $email, $phone, $imageName, $student_id);
} else {
    $stmt = $conn->prepare("UPDATE students SET name = ?, email = ?, phone = ? WHERE id = ?");
    $stmt->bind_param("sssi", $name, $email, $phone, $student_id);
}

if ($stmt->execute()) {
    header("Location: profile.php?msg=Profile updated successfully");
    exit;
} else {
    echo "Error: " . $stmt->error;
}
?>