<?php include 'connect.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Eventify | Event Management</title>
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<?php include 'includes/header.php'; ?>
<<section class="hero d-flex flex-column justify-content-center align-items-center text-center text-white" 
         style="height:90vh; 
                background-image: url('assets/images/bg.jpg'); 
                background-position: center; 
                background-size: cover; 
                background-repeat: no-repeat;">
  <h1>We Make Your Events Memorable</h1>
  <p class="lead">Weddings | Corporate | Concerts | Parties</p>
  <a href="booking.php" class="btn btn-warning mt-5" id="bookNowBtn">Book Now</a>
</section>


<?php include 'includes/footer.php'; ?>
<?php include 'includes/modals.php'; ?>


<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
<script src="assets/js/script.js"></script>
</body>
</html>
