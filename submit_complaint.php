<?php
session_start();
include 'includes/db_connect.php';

if (!isset($_SESSION['student_id'])) {
    exit("<div class='alert alert-danger text-center'>❌ Not logged in</div>");
}

$student_id = $_SESSION['student_id'];

// Validate input
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $category   = trim($_POST['category']);
    $title      = trim($_POST['title']);
    $description= trim($_POST['description']);

    if ($category && $title && $description) {
        $stmt = $conn->prepare("INSERT INTO complaints (student_id, category, title, description) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("isss", $student_id, $category, $title, $description);

        if ($stmt->execute()) {
            echo "<div class='alert alert-success text-center'>✅ Complaint submitted successfully!</div>";
        } else {
            echo "<div class='alert alert-danger text-center'>❌ Error submitting complaint: " . $conn->error . "</div>";
        }
    } else {
        echo "<div class='alert alert-warning text-center'>⚠️ Please fill in all fields.</div>";
    }
} else {
    echo "<div class='alert alert-danger text-center'>❌ Invalid request</div>";
}
?>