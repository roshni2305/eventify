<?php
session_start();
include '../connect.php'; // ✅ connect to DB

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $email = $conn->real_escape_string($_POST['email']);
  $password = $_POST['password'];

  $result = $conn->query("SELECT * FROM admins WHERE email='$email'");
  if ($result->num_rows > 0) {
    $user = $result->fetch_assoc();

    if (password_verify($password, $user['password'])) {
      $_SESSION['admin_id'] = $user['id'];
      $_SESSION['admin_name'] = $user['name'];
      echo "<script>alert('Login successful!'); window.location='admin.php';</script>";
    } else {
      echo "<script>alert('Incorrect password!');</script>";
    }
  } else {
    echo "<script>alert('No account found with that email.');</script>";
  }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Login | Eventify</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

  <style>
    * {
      margin: 0; padding: 0;
      box-sizing: border-box;
      font-family: 'Inter', sans-serif;
    }

    body {
      background: #eef2f9;
      height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
    }

    .modal-content {
      background: #fff;
      padding: 35px 25px;
      border-radius: 16px;
      width: 90%;
      max-width: 420px;
      box-shadow: 0 10px 25px rgba(0,0,0,0.25);
      text-align: center;
      position: relative;
    }

    .modal-content h2 {
      margin-bottom: 20px;
      color: #333;
      font-weight: 600;
    }

    .modal-content input {
      width: 100%;
      padding: 12px;
      margin: 10px 0;
      border: 1px solid #ccc;
      border-radius: 6px;
      font-size: 0.95rem;
      outline: none;
      transition: 0.3s;
    }

    .modal-content input:focus {
      border-color: #2575fc;
      box-shadow: 0 0 4px rgba(37,117,252,0.4);
    }

    .modal-content button {
      width: 100%;
      padding: 12px;
      background: linear-gradient(135deg, #6a11cb, #2575fc);
      color: #fff;
      border: none;
      border-radius: 6px;
      font-weight: 500;
      cursor: pointer;
      transition: 0.3s;
    }

    .modal-content button:hover {
      background: linear-gradient(135deg, #5a0fb3, #1f5de2);
    }

    .signup-link {
      margin-top: 10px;
      font-size: 0.9rem;
    }

    .signup-link a {
      color: #2575fc;
      text-decoration: none;
    }

    .signup-link a:hover {
      text-decoration: underline;
    }
  </style>
</head>

<body>
  <div class="modal-content">
    <h2>Admin Login</h2>
    <form method="POST" action="">
      <input type="email" name="email" placeholder="Email" required>
      <input type="password" name="password" placeholder="Password" required>
      <button type="submit">Log In</button>
    </form>
    <p class="signup-link">Don’t have an account? <a href="signup.php">Sign up</a></p>
  </div>
</body>
</html>
