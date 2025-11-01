<?php
// Database connection
$servername = "localhost";
$username = "root";     // change if needed
$password = "";         // change if needed
$dbname = "eventify_db";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

// Fetch user data
$sql = "SELECT id, name, email FROM users";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>User Table | Eventify</title>

  <!-- Font Awesome for icons -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

  <style>
    body {
      margin: 0;
      font-family: 'Arial', sans-serif;
      background: #f5f6fa;
      display: flex;
    }

    /* ===== Sidebar ===== */
    .sidebar {
      background: #2f285a;
      color: #fff;
      width: 250px;
      min-height: 100vh;
      padding: 20px;
      display: flex;
      flex-direction: column;
      position: fixed;
      left: 0;
      top: 0;
    }

    .profile {
      text-align: center;
      margin-bottom: 40px;
    }

    .profile-pic {
      border-radius: 50%;
      width: 70px;
      height: 70px;
    }

    .profile h3 {
      margin: 10px 0 0;
      font-size: 1.1rem;
    }

    .profile p {
      font-size: 0.9rem;
      color: #ccc;
    }

    .menu {
      list-style: none;
      padding: 0;
      margin: 0;
    }

    .menu li {
      margin-bottom: 15px;
      padding: 10px;
      border-radius: 8px;
      transition: background 0.3s;
    }

    .menu li a {
      text-decoration: none;
      color: inherit;
      display: flex;
      align-items: center;
      font-size: 1rem;
    }

    .menu li i {
      margin-right: 10px;
      width: 20px;
      font-size: 1.2rem;
    }

    .menu li.active,
    .menu li:hover {
      background: #463b7e;
    }

    /* ===== Main Section ===== */
    .main-content {
      margin-left: 270px;
      padding: 30px;
      width: 100%;
    }

    /* ===== Topbar ===== */
    .topbar {
      display: flex;
      justify-content: space-between;
      align-items: center;
      background: linear-gradient(to right, #ff6a6a, #ff9a8b);
      padding: 15px 20px;
      border-radius: 10px;
      margin-bottom: 40px;
      box-shadow: 0 3px 10px rgba(0,0,0,0.1);
    }

    .search-bar {
      width: 250px;
      padding: 8px 12px;
      border-radius: 8px;
      border: none;
      outline: none;
    }

    .top-icons span {
      margin-left: 15px;
      font-size: 1.2rem;
      cursor: pointer;
    }

    /* ===== Table ===== */
    h2 {
      text-align: center;
      color: #2f285a;
      margin-bottom: 20px;
    }

    table {
      width: 80%;
      margin: 0 auto;
      border-collapse: collapse;
      background: #fff;
      box-shadow: 0 3px 10px rgba(0,0,0,0.1);
      border-radius: 8px;
      overflow: hidden;
    }

    th, td {
      padding: 12px 20px;
      text-align: left;
      border-bottom: 1px solid #ddd;
    }

    th {
      background-color: #2f285a;
      color: #fff;
      font-weight: 600;
    }

    tr:hover {
      background-color: #f1f1f1;
    }

    .no-data {
      text-align: center;
      padding: 20px;
      color: #888;
    }
  </style>
</head>
<body>
  <!-- Sidebar -->
  <aside class="sidebar">
    <div class="profile">
      <img src="https://via.placeholder.com/70" alt="Profile" class="profile-pic">
      <h3>Luciana</h3>
      <p>Assistant Editor</p>
    </div>

    <ul class="menu">
      <li><a href="admin.php"><i class="fas fa-home"></i> Dashboard</a></li>
      <li class="active"><a href="user_table.php"><i class="fas fa-user"></i> User</a></li>
      <li><a href="booking_table.php"><i class="fas fa-calendar-check"></i> Booking</a></li>
      <li><a href="contacts_table.php"><i class="fas fa-envelope"></i> Contacts</a></li>
    </ul>
  </aside>

  <!-- Main Content -->
  <main class="main-content">
    <header class="topbar">
      <input type="text" placeholder="Search" class="search-bar">
      <div class="top-icons">
        <span>🔔</span>
        <span>⚙️</span>
      </div>
    </header>

    <h2>Registered Users</h2>

    <table>
      <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Email</th>
      </tr>

      <?php
      if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
          echo "<tr>
                  <td>{$row['id']}</td>
                  <td>{$row['name']}</td>
                  <td>{$row['email']}</td>
                  <td class='actions'>
                    
                    <a class='btn btn-delete' href='delete_user.php?id={$row['id']}' onclick='return confirm(\"Are you sure?\")'><i class='fas fa-trash'></i> Delete</a>
                  </td>
                </tr>";
        }
      } else {
        echo "<tr><td colspan='4' class='no-data'>No users found</td></tr>";
      }

      $conn->close();
      ?>
    </table>
  </main>
</body>
</html>
