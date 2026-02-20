<?php
include 'includes/db_connect.php';

// Fetch counts
$pendingCount  = $conn->query("SELECT COUNT(*) AS total FROM complaints WHERE status='Pending'")->fetch_assoc()['total'];
$progressCount = $conn->query("SELECT COUNT(*) AS total FROM complaints WHERE status='In Progress'")->fetch_assoc()['total'];
$resolvedCount = $conn->query("SELECT COUNT(*) AS total FROM complaints WHERE status='Resolved'")->fetch_assoc()['total'];
?>

<div class="col-md-4">
  <div class="card text-center shadow-sm">
    <div class="card-body">
      <h5>Total Pending</h5>
      <span class="badge bg-warning text-dark fs-5"><?php echo $pendingCount; ?></span>
    </div>
  </div>
</div>
<div class="col-md-4">
  <div class="card text-center shadow-sm">
    <div class="card-body">
      <h5>In Progress</h5>
      <span class="badge bg-info fs-5"><?php echo $progressCount; ?></span>
    </div>
  </div>
</div>
<div class="col-md-4">
  <div class="card text-center shadow-sm">
    <div class="card-body">
      <h5>Resolved</h5>
      <span class="badge bg-success fs-5"><?php echo $resolvedCount; ?></span>
    </div>
  </div>
</div>