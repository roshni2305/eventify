<?php
include 'connect.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $email = $conn->real_escape_string($_POST['email']);
  $password = $_POST['password'];

  $sql = "SELECT * FROM users WHERE email = '$email' LIMIT 1";
  $result = $conn->query($sql);

  if (!$result) {
    die("Database error: " . $conn->error);
  }

  if ($result->num_rows === 1) {
    $user = $result->fetch_assoc();

    // Check if password is hashed or plain
    if (password_verify($password, $user['password'])) {
      // ✅ Login success
      $_SESSION['user_id'] = $user['id'];
      $_SESSION['user_name'] = $user['name'];
      header("Location: index.php");
      exit();
    } elseif ($password === $user['password']) {
      // 👇 fallback if password is plain text (for testing)
      $_SESSION['user_id'] = $user['id'];
      $_SESSION['user_name'] = $user['name'];
      header("Location: index.php");
      exit();
    } else {
      echo "<script>alert('Incorrect password.');</script>";
    }
  } else {
    echo "<script>alert('No user found with this email.');</script>";
  }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Login | Eventify</title>
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
  <style>
    body {
      background-color: #f9f9f9;
      font-family: 'Poppins', sans-serif;
    }
    .login-container {
      min-height: 90vh;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 40px 20px;
    }
    .login-box {
      background: #fff;
      padding: 40px 30px;
      border-radius: 15px;
      box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
      width: 100%;
      max-width: 450px;
    }
    .login-box h2 {
      text-align: center;
      margin-bottom: 25px;
      color: #333;
      font-weight: 700;
    }
    .form-group label {
      font-weight: 600;
      color: #555;
    }
    .form-control {
      border-radius: 10px;
      padding: 12px;
      border: 1px solid #ccc;
      transition: all 0.3s ease;
    }
    .form-control:focus {
      border-color: #007bff;
      box-shadow: 0 0 5px rgba(0,123,255,0.3);
    }
    .btn-warning {
      width: 100%;
      padding: 12px;
      border-radius: 10px;
      font-weight: 600;
      transition: all 0.3s ease;
    }
    .btn-warning:hover {
      background-color: #e0a800;
    }
  </style>
</head>
<body>
<?php include 'includes/header.php'; ?>
<div class="container" style="margin-top:100px; max-width:500px;">
  <div class="card shadow p-4">
    <h3 class="text-center mb-4">Login to Eventify</h3>
    <form method="POST" action="">
      <div class="form-group">
        <label>Email</label>
        <input type="email" name="email" class="form-control" required>
      </div>
      <div class="form-group">
        <label>Password</label>
        <input type="password" name="password" class="form-control" required>
      </div>
      <button type="submit" class="btn btn-warning btn-block">Login</button>
      <p class="text-center mt-3">Don't have an account? <a href="signup.php">Sign up</a></p>
    </form>
  </div>
</div>
<?php include 'includes/footer.php'; ?>
</body>
</html>