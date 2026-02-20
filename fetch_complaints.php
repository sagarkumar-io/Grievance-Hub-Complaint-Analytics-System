<?php
session_start();
include 'includes/db_connect.php';

if (!isset($_SESSION['student_id'])) {
    exit("Not logged in");
}

$student_id = $_SESSION['student_id'];

// Fetch complaints for this student
$result = $conn->query("SELECT id, category, title, status, created_at 
                        FROM complaints 
                        WHERE student_id = $student_id 
                        ORDER BY created_at DESC");

// Output the table HTML
echo '<table class="table table-hover">
        <thead>
          <tr>
            <th>#</th>
            <th>Category</th>
            <th>Title</th>
            <th>Status</th>
            <th>Submitted On</th>
          </tr>
        </thead>
        <tbody>';

$serial = 1;
while ($row = $result->fetch_assoc()) {
    echo '<tr>
            <td>'.$serial++.'</td>
            <td>'.$row['category'].'</td>
            <td>'.$row['title'].'</td>
            <td><span class="status-badge status-'.strtolower(str_replace(" ", "", $row['status'])).'">'.$row['status'].'</span></td>
            <td>'.$row['created_at'].'</td>
          </tr>';
}

echo '</tbody></table>';

// ✅ Add "Last updated" timestamp
date_default_timezone_set("Asia/Kolkata");
echo '<p class="text-muted small mt-2">Last updated at '.date("H:i:s").'</p>';
?>