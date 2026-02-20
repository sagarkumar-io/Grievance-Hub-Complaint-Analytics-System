<?php
session_start();
include 'includes/db_connect.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

// ✅ Categories
$categories = ['Hostel','IT Lab','Library','Examination','Other'];
$categoryCounts = [];
foreach ($categories as $cat) {
    $count = $conn->query("SELECT COUNT(*) AS total FROM complaints WHERE category='$cat'")->fetch_assoc()['total'];
    $categoryCounts[] = $count;
}

// ✅ Statuses
$statuses = ['Pending','In Progress','Resolved','Escalated'];
$statusCounts = [];
foreach ($statuses as $status) {
    $count = $conn->query("SELECT COUNT(*) AS total FROM complaints WHERE status='$status'")->fetch_assoc()['total'];
    $statusCounts[] = $count;
}

// ✅ Monthly counts
$monthlyCounts = array_fill(1, 12, 0);
$result = $conn->query("SELECT MONTH(created_at) AS month, COUNT(*) AS total FROM complaints GROUP BY MONTH(created_at)");
while ($row = $result->fetch_assoc()) {
    $monthlyCounts[(int)$row['month']] = $row['total'];
}

// ✅ KPIs
$totalComplaints = $conn->query("SELECT COUNT(*) AS total FROM complaints")->fetch_assoc()['total'];
$resolvedComplaints = $conn->query("SELECT COUNT(*) AS total FROM complaints WHERE status='Resolved'")->fetch_assoc()['total'];

// Example: average resolution time (in days)
$avgResolution = $conn->query("SELECT AVG(TIMESTAMPDIFF(DAY, created_at, resolved_at)) AS avg_days FROM complaints WHERE status='Resolved'")->fetch_assoc()['avg_days'];
$avgResolution = $avgResolution ? round($avgResolution,1) : 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Admin Analytics Dashboard - College CMS</title>
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
  <!-- FontAwesome -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet" />
  <!-- Chart.js -->
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <!-- Custom CSS -->
  <link rel="stylesheet" href="css/style.css" />
</head>
<body>

  <!-- Sidebar Toggle Button -->
  <div class="sidebar-toggle-container">
    <button id="toggleSidebar" class="btn btn-sm btn-outline-dark">
      <i class="fa-solid fa-bars"></i>
    </button>
  </div>

  <!-- Dashboard Container -->
  <div class="dashboard-wrapper d-flex">
    <!-- Sidebar -->
    <nav class="sidebar">
      <h4 class="text-center mb-4 d-flex justify-content-center align-items-center gap-2">
        <i class="fa-solid fa-user-shield"></i>
        <span class="link-text">Admin Panel</span>
      </h4>
      <a href="admin_dashboard.php" class="nav-link"><i class="fa-solid fa-table"></i> Dashboard</a>
      <a href="admin_by_department.php" class="nav-link"><i class="fa-solid fa-building"></i> By Department</a>
      <a href="admin_by_status.php" class="nav-link"><i class="fa-solid fa-filter"></i> By Status</a>
      <a href="admin_analytics.php" class="nav-link active"><i class="fa-solid fa-chart-line"></i> Analytics</a>
      <a href="logout.php" class="nav-link"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
    </nav>

    <!-- Main Content -->
    <main class="content">
      <h2 class="mb-4">Analytics Dashboard</h2>

      <!-- Row 1: Complaint Trends -->
      <div class="row">
        <div class="col-md-6">
          <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">Complaints by Category</div>
            <div class="card-body">
              <canvas id="categoryChart"></canvas>
            </div>
          </div>
        </div>
        <div class="col-md-6">
          <div class="card shadow-sm">
            <div class="card-header bg-success text-white">Complaints by Status</div>
            <div class="card-body">
              <canvas id="statusChart"></canvas>
            </div>
          </div>
        </div>
      </div>

      <!-- Row 2: Monthly Trends -->
      <div class="row">
        <div class="col-md-12">
          <div class="card shadow-sm">
            <div class="card-header bg-info text-white">Complaints per Month</div>
            <div class="card-body">
              <canvas id="monthlyChart"></canvas>
            </div>
          </div>
        </div>
      </div>

      <!-- Row 3: KPIs -->
      <div class="row text-center">
        <div class="col-md-4">
          <div class="card shadow-sm">
            <div class="card-body">
              <h5>Average Resolution Time</h5>
              <span class="badge bg-warning text-dark fs-5"><?php echo $avgResolution; ?> Days</span>
            </div>
          </div>
        </div>
        <div class="col-md-4">
          <div class="card shadow-sm">
            <div class="card-body">
              <h5>Total Complaints</h5>
              <span class="badge bg-primary fs-5"><?php echo $totalComplaints; ?></span>
            </div>
          </div>
        </div>
        <div class="col-md-4">
          <div class="card shadow-sm">
            <div class="card-body">
              <h5>Resolved Complaints</h5>
              <span class="badge bg-success fs-5"><?php echo $resolvedComplaints; ?></span>
            </div>
          </div>
        </div>
      </div>
      <p id="lastSyncedAnalytics" class="text-muted small mt-3"></p>
    </main>
  </div>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

  <!-- Sidebar Toggle Script -->
  <script>
    const toggleSidebar = document.getElementById('toggleSidebar');
    toggleSidebar.addEventListener('click', () => {
      document.body.classList.toggle('sidebar-collapsed');
    });
  </script>

  <!-- Chart.js Scripts -->
  <script>
    // Complaints by Category (Bar Chart)
    new Chart(document.getElementById('categoryChart'), {
      type: 'bar',
      data: {
        labels: <?php echo json_encode($categories); ?>,
        datasets: [{
          label: 'Number of Complaints',
          data: <?php echo json_encode($categoryCounts); ?>,
          backgroundColor: ['#007bff','#28a745','#ffc107','#17a2b8','#6c757d']
        }]
      },
      options: { responsive: true, maintainAspectRatio: false }
    });

    // Complaints by Status (Pie Chart)
    new Chart(document.getElementById('statusChart'), {
      type: 'pie',
      data: {
        labels: <?php echo json_encode($statuses); ?>,
        datasets: [{
          data: <?php echo json_encode($statusCounts); ?>,
          backgroundColor: ['#ffc107','#17a2b8','#28a745','#dc3545']
        }]
      },
      options: { responsive: true, maintainAspectRatio: false }
    });

    // Complaints per Month (Line Chart)
    new Chart(document.getElementById('monthlyChart'), {
      type: 'line',
      data: {
        labels: ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'],
        datasets: [{
          label: 'Complaints',
          data: <?php echo json_encode(array_values($monthlyCounts)); ?>,
          borderColor: '#007bff',
          backgroundColor: 'rgba(0,123,255,0.2)',
          fill: true,
          tension: 0.3
        }]
      },
      options: { responsive: true, maintainAspectRatio: false }
    });

    // ✅ Auto-refresh every 10 seconds
    function refreshAnalytics() {
      location.reload();
    }
    setInterval(refreshAnalytics, 30000);

    // ✅ Timestamp
    const now = new Date();
    document.getElementById("lastSyncedAnalytics").textContent = "Last synced at " + now.toLocaleTimeString('en-IN', { hour12: false });
  </script>
</body>
</html>