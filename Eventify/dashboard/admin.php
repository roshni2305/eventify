<?php
session_start();
include '../connect.php'; // your database connection

// Fetch counts
$user_count = 0;
$booking_count = 0;
$contact_count = 0;

// Fetch latest notifications
$new_notifications = [];

try {
  // Users
  $user_result = $conn->query("SELECT COUNT(*) AS total_users FROM users");
  if ($user_result && $user_result->num_rows > 0) {
    $user_count = $user_result->fetch_assoc()['total_users'];
  }

  // Bookings
  $booking_result = $conn->query("SELECT COUNT(*) AS total_bookings FROM bookings");
  if ($booking_result && $booking_result->num_rows > 0) {
    $booking_count = $booking_result->fetch_assoc()['total_bookings'];
  }

  // Contacts
  $contact_result = $conn->query("SELECT COUNT(*) AS total_contacts FROM contacts");
  if ($contact_result && $contact_result->num_rows > 0) {
    $contact_count = $contact_result->fetch_assoc()['total_contacts'];
  }

  // Fetch latest 5 notifications (based on created_at timestamp columns)
  $notif_sql = "
    (SELECT 'User' AS type, name AS title, created_at AS date FROM users ORDER BY created_at DESC LIMIT 3)
    UNION
    (SELECT 'Booking' AS type, name AS title, created_at AS date FROM bookings ORDER BY created_at DESC LIMIT 3)
    UNION
    (SELECT 'Contact' AS type, name AS title, created_at AS date FROM contacts ORDER BY created_at DESC LIMIT 3)
    ORDER BY date DESC LIMIT 5;
  ";
  $notif_result = $conn->query($notif_sql);
  if ($notif_result && $notif_result->num_rows > 0) {
    while ($row = $notif_result->fetch_assoc()) {
      $new_notifications[] = $row;
    }
  }
} catch (Exception $e) {
  echo "<p style='color:red;'>Error: " . $e->getMessage() . "</p>";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Eventify Dashboard</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <style>
    * { box-sizing: border-box; margin: 0; padding: 0; font-family: "Poppins", sans-serif; }
    body { background: #f5f6fa; color: #333; }
    .dashboard-container { display: flex; min-height: 100vh; }
    .sidebar { background: #2f285a; color: #fff; width: 250px; padding: 20px; display: flex; flex-direction: column; }
    .profile { text-align: center; margin-bottom: 40px; }
    .profile-pic { border-radius: 50%; width: 60px; height: 60px; }
    .profile h3 { margin-top: 10px; font-size: 1.1rem; }
    .profile p { font-size: 0.9rem; color: #ccc; }
    .menu { list-style: none; }
    .menu li { padding: 12px 10px; cursor: pointer; display: flex; align-items: center; border-radius: 8px; transition: background 0.3s; }
    .menu li a { text-decoration: none; color: #fff; display: flex; align-items: center; width: 100%; }
    .menu li i { margin-right: 10px; width: 20px; }
    .menu li.active, .menu li:hover { background: #463b7e; }
    .main-content { flex: 1; padding: 20px 30px; background: #fff; border-radius: 20px 0 0 20px; }
    .topbar { display: flex; justify-content: space-between; align-items: center; background: linear-gradient(90deg, #ff6a6a, #ff9a8b); padding: 15px 30px; border-radius: 12px; margin-bottom: 30px; box-shadow: 0 3px 10px rgba(0, 0, 0, 0.1); }
    .logo-text { font-size: 2rem; font-weight: 700; color: #fff; letter-spacing: 1px; }
    .user-menu { position: relative; display: inline-block; }
    .user-icon { font-size: 1.8rem; color: white; cursor: pointer; }
    .dropdown { display: none; position: absolute; right: 0; background-color: white; box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1); border-radius: 8px; min-width: 150px; z-index: 1; overflow: hidden; }
    .dropdown a { display: block; padding: 10px 15px; text-decoration: none; color: #333; transition: background 0.2s; }
    .dropdown a:hover { background: #f1f1f1; }
    .user-menu:hover .dropdown { display: block; }

    /* Notification Bell */
    .notif-menu { position: relative; margin-right: 20px; }
    .notif-icon { font-size: 1.8rem; color: white; cursor: pointer; position: relative; }
    .notif-icon.pulse::after {
      content: "";
      position: absolute;
      top: 0; right: 0;
      width: 10px; height: 10px;
      background: #ffeb3b;
      border-radius: 50%;
      animation: pulse 1s infinite;
    }
    @keyframes pulse {
      0% { transform: scale(1); opacity: 1; }
      50% { transform: scale(1.3); opacity: 0.6; }
      100% { transform: scale(1); opacity: 1; }
    }
    .notif-dropdown {
      display: none;
      position: absolute;
      right: 0;
      background-color: white;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
      border-radius: 8px;
      min-width: 250px;
      z-index: 2;
      overflow: hidden;
    }
    .notif-menu:hover .notif-dropdown { display: block; }
    .notif-item {
      padding: 10px 15px;
      border-bottom: 1px solid #eee;
    }
    .notif-item:last-child { border-bottom: none; }
    .notif-item strong { color: #2f285a; }
    .notif-item small { color: #888; display: block; }

    .welcome-box { text-align: center; margin-top: 80px; }
    .welcome-box h2 { color: #2f285a; font-size: 2rem; margin-bottom: 10px; }
    .welcome-box p { font-size: 1rem; color: #666; margin-bottom: 40px; }
    .stats-container { display: flex; justify-content: center; gap: 30px; flex-wrap: wrap; }
    .stat-box { background: #2f285a; color: #fff; width: 220px; padding: 25px; border-radius: 16px; text-align: center; box-shadow: 0 5px 15px rgba(0,0,0,0.1); transition: transform 0.2s; }
    .stat-box:hover { transform: translateY(-5px); }
    .stat-box i { font-size: 2.5rem; margin-bottom: 10px; }
    .stat-box h3 { font-size: 1.4rem; margin-bottom: 5px; }
    .stat-box p { font-size: 1rem; color: #ddd; }
  </style>
</head>

<body>
  <div class="dashboard-container">
    <!-- Sidebar -->
    <aside class="sidebar">
      <div class="profile">
        <img src="https://via.placeholder.com/60" alt="Profile" class="profile-pic">
        <h3>Hi</h3>
        <p>Administrator</p>
      </div>

      <ul class="menu">
        <li class="active"><a href="admin.php"><i class="fas fa-home"></i> Dashboard</a></li>
        <li><a href="user_table.php"><i class="fas fa-user"></i> Users</a></li>
        <li><a href="booking_table.php"><i class="fas fa-calendar-check"></i> Booking</a></li>
        <li><a href="contacts_table.php"><i class="fas fa-envelope"></i> Contacts</a></li>
      </ul>
    </aside>

    <!-- Main Content -->
    <main class="main-content">
      <!-- Topbar -->
      <header class="topbar">
        <div class="logo-text">Eventify</div>
        <div style="display:flex;align-items:center;gap:20px;">
          <!-- Notification -->
          <div class="notif-menu">
            <i class="fas fa-bell notif-icon <?php echo count($new_notifications) > 0 ? 'pulse' : ''; ?>"></i>
            <div class="notif-dropdown">
              <?php if (count($new_notifications) > 0): ?>
                <?php foreach ($new_notifications as $notif): ?>
                  <div class="notif-item">
                    <strong><?php echo htmlspecialchars($notif['type']); ?>:</strong> 
                    <?php echo htmlspecialchars($notif['title']); ?>
                    <small><?php echo htmlspecialchars($notif['date']); ?></small>
                  </div>
                <?php endforeach; ?>
              <?php else: ?>
                <div class="notif-item"><em>No new notifications</em></div>
              <?php endif; ?>
            </div>
          </div>

          <!-- User Menu -->
          <div class="user-menu">
            <i class="fas fa-user-circle user-icon"></i>
            <div class="dropdown">
              <a href="login_db.php">Login</a>
              <a href="signup_db.php">Signup</a>
              <a href="logout.php">Logout</a>
            </div>
          </div>
        </div>
      </header>

      <!-- Welcome Content -->
      <div class="welcome-box">
        <h2>Welcome, Diyash!</h2>
        <p>Manage your users, bookings, and contacts all in one place.</p>

        <!-- Counts Section -->
        <div class="stats-container">
          <div class="stat-box">
            <i class="fas fa-users"></i>
            <h3><?php echo $user_count; ?></h3>
            <p>Total Users</p>
          </div>

          <div class="stat-box">
            <i class="fas fa-calendar-check"></i>
            <h3><?php echo $booking_count; ?></h3>
            <p>Total Bookings</p>
          </div>

          <div class="stat-box">
            <i class="fas fa-envelope"></i>
            <h3><?php echo $contact_count; ?></h3>
            <p>Total Contacts</p>
          </div>
        </div>
      </div>
    </main>
  </div>

  <!-- Optional Auto-refresh every 30 seconds -->
  <script>
    setInterval(() => {
      location.reload();
    }, 30000);
  </script>
</body>
</html>
