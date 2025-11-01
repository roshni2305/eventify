<?php
include '../connect.php'; // go up one folder to find connect.php
$id = $_GET['id'];

$sql = "DELETE FROM users WHERE id=$id";
if ($conn->query($sql)) {
  header("Location: user_table.php");
  exit();
} else {
  echo "Error deleting record: " . $conn->error;
}

$conn->close();
?>
