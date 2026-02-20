<?php
include 'includes/db_connect.php';
$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['fullname']);
    $rollno = trim($_POST['rollno']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $cpassword = $_POST['cpassword'];

    if (empty($name) || empty($rollno) || empty($email) || empty($password) || empty($cpassword)) {
        $msg = "⚠️ All fields are required.";
    } elseif ($password !== $cpassword) {
        $msg = "⚠️ Passwords do not match.";
    } else {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("INSERT INTO students (name, rollno, email, password) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $name, $rollno, $email, $hashedPassword);

        if ($stmt->execute()) {
            $msg = "✅ Registration successful!";
        } else {
            $msg = "❌ Error: " . $stmt->error;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>College Complaint Management System - Signup</title>
    <!-- Bootstrap CSS -->
    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"
      rel="stylesheet"
    />
    <!-- FontAwesome for icons -->
    <link
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"
      rel="stylesheet"
    />
    <!-- <link rel="stylesheet" href="css/signup.css"> -->
    <link rel="stylesheet" href="css/style.css" />
  </head>
  <body class="auth-page">
    <div class="signup-card">
      <div class="text-center mb-4">
        <i class="fa-solid fa-user-plus fa-3x text-success"></i>
        <h3>College Complaint Portal</h3>
      </div>

      <?php if (isset($msg) && $msg): ?>
      <div class="alert alert-info mt-3 text-center"><?php echo $msg; ?></div>
      <?php endif; ?>

      <form action="signup.php" method="POST">
        <!-- Full Name -->
        <div class="mb-3">
          <label for="fullname" class="form-label">Full Name</label>
          <input
            type="text"
            class="form-control"
            id="fullname"
            name="fullname"
            placeholder="Enter your full name"
            required
          />
        </div>
        <!-- Roll Number -->
        <div class="mb-3">
          <label for="rollno" class="form-label">Roll Number</label>
          <input
            type="text"
            class="form-control"
            id="rollno"
            name="rollno"
            placeholder="Enter your roll number"
            required
          />
        </div>
        <!-- Email -->
        <div class="mb-3">
          <label for="email" class="form-label">Email Address</label>
          <input
            type="email"
            class="form-control"
            id="email"
            name="email"
            placeholder="Enter your email"
            required
          />
        </div>
        <!-- Password -->
        <div class="mb-3">
          <label for="password" class="form-label">Password</label>
          <input
            type="password"
            class="form-control"
            id="password"
            name="password"
            placeholder="Enter password"
            required
          />
        </div>
        <!-- Confirm Password -->
        <div class="mb-3">
          <label for="cpassword" class="form-label">Confirm Password</label>
          <input
            type="password"
            class="form-control"
            id="cpassword"
            name="cpassword"
            placeholder="Confirm password"
            required
          />
        </div>
        <!-- Signup Button -->
        <div class="d-grid">
          <button type="submit" class="btn btn-success">Sign Up</button>
        </div>
        <!-- Links -->
        <div class="text-center mt-3">
          <span>Already have an account? <a href="login.php">Login</a></span>
        </div>
      </form>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  </body>
</html>