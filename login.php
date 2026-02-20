<?php
session_start();
include 'includes/db_connect.php';

$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $role = $_POST['role']; // capture role from dropdown

    if ($role === 'student') {
        // Student login
        $stmt = $conn->prepare("SELECT id, name, email, password FROM students WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows === 1) {
            $stmt->bind_result($student_id, $student_name, $student_email, $hashedPassword);
            $stmt->fetch();

            if (password_verify($password, $hashedPassword)) {
                // ✅ Store student info in session
                session_regenerate_id(true); // security best practice
                $_SESSION['student_id'] = $student_id;
                $_SESSION['student_name'] = $student_name;
                $_SESSION['student_email'] = $student_email;

                header("Location: student_dashboard.php");
                exit;
            } else {
                $msg = "❌ Incorrect student password.";
            }
        } else {
            $msg = "❌ Student email not found.";
        }
    } elseif ($role === 'admin') {
        // Admin login
        $stmt = $conn->prepare("SELECT id, name, email, password FROM admins WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows === 1) {
            $stmt->bind_result($admin_id, $admin_name, $admin_email, $adminPassword);
            $stmt->fetch();

            // ⚠️ If your admin table stores plain text passwords, use direct comparison
            // Otherwise, use password_verify for hashed passwords
            if (password_verify($password, $adminPassword)) {
                // ✅ Store admin info in session
                session_regenerate_id(true);
                $_SESSION['admin_id'] = $admin_id;
                $_SESSION['admin_name'] = $admin_name;
                $_SESSION['admin_email'] = $admin_email;

                header("Location: admin_dashboard.php");
                exit;
            } else {
                $msg = "❌ Incorrect admin password.";
            }
        } else {
            $msg = "❌ Admin email not found.";
        }
    } else {
        $msg = "❌ Invalid role selected.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>College Complaint Management System - Login</title>
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- FontAwesome for icons -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
  <link rel="stylesheet" href="css/style.css">
</head>
<body class="auth-page">

  <div class="login-card">
    <div class="text-center mb-4">
      <i class="fa-solid fa-building-columns fa-3x text-primary"></i>
      <h3>College CMS Login</h3>
    </div>

    <?php if (!empty($msg)): ?>
      <div class="alert alert-info mt-3 text-center"><?php echo $msg; ?></div>
    <?php endif; ?>

    <form action="login.php" method="POST">
      <!-- Email/Username -->
      <div class="mb-3">
        <label for="email" class="form-label">Email / Username</label>
        <input type="text" class="form-control" id="email" name="email" placeholder="Enter your email or username" required>
      </div>
      <!-- Password -->
      <div class="mb-3">
        <label for="password" class="form-label">Password</label>
        <input type="password" class="form-control" id="password" name="password" placeholder="Enter password" required>
      </div>
      <!-- Role Selection -->
      <div class="mb-3">
        <label for="role" class="form-label">Login As</label>
        <select class="form-select" id="role" name="role" required>
          <option value="student">Student</option>
          <option value="admin">Admin</option>
        </select>
      </div>
      <!-- Login Button -->
      <div class="d-grid">
        <button type="submit" class="btn btn-primary">Login</button>
      </div>
      <!-- Links -->
      <div class="text-center mt-3">
        <a href="#">Forgot Password?</a><br>
        <span>Don’t have an account? <a href="signup.php">Sign Up</a></span>
      </div>
    </form>
  </div>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>