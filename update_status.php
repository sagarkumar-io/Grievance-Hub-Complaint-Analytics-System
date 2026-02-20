<?php
session_start();
include 'includes/db_connect.php';

if (!isset($_SESSION['admin_id'])) {
    exit("❌ Not logged in");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = intval($_POST['id']);
    $status = $_POST['status'];

    // Allowed statuses
    $allowed = ['Pending', 'In Progress', 'Resolved'];
    if (!in_array($status, $allowed)) {
        exit("❌ Invalid status");
    }

    // ✅ Update query with resolved_at logic
    if ($status === "Resolved") {
        $stmt = $conn->prepare("UPDATE complaints SET status = ?, resolved_at = NOW() WHERE id = ?");
    } else {
        $stmt = $conn->prepare("UPDATE complaints SET status = ?, resolved_at = NULL WHERE id = ?");
    }

    $stmt->bind_param("si", $status, $id);

    if ($stmt->execute()) {
        echo "✅ Status updated to '$status'";
    } else {
        echo "❌ Update failed: " . $conn->error;
    }
} else {
    echo "❌ Invalid request";
}
?>