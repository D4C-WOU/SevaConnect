<?php
session_start();
require_once './connection.php';
$error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $email = $_POST['email'];
  $password = $_POST['password'];

  // Always check in the users table
  $sql = "SELECT * FROM users WHERE email='$email'";
  $result = $conn->query($sql);

  if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();

    // ✅ Verify password (supports both hashed and plain text)
    if (password_verify($password, $row['password']) || $password === $row['password']) {
      $_SESSION['email'] = $email;
      $_SESSION['role'] = $row['role'];
      $_SESSION['name'] = $row['name'];

      // Redirect based on role
      if ($row['role'] === 'admin') {
        header("Location: admin/index.php");
      } else {
        header("Location: index.php");
      }
      exit();
    } else {
      $error = "Invalid password.";
    }
  } else {
    $error = "No user found with this email.";
  }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Login - SevaConnect</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
</head>

<body class="auth-page">
  <div class="auth-container">
    <div class="auth-box">
      <h2 class="text-center mb-3">Login</h2>
      <?php if ($error): ?>
        <div class="alert alert-danger"><?= $error ?></div>
      <?php endif; ?>

      <form method="POST">
        <div class="form-group mb-3">
          <label>Email</label>
          <input type="email" name="email" class="form-control" required>
        </div>

        <div class="form-group mb-3">
          <label>Password</label>
          <input type="password" name="password" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-primary w-100">Login</button>

        <p class="text-center mt-3 mb-0">
          Don’t have an account? <a href="signup.php">Sign up</a>
        </p>
      </form>
    </div>
  </div>
</body>
</html>
