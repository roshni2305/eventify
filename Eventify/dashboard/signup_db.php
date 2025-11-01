<?php
include '../connect.php'; // connect to DB

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $name = $conn->real_escape_string($_POST['name']);
  $email = $conn->real_escape_string($_POST['email']);
  $password = password_hash($_POST['password'], PASSWORD_BCRYPT);

  // Check if email already exists
  $checkEmail = $conn->query("SELECT * FROM admins WHERE email='$email'");
  if ($checkEmail->num_rows > 0) {
    echo "<script>alert('Email already registered! Please log in.'); window.location='login_db.php';</script>";
  } else {
    $sql = "INSERT INTO admins (name, email, password) VALUES ('$name', '$email', '$password')";
    if ($conn->query($sql) === TRUE) {
      echo "<script>alert('Signup successful! Redirecting to login...'); window.location='login_db.php';</script>";
    } else {
      echo "<script>alert('Error: " . $conn->error . "');</script>";
    }
  }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Admin Signup | Eventify</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

  <style>
    * {
      margin: 0; padding: 0;
      box-sizing: border-box;
      font-family: 'Inter', sans-serif;
    }

    body {
      background: #f0f3fa;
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

    .back-btn {
      position: absolute;
      left: 15px;
      top: 15px;
      font-size: 1.2rem;
      color: #444;
      cursor: pointer;
      transition: 0.3s;
    }

    .back-btn:hover {
      color: #000;
      transform: translateX(-4px);
    }
  </style>
</head>

<body>
  <div class="modal-content">
    <span class="back-btn" title="Back to Dashboard">
      <a href="admin.php" style="text-decoration:none; color:inherit;">
        <i class="fas fa-arrow-left"></i>
      </a>
    </span>

    <h2>Create Admin Account</h2>
    <form method="POST" action="">
      <input type="text" name="name" placeholder="Full Name" required>
      <input type="email" name="email" placeholder="Email" required>
      <input type="password" name="password" placeholder="Password" required>
      <button type="submit">Sign Up</button>
    </form>
    <p>Already have an account? <a href="login_db.php">Log in here</a></p>
  </div>
</body>
</html>
