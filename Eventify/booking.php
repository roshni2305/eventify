<?php
include 'connect.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $name = $conn->real_escape_string($_POST['fullName']);
  $email = $conn->real_escape_string($_POST['email']);
  $eventName = $conn->real_escape_string($_POST['eventName']);
  $eventType = $conn->real_escape_string($_POST['eventType']);
  $eventDate = $conn->real_escape_string($_POST['eventDate']);
  $guests = $conn->real_escape_string($_POST['guests']);
  $payment = $conn->real_escape_string($_POST['paymentMode']);

  $sql = "INSERT INTO bookings (name, email, event_name, event_type, event_date, guests, payment_mode)
          VALUES ('$name','$email','$eventName','$eventType','$eventDate','$guests','$payment')";
  
  if ($conn->query($sql)) {
    echo "<script>alert('Booking submitted successfully!');window.location='index.php';</script>";
  } else {
    echo "<script>alert('Error in booking. Please try again.');window.history.back();</script>";
  }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Book Event | Eventify</title>
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
  <style>
    body {
      background-color: #f7f7f7;
      font-family: 'Poppins', sans-serif;
    }

    .booking-container {
      display: flex;
      justify-content: center;
      align-items: center;
      min-height: 90vh;
      padding: 40px 20px;
    }

    .booking-box {
      background-color: #fff;
      border-radius: 15px;
      padding: 60px;
      box-shadow: 0 8px 25px rgba(0,0,0,0.1);
      width: 100%;
      max-width: 600px;
    }

    .booking-box h2 {
      text-align: center;
      margin-bottom: 25px;
      font-weight: 700;
      color: #333;
    }

    .form-group label {
      font-weight: 600;
      color: #555;
    }

    .form-control {
      border-radius: 10px;
      padding: 12px;
      border: 1px solid #ccc;
      transition: 0.3s;
    }

    .form-control:focus {
      border-color: #007bff;
      box-shadow: 0 0 6px rgba(0,123,255,0.3);
    }

    .btn-warning {
      width: 100%;
      padding: 12px;
      border-radius: 10px;
      font-weight: 600;
      transition: 0.3s;
    }

    .btn-warning:hover {
      background-color: #e0a800;
    }
  </style>
</head>

<body>

<?php include 'includes/header.php'; ?>

<section class="booking-container">
  <div class="booking-box">
    <h2>Book Your Event</h2>
    <form method="POST" action="">

      <div class="form-group">
        <label>Full Name</label>
        <input type="text" name="fullName" class="form-control" placeholder="Enter your full name" required>
      </div>

      <div class="form-group">
        <label>Email Address</label>
        <input type="email" name="email" class="form-control" placeholder="Enter your email" required>
      </div>

      <div class="form-group">
        <label>Event Name</label>
        <input type="text" name="eventName" class="form-control" placeholder="Enter event name" required>
      </div>

      <div class="form-group">
        <label>Event Type</label>
        <select name="eventType" class="form-control" required>
          <option value="">Select Event Type</option>
          <option>Wedding</option>
          <option>Birthday Party</option>
          <option>Corporate Event</option>
          <option>Concert</option>
          <option>Private Party</option>
        </select>
      </div>

      <div class="form-group">
        <label>Event Date</label>
        <input type="date" name="eventDate" class="form-control" required>
      </div>

      <div class="form-group">
        <label>Number of Guests</label>
        <input type="number" name="guests" class="form-control" placeholder="Enter number of guests" min="1" required>
      </div>

      <div class="form-group">
        <label>Payment Mode</label>
        <select name="paymentMode" class="form-control" required>
          <option value="">Select Payment Mode</option>
          <option>Credit Card</option>
          <option>Debit Card</option>
          <option>UPI</option>
          <option>Net Banking</option>
          <option>Cash on Event</option>
        </select>
      </div>

      <button type="submit" class="btn btn-warning mt-3">Submit Booking</button>
    </form>
  </div>
</section>

<?php include 'includes/footer.php'; ?>

</body>
</html>
