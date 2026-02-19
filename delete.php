<?php
require_once 'config/server.php';

if (isset($_GET['Nim'])) {
  $nim = $_GET['Nim'];

  // Menggunakan prepared statement untuk keamanan
  $sql = "DELETE FROM mahasiswa WHERE Nim = ?";
  $stmt = $conn->prepare($sql);
  $stmt->bind_param("s", $nim);

  if ($stmt->execute()) {
    header("Location: index.php");
    exit();
  } else {
    echo "Error: " . $conn->error;
  }
} else {
  header("Location: index.php");
  exit();
}
