<?php
session_start();
include 'includes/db_connect.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

// ✅ Fetch total complaints count
$countResult = $conn->query("SELECT COUNT(*) AS total FROM complaints");
$countRow = $countResult->fetch_assoc();
$totalComplaints = $countRow['total'];

// ✅ Fetch complaints with student info
$result = $conn->query("
    SELECT c.id, s.name AS student_name, s.email, c.category, c.title, c.description, c.status, c.created_at
    FROM complaints c
    JOIN students s ON c.student_id = s.id
    ORDER BY c.created_at DESC
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Admin Dashboard - College CMS</title>
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
  <!-- FontAwesome -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="css/style.css" />
  <link rel="stylesheet" href="css/admin_dashboard.css">
  <style>
    /* Fade-in animation */
    .fade-in {
      animation: fadeIn 0.6s ease-in-out;
    }
    @keyframes fadeIn {
      from { opacity: 0; }
      to   { opacity: 1; }
    }
  </style>
</head>
<body>
  <!-- Sidebar Toggle Button -->
  <div class="sidebar-toggle-container">
    <button id="toggleSidebar" class="btn btn-sm btn-outline-dark">
      <i class="fa-solid fa-bars"></i>
    </button>
  </div>

  <div class="container-fluid">
    <div class="row">
      <!-- Sidebar -->
      <nav class="col-md-3 col-lg-2 sidebar">
        <h4 class="text-center mb-4 d-flex justify-content-center align-items-center gap-2">
          <i class="fa-solid fa-user-shield"></i>
          <span class="link-text">Admin Panel</span>
        </h4>
        <a href="admin_dashboard.php" class="nav-link active"><i class="fa-solid fa-table"></i> Dashboard</a>
        <a href="admin_by_department.php" class="nav-link"><i class="fa-solid fa-building"></i> By Department</a>
        <a href="admin_by_status.php" class="nav-link"><i class="fa-solid fa-filter"></i> By Status</a>
        <a href="admin_analytics.php" class="nav-link"><i class="fa-solid fa-chart-line"></i> Analytics</a>
        <a href="logout.php" class="nav-link"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
      </nav>

      <!-- Main Content -->
      <main class="col-md-9 col-lg-10 content">
        <div class="d-flex justify-content-between align-items-center mb-4">
          <div>
          <h2 class="mb-0">Welcome, <?php echo $_SESSION['admin_name']; ?> 👋</h2>
          <small class="text-muted"><?php echo $_SESSION['admin_email']; ?></small>
        </div>
          <span class="badge bg-primary p-2">Total Complaints: <?php echo $totalComplaints; ?></span>
        </div>

        <!-- Complaints Table -->
        <div class="card shadow-sm mb-4">
          <div class="card-header bg-dark text-white">
            <h5 class="mb-0">All Complaints</h5>
          </div>
          <div class="card-body">
            <div id="complaintsTable">
              <table class="table table-hover">
                <thead>
                  <tr>
                    <th>ID</th>
                    <th>Student</th>
                    <th>Category</th>
                    <th>Title</th>
                    <th>Description</th>
                    <th>Status</th>
                    <th>Submitted On</th>
                    <th>Action</th>
                  </tr>
                </thead>
                <tbody>
                  <?php while($row = $result->fetch_assoc()): ?>
                    <tr>
                      <td><?php echo $row['id']; ?></td>
                      <td><?php echo $row['student_name']; ?> (<?php echo $row['email']; ?>)</td>
                      <td><?php echo $row['category']; ?></td>
                      <td><?php echo $row['title']; ?></td>
                      <td><?php echo $row['description']; ?></td>
                      <td>
                        <span class="status-badge status-<?php echo strtolower(str_replace(' ', '', $row['status'])); ?>">
                          <?php echo $row['status']; ?>
                        </span>
                      </td>
                      <td><?php echo $row['created_at']; ?></td>
                      <td>
                        <!-- ✅ AJAX dropdown -->
                        <select class="form-select form-select-sm status-dropdown" data-id="<?php echo $row['id']; ?>">
                          <option value="Pending" <?php if($row['status']=="Pending") echo "selected"; ?>>Pending</option>
                          <option value="In Progress" <?php if($row['status']=="In Progress") echo "selected"; ?>>In Progress</option>
                          <option value="Resolved" <?php if($row['status']=="Resolved") echo "selected"; ?>>Resolved</option>
                        </select>
                      </td>
                    </tr>
                  <?php endwhile; ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>

        <!-- Analytics Section -->
        <div id="analyticsSection" class="row">
          <?php
          $pendingCount = $conn->query("SELECT COUNT(*) AS total FROM complaints WHERE status='Pending'")->fetch_assoc()['total'];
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
        </div>
        <p id="lastSyncedAdmin" class="text-muted small mt-2"></p>
      </main>
    </div>
  </div>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

  <!-- Sidebar Toggle Script + Auto Refresh -->
  <script>
    const toggleSidebar = document.getElementById("toggleSidebar");
    toggleSidebar.addEventListener("click", () => {
      document.body.classList.toggle("sidebar-collapsed");
    });

    // ✅ AJAX status update
    document.addEventListener("change", function(e) {
      if (e.target.classList.contains("status-dropdown")) {
        const complaintId = e.target.getAttribute("data-id");
        const newStatus = e.target.value;

        fetch("update_status.php", {
          method: "POST",
          headers: { "Content-Type": "application/x-www-form-urlencoded" },
          body: `id=${complaintId}&status=${encodeURIComponent(newStatus)}`
        })
        .then(response => response.text())
        .then(msg => {
          // Update badge instantly
          const badge = e.target.closest("tr").querySelector(".status-badge");
          badge.textContent = newStatus;
          badge.className = "status-badge status-" + newStatus.toLowerCase().replace(/\s/g, "");

          // Refresh analytics section
          fetch("analytics_partial.php")
            .then(response => response.text())
            .then(html => {
              document.getElementById("analyticsSection").innerHTML = html;
            });
        });
      }
    });

    // ✅ Auto-refresh complaints & analytics every 10 seconds
    function refreshAdminDashboard() {
     fetch("admin_dashboard.php")
    .then(response => response.text())
    .then(html => {
      const parser = new DOMParser();
      const doc = parser.parseFromString(html, "text/html");

      // Replace complaints table
      const newTable = doc.querySelector("#complaintsTable").innerHTML;
      document.getElementById("complaintsTable").innerHTML = newTable;

      // Apply fade-in effect
      const tableContainer = document.getElementById("complaintsTable");
      tableContainer.classList.remove("fade-in");
      void tableContainer.offsetWidth; // force reflow
      tableContainer.classList.add("fade-in");

      // Replace analytics section
      const newAnalytics = doc.querySelector("#analyticsSection").innerHTML;
      document.getElementById("analyticsSection").innerHTML = newAnalytics;

      // Update "Last synced" timestamp
      const now = new Date();
      const timeString = now.toLocaleTimeString('en-IN', { hour12: false });
      document.getElementById("lastSyncedAdmin").textContent = "Last update at " + timeString;
    });
  }
   // ✅ Auto-refresh every 10 seconds
    setInterval(refreshAdminDashboard, 10000);
  </script>
</body>
</html>