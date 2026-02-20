<?php
session_start();
include 'includes/db_connect.php';

if (!isset($_SESSION['student_id'])) {
    header("Location: login.php");
    exit;
}

$student_id = $_SESSION['student_id'];
$result = $conn->query("SELECT name, rollno, email, phone, profile_image FROM students WHERE id = $student_id");
$student = $result->fetch_assoc();
?>


<!DOCTYPE html>
< lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Student Profile - College CMS</title>
    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"
      rel="stylesheet"
    />
    <link
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"
      rel="stylesheet"
    />
    <link rel="stylesheet" href="css/style.css" />
  </head>
  < class="bg-light profile-page">
    <div class="container py-5">
      <div class="row justify-content-center">
        <div class="col-lg-8">
          <!-- Profile Card -->
          <div class="card profile-card shadow-sm">
            <div
              class="card-header bg-primary text-white d-flex align-items-center justify-content-between"
            >
              <h5 class="mb-0">
                <i class="fa-solid fa-user-circle me-2"></i>Student Profile
              </h5>
              <a href="student_dashboard.html" class="btn btn-sm btn-light"
                >← Back to Dashboard</a
              >
            </div>
            <div class="card-body">
              <!-- Profile Image Upload and Info -->
              <div class="profile-header mb-4 text-center">
                <img
                  id="profilePreview"
                  src="assets/profile.jpg"
                  alt="Profile"
                  class="rounded-circle profile-image mb-3"
                  width="100"
                  height="100"
                />

                <div class="custom-file-upload mb-3">
                  <label
                    for="profileUpload"
                    class="btn btn-outline-primary btn-sm"
                  >
                    <i class="fa-solid fa-upload me-1"></i> Choose Profile Image
                  </label>
                  <input type="file" id="profileUpload" accept="image/*" />
                  <span
                    id="fileName"
                    class="file-name text-muted d-block mt-1"
                  ></span>
                </div>

                <!-- Name and Email -->
                <div class="profile-info text-center mt-3">
                  <h5 id="studentName" class="student-name">Sagar Kumar</h5>
                  <p id="studentEmail" class="student-email">
                    sagar@example.com
                  </p>
                </div>
              </div>

              <!-- Editable Info -->
              <form id="profileForm">
                <div class="row">
                  <div class="col-md-6 mb-3">
                    <label for="name" class="form-label">Full Name</label>
                    <input
                      type="text"
                      id="name"
                      class="form-control"
                      value="Sagar Kumar"
                      required
                    />
                  </div>
                  <div class="col-md-6 mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input
                      type="email"
                      id="email"
                      class="form-control"
                      value="sagar@example.com"
                      required
                    />
                  </div>
                  <div class="col-md-6 mb-3">
                    <label for="phone" class="form-label">Phone</label>
                    <input
                      type="text"
                      id="phone"
                      class="form-control"
                      value="+91 9876543210"
                    />
                  </div>
                  <div class="col-md-6 mb-3">
                    <label for="department" class="form-label"
                      >Department</label
                    >
                    <input
                      type="text"
                      id="department"
                      class="form-control"
                      value="MCA"
                      disabled
                    />
                  </div>
                </div>
                <button type="submit" class="btn btn-success">
                  Update Profile
                </button>
              </form>

              <hr class="my-4" />

              <!-- Password Change -->
              <h6 class="mb-3">Change Password</h6>
              <form id="passwordForm">
                <div class="row">
                  <div class="col-md-6 mb-3">
                    <input
                      type="password"
                      class="form-control"
                      placeholder="Current Password"
                      required
                    />
                  </div>
                  <div class="col-md-6 mb-3">
                    <input
                      type="password"
                      class="form-control"
                      placeholder="New Password"
                      required
                    />
                  </div>
                </div>
                <button type="submit" class="btn btn-warning">
                  Update Password
                </button>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
    <script>
      document.getElementById("passwordForm").addEventListener("submit", function (e) {
  e.preventDefault();

  const currentPassword = document.getElementById("currentPassword").value;
  const newPassword = document.getElementById("newPassword").value;

  fetch("update_password.php", {
    method: "POST",
    headers: {
      "Content-Type": "application/x-www-form-urlencoded",
    },
    body: `current=${encodeURIComponent(currentPassword)}&new=${encodeURIComponent(newPassword)}`
  })
  .then(response => response.text())
  .then(data => {
    alert(data); // Show success or error message from PHP
  })
  .catch(error => {
    console.error("Error:", error);
    alert("Something went wrong.");
  });
});
    </script>
  </body>
</html>
