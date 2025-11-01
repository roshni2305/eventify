<?php
include 'connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name = $conn->real_escape_string($_POST['name']);
  $email = $conn->real_escape_string($_POST['email']);
  $phone = $conn->real_escape_string($_POST['phone']);
  $message = $conn->real_escape_string($_POST['message']);

  $sql = "INSERT INTO contacts (name, email, phone, message) VALUES ('$name', '$email', '$phone', '$message')";
  if ($conn->query($sql)) {
    echo "<script>alert('Message sent successfully!'); window.location='contact.php';</script>";
  } else {
    echo "<script>alert('Error sending message. Please try again.'); window.history.back();</script>";
  }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Contact | Eventify</title>
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
  <style>
    /* Contact Section */
    .contact-section {
      min-height: 90vh;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      background-color: #f9f9f9;
      padding: 60px 20px;
    }

    .contact-intro {
      text-align: center;
      margin-bottom: 40px;
    }

    .contact-title {
      font-size: 2.5rem;
      font-weight: 700;
      color: #333;
      margin-bottom: 10px;
    }

    .contact-description {
      font-size: 1.1rem;
      color: #555;
    }

    .contact-form {
      background: #fff;
      padding: 40px 30px;
      border-radius: 15px;
      box-shadow: 0 10px 25px rgba(0,0,0,0.1);
      width: 100%;
      max-width: 600px;
    }

    .form-group-container {
      display: flex;
      flex-direction: column;
      gap: 20px;
    }

    .form-label {
      font-weight: 600;
      color: #555;
      margin-bottom: 5px;
    }

    .form-input,
    .form-textarea {
      width: 100%;
      padding: 12px 15px;
      border-radius: 10px;
      border: 1px solid #ddd;
      font-size: 1rem;
      transition: all 0.3s ease;
    }

    .form-input:focus,
    .form-textarea:focus {
      outline: none;
      border-color: #007bff;
      box-shadow: 0 0 5px rgba(0,123,255,0.3);
    }

    .form-textarea {
      min-height: 120px;
      resize: vertical;
    }

    .form-submit {
      width: 100%;
      padding: 12px;
      border-radius: 10px;
      font-size: 1.1rem;
      font-weight: 600;
      color: #fff;
      background-color: #ffc107;
      border: none;
      cursor: pointer;
      transition: all 0.3s ease;
      margin-top: 10px;
    }

    .form-submit:hover {
      background-color: #e0a800;
    }

    @media (max-width: 576px) {
      .contact-form {
        padding: 30px 20px;
      }
    }
  </style>
</head>
<body>

<?php include 'includes/header.php'; ?>

<section class="contact-section">
  <div class="contact-intro">
    <h2 class="contact-title">Get in Touch</h2>
    <p class="contact-description">
      Fill out the form below and we'll get back to you as soon as possible.
    </p>
  </div>

  <form class="contact-form" method="POST" action="contact.php">
    <div class="form-group-container">
      <div class="form-group">
        <label for="name" class="form-label">Name</label>
        <input id="name" name="name" class="form-input" placeholder="Your name" type="text" required />
      </div>
      <div class="form-group">
        <label for="email" class="form-label">Email</label>
        <input id="email" name="email" class="form-input" placeholder="Your email" type="email" required />
      </div>
      <div class="form-group">
        <label for="phone" class="form-label">Phone</label>
        <input id="phone" name="phone" class="form-input" placeholder="+91 4234 5689" type="text" required />
      </div>
      <div class="form-group">
        <label for="message" class="form-label">Message</label>
        <textarea class="form-textarea" id="message" name="message" placeholder="Your message" required></textarea>
      </div>
    </div>

    <button class="form-submit" type="submit">Send Message</button>
  </form>
</section>

<?php include 'includes/footer.php'; ?>
</body>
</html>
