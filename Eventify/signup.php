<?php
include 'connect.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $name = $conn->real_escape_string($_POST['name']);
  $mobile = $conn->real_escape_string($_POST['mobile']);
  $email = $conn->real_escape_string($_POST['email']);
  $password = $_POST['password'];
  $confirm_password = $_POST['confirm_password'];

  // Check password match
  if ($password !== $confirm_password) {
    echo "<script>alert('Passwords do not match. Please try again.');window.history.back();</script>";
    exit();
  }

  // Hash password for security
  $hashed_password = password_hash($password, PASSWORD_BCRYPT);

  // Check if email already exists
  $check = $conn->query("SELECT * FROM users WHERE email='$email'");
  if ($check->num_rows > 0) {
    echo "<script>alert('Email already registered.');window.history.back();</script>";
    exit();
  }

  // Insert new user
  $sql = "INSERT INTO users (name, mobile, email, password) VALUES ('$name','$mobile','$email','$hashed_password')";
  if ($conn->query($sql)) {
    echo "<script>alert('Registration successful! Redirecting to homepage...');window.location='index.php';</script>";
  } else {
    echo "<script>alert('Error during signup. Please try again.');window.history.back();</script>";
  }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Sign Up | Eventify</title>
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">

  <style>
    body {
      background-color: #f9f9f9;
      font-family: 'Poppins', sans-serif;
    }

    .signup-container {
      min-height: 90vh;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 40px 20px;
    }

    .signup-box {
      background: #fff;
      padding: 40px 30px;
      border-radius: 15px;
      box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
      width: 100%;
      max-width: 500px;
    }

    .signup-box h2 {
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

    .text-center a {
      color: #007bff;
      text-decoration: none;
    }

    .text-center a:hover {
      text-decoration: underline;
    }
  </style>
</head>

<body>

<?php include 'includes/header.php'; ?>

<section class="signup-container">
  <div class="signup-box">
    <h2>Create Your Account</h2>
    <form method="POST" onsubmit="return validatePassword()">
      <div class="form-group">
        <label>Full Name</label>
        <input type="text" name="name" class="form-control" placeholder="Enter your full name" required>
      </div>

      <div class="form-group">
        <label>Mobile Number</label>
        <input type="text" name="mobile" class="form-control" placeholder="Enter your mobile number" pattern="[0-9]{10}" required>
      </div>

      <div class="form-group">
        <label>Email Address</label>
        <input type="email" name="email" class="form-control" placeholder="Enter your email" required>
      </div>

      <div class="form-group">
        <label>Password</label>
        <input type="password" name="password" id="password" class="form-control" placeholder="Enter password" minlength="6" required>
      </div>

      <div class="form-group">
        <label>Confirm Password</label>
        <input type="password" name="confirm_password" id="confirm_password" class="form-control" placeholder="Re-enter password" minlength="6" required>
      </div>

      <button type="submit" class="btn btn-warning">Sign Up</button>
      <p class="text-center mt-3">Already have an account? <a href="login.php">Login here</a></p>
    </form>
  </div>
</section>

<?php include 'includes/footer.php'; ?>

<script>
function validatePassword() {
  let pass = document.getElementById('password').value;
  let confirm = document.getElementById('confirm_password').value;

  if (pass !== confirm) {
    alert("Passwords do not match!");
    return false;
  }
  return true;
}
</script>

</body>
</html>
