<?php include 'connect.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>About | Eventify</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  
  <!-- Bootstrap CSS -->
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
  
  <!-- Font Awesome for icons -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  
  <!-- Custom CSS -->
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

  <!-- Header -->
  <?php include 'includes/header.php'; ?>

  <!-- About Section -->
  <section id="about" class="about-section py-5">
    <div class="container">
      <div class="row align-items-center" style="
    padding: 46px;
">
        <!-- Left: Image -->
        <div class="col-md-6 mb-4 mb-md-0">
          <img src="assets/images/about.avif" alt="About Eventify" class="img-fluid rounded shadow-lg">
        </div>
        
        <!-- Right: Text -->
        <div class="col-md-6 text-left">
          <h2 class="section-title mb-3">About <span class="text-primary">Eventify</span></h2>
          <p class="text-muted">
  Eventify is a newly organized event management company focused on creating smooth and memorable events. 
  We specialize in managing weddings, corporate functions, parties, and concerts with creativity and care. 
  Our goal is to make event planning simple and stress-free while delivering professional and well-organized experiences for every occasion. 
  Our team of passionate professionals ensures that every event is executed flawlessly, from planning to performance.
</p>

          
          <a href="services_events.php" class="btn btn-primary mt-3">Explore Our Services</a>
        </div>
      </div>
    </div>
  </section>

  <!-- Mission & Vision Section -->
  <section id="mission" class="py-5 bg-light text-center">
    <div class="container">
      <h3 class="mb-4">Our Mission & Vision</h3>
      <div class="row">
        <div class="col-md-6">
          <div class="card shadow-sm border-0 p-4 mb-4">
            <i class="fas fa-bullseye fa-3x text-primary mb-3"></i>
            <h5>Our Mission</h5>
            <p class="text-muted">To deliver seamless and memorable events that exceed client expectations through creativity, innovation, and attention to detail.</p>
          </div>
        </div>
        <div class="col-md-6">
          <div class="card shadow-sm border-0 p-4 mb-4">
            <i class="fas fa-eye fa-3x text-primary mb-3"></i>
            <h5>Our Vision</h5>
            <p class="text-muted">To be recognized as the most trusted and innovative event management company globally, inspiring joy in every occasion we create.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Footer -->
  <?php include 'includes/footer.php'; ?>
  <?php include 'includes/modals.php'; ?>

  <!-- Bootstrap JS -->
  <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
  <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

</body>
</html>
