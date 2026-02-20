<?php
session_start();
include 'includes/db_connect.php';

if (!isset($_SESSION['student_id'])) {
    header("Location: login.php");
    exit;
}

$student_id = $_SESSION['student_id'];
// ✅ Fetch complaints for this student
$result = $conn->query("SELECT id, category, title, status, created_at 
                        FROM complaints 
                        WHERE student_id = $student_id 
                        ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Student Dashboard - College CMS</title>
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"/>
  <!-- FontAwesome -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet"/>
  <!-- Custom CSS -->
  <link rel="stylesheet" href="css/style.css" />
  <link rel="stylesheet" href="css/student_dashboard.css">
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
      <div class="sidebar-header d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0 d-flex align-items-center gap-2">
          <i class="fa-solid fa-user-graduate"></i>
          <span class="link-text">Student Panel</span>
        </h4>
      </div>
      <a href="student_dashboard.php" class="nav-link active"><i class="fa-solid fa-table"></i> Dashboard</a>
      <a href="student_dashboard.php" class="nav-link"><i class="fa-solid fa-plus-circle"></i> Submit Complaint</a>
      <a href="#myComplaints" class="nav-link"><i class="fa-solid fa-list"></i> My Complaints</a>
      <a href="logout.php" class="nav-link"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
    </nav>

    <!-- Main Content -->
    <main class="content">
      <!-- ✅ Header with name + email -->
      <div class="dashboard-header d-flex justify-content-between align-items-center mb-3">
        <div>
          <h2 class="mb-0">Welcome, <?php echo $_SESSION['student_name']; ?> 👋</h2>
          <small class="text-muted"><?php echo $_SESSION['student_email']; ?></small>
        </div>
        <button id="toggleTheme" class="btn btn-outline-dark btn-sm">
          <i class="fa-solid fa-moon"></i> Dark Mode
        </button>
      </div>

      <!-- Success/Error Message -->
      <div id="formMessage"></div>

      <!-- Complaint Submission Form -->
      <div class="card shadow-sm mb-4">
        <div class="card-header bg-success text-white">
          <h5 class="mb-0">Submit a New Complaint</h5>
        </div>
        <div class="card-body">
          <!-- ✅ AJAX form -->
          <form id="complaintForm">
            <div class="mb-3">
              <label for="category" class="form-label">Category</label>
              <select id="category" name="category" class="form-select" required>
                <option value="">Select Category</option>
                <option value="Hostel">Hostel</option>
                <option value="IT Lab">IT Lab</option>
                <option value="Library">Library</option>
                <option value="Examination">Examination</option>
                <option value="Other">Other</option>
              </select>
            </div>
            <div class="mb-3">
              <label for="title" class="form-label">Title</label>
              <input type="text" id="title" name="title" class="form-control" placeholder="Complaint Title" required/>
            </div>
            <div class="mb-3">
              <label for="description" class="form-label">Description</label>
              <textarea id="description" name="description" class="form-control" rows="4" placeholder="Describe your issue..." required></textarea>
            </div>
            <button type="submit" class="btn btn-primary">Submit Complaint</button>
          </form>
        </div>
      </div>

      <!-- Complaint History Table -->
      <div class="card shadow-sm" id="myComplaints">
        <div class="card-header bg-primary text-white">
          <h5 class="mb-0">My Complaints</h5>
        </div>
        <div class="card-body">
          <!-- ✅ Wrap table in a container -->
          <div id="complaintTable">
            <table class="table table-hover">
              <thead>
                <tr>
                  <th>ID</th>
                  <th>Category</th>
                  <th>Title</th>
                  <th>Status</th>
                  <th>Submitted On</th>
                </tr>
              </thead>
              <tbody>
                <?php while($row = $result->fetch_assoc()): ?>
                  <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td><?php echo $row['category']; ?></td>
                    <td><?php echo $row['title']; ?></td>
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
          <!-- ✅ Last synced message -->
          <p id="lastSynced" class="text-muted small mt-2"></p>
        </div>
      </div>
    </main>
  </div>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

  <!-- Theme, Sidebar & AJAX Script -->
  <script>
    // Dark Mode Toggle
    const toggleTheme = document.getElementById("toggleTheme");
    toggleTheme.addEventListener("click", () => {
      document.body.classList.toggle("dark-mode");
      const isDark = document.body.classList.contains("dark-mode");
      toggleTheme.innerHTML = isDark
        ? '<i class="fa-solid fa-sun"></i> Light Mode'
        : '<i class="fa-solid fa-moon"></i> Dark Mode';
    });

    // Sidebar Toggle
    const toggleSidebar = document.getElementById("toggleSidebar");
    toggleSidebar.addEventListener("click", () => {
      document.body.classList.toggle("sidebar-collapsed");
    });

    // ✅ AJAX complaint submission
    document.getElementById("complaintForm").addEventListener("submit", function(e) {
      e.preventDefault();
      const formData = new FormData(this);

      fetch("submit_complaint.php", {
        method: "POST",
        body: formData
      })
      .then(response => response.text())
      .then(msg => {
        document.getElementById("formMessage").innerHTML = msg;
        // Instantly refresh table
        refreshComplaints();
        this.reset();
      });
    });

    // ✅ Auto-refresh complaints every 10 seconds
    function refreshComplaints() {
      fetch("fetch_complaints.php")
      .then(response => response.text())
      .then(data => {
        const tableContainer = document.getElementById("complaintTable");
        tableContainer.innerHTML = data;

        // ✅ Apply fade-in effect
        tableContainer.classList.remove("fade-in"); 
        void tableContainer.offsetWidth; 
        tableContainer.classList.add("fade-in");

        // Update "Last synced" timestamp
        /*
        const now = new Date();
        const timeString = now.toLocaleTimeString('en-IN', { hour12: false });
        document.getElementById("lastSynced").textContent = "Last synced at " + timeString;*/
      });
    }

    setInterval(refreshComplaints, 10000); // refresh every 10 seconds
  </script>
</body>
</html>