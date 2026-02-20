<?php
session_start();
include 'includes/db_connect.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

// Fetch complaints grouped by department
$departments = ['Hostel','IT Lab','Library','Examination','Other'];
$complaintsByDept = [];

foreach ($departments as $dept) {
    $stmt = $conn->prepare("SELECT c.id, s.name, s.email, c.title, c.description, c.status, c.created_at 
                            FROM complaints c 
                            JOIN students s ON c.student_id = s.id 
                            WHERE c.category = ? 
                            ORDER BY c.created_at DESC");
    $stmt->bind_param("s", $dept);
    $stmt->execute();
    $complaintsByDept[$dept] = $stmt->get_result();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Complaints by Department - Admin Panel</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="css/style.css" />
  <link rel="stylesheet" href="css/admin_dashboard.css" />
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
        <a href="admin_dashboard.php" class="nav-link"><i class="fa-solid fa-table"></i> Dashboard</a>
        <a href="admin_by_department.php" class="nav-link active"><i class="fa-solid fa-building"></i> By Department</a>
        <a href="admin_by_status.php" class="nav-link"><i class="fa-solid fa-filter"></i> By Status</a>
        <a href="admin_analytics.php" class="nav-link"><i class="fa-solid fa-chart-line"></i> Analytics</a>
        <a href="logout.php" class="nav-link"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
      </nav>

      <!-- Main Content -->
      <main class="col-md-9 col-lg-10 content">
        <h2 class="mb-4">Complaints by Department</h2>
        <?php foreach ($departments as $dept): ?>
          <div class="card mb-4">
            <div class="card-header bg-dark text-white"><?php echo $dept; ?> Complaints</div>
            <div class="card-body">
              <table class="table table-bordered">
                <thead>
                  <tr>
                    <th>ID</th>
                    <th>Student</th>
                    <th>Title</th>
                    <th>Description</th>
                    <th>Status</th>
                    <th>Submitted On</th>
                  </tr>
                </thead>
                <tbody>
                  <?php while ($row = $complaintsByDept[$dept]->fetch_assoc()): ?>
                    <tr>
                      <td><?php echo $row['id']; ?></td>
                      <td><?php echo $row['name']; ?> (<?php echo $row['email']; ?>)</td>
                      <td><?php echo $row['title']; ?></td>
                      <td><?php echo $row['description']; ?></td>
                      <td>
                        <span class="status-badge status-<?php echo strtolower(str_replace(' ', '', $row['status'])); ?>">
                          <?php echo $row['status']; ?>
                        </span>
                      </td>
                      <td><?php echo $row['created_at']; ?></td>
                    </tr>
                  <?php endwhile; ?>
                </tbody>
              </table>
            </div>
          </div>
        <?php endforeach; ?>
      </main>
    </div>
  </div>

  <!-- Sidebar Toggle Script -->
  <script>
    const toggleSidebar = document.getElementById("toggleSidebar");
    toggleSidebar.addEventListener("click", () => {
      document.body.classList.toggle("sidebar-collapsed");
    });
  </script>
</body>
</html>