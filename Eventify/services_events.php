<?php include 'connect.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Services & Events | Eventify</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <!-- Bootstrap CSS -->
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
  
  <!-- Font Awesome for Icons -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  
  <!-- Custom CSS -->
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

  <!-- Header -->
  <?php include 'includes/header.php'; ?>

  <!-- SERVICES SECTION -->
  <section id="services" class="services-section py-5 bg-light">
    <div class="container" style="
    padding: 46px;
">
      <h2 class="text-center mb-5 section-title">Our <span class="text-primary">Services</span></h2>
      <div class="row text-center">

        <div class="col-md-4 mb-4">
          <div class="service-card p-4 shadow-sm bg-white rounded">
            <i class="fas fa-ring fa-3x text-primary mb-3"></i>
            <h4 class="mb-2">Weddings</h4>
            <p class="text-muted">Beautifully crafted wedding experiences with attention to every detail.</p>
          </div>
        </div>

        <div class="col-md-4 mb-4">
          <div class="service-card p-4 shadow-sm bg-white rounded">
            <i class="fas fa-briefcase fa-3x text-primary mb-3"></i>
            <h4 class="mb-2">Corporate Events</h4>
            <p class="text-muted">Professional corporate events that impress clients and engage employees.</p>
          </div>
        </div>

        <div class="col-md-4 mb-4">
          <div class="service-card p-4 shadow-sm bg-white rounded">
            <i class="fas fa-music fa-3x text-primary mb-3"></i>
            <h4 class="mb-2">Concerts & Parties</h4>
            <p class="text-muted">High-energy events that bring people together for unforgettable experiences.</p>
          </div>
        </div>

      </div>
    </div>
  </section>
<!-- EVENTS SECTION -->
<section id="events" class="events-section py-5">
  <div class="container">
    <h2 class="text-center mb-5 section-title">Upcoming <span class="text-primary">Events</span></h2>
    <div class="row">

      <div class="col-md-4 mb-4">
        <div class="card event-card shadow-lg border-0">
          <img src="https://images.unsplash.com/photo-1508873699372-7aeab60b44a4" class="card-img-top" alt="Music Concert">
          <div class="card-body text-center">
            <h5 class="card-title">Summer Music Concert</h5>
            <p class="text-muted">Live performances from top artists and an electric atmosphere.</p>
            <a href="booking.php" class="btn btn-warning">Register</a>
          </div>
        </div>
      </div>

      <div class="col-md-4 mb-4">
        <div class="card event-card shadow-lg border-0">
          <img src="https://images.unsplash.com/photo-1529333166437-7750a6dd5a70" class="card-img-top" alt="Birthday Bash">
          <div class="card-body text-center">
            <h5 class="card-title">Grand Birthday Bash</h5>
            <p class="text-muted">Celebrate your special day with our signature themes and decor.</p>
            <a href="booking.php" class="btn btn-warning">Register</a>
          </div>
        </div>
      </div>

      <div class="col-md-4 mb-4">
        <div class="card event-card shadow-lg border-0">
          <img src="https://images.unsplash.com/photo-1522202176988-66273c2fd55f" class="card-img-top" alt="Corporate Meetup">
          <div class="card-body text-center">
            <h5 class="card-title">Corporate Meetup 2025</h5>
            <p class="text-muted">Bringing together top professionals for networking and growth.</p>
            <a href="booking.php" class="btn btn-warning">Register</a>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>


  <!-- Footer -->
  <?php include 'includes/footer.php'; ?>
  <?php include 'includes/modals.php'; ?>

  <!-- Optional Modal -->
  <?php if (file_exists('modals.php')) include 'modals.php'; ?>

  <!-- Scripts -->
  <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
  <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
  <script src="assets/js/script.js"></script>

</body>
</html>
