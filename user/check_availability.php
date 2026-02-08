<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "kampungbelang";

// Membuat koneksi
$conn = new mysqli($servername, $username, $password, $dbname);

// Memeriksa koneksi
if ($conn->connect_error) {
  die("Koneksi gagal: " . $conn->connect_error);
}

$date = $_POST['date'];
$startTime = $_POST['startTime'];
$endTime = $_POST['endTime'];

// Memeriksa apakah tanggal dan waktu yang dipilih tersedia
$sql = "SELECT * FROM reservations WHERE date = ? AND ((start_time < ? AND end_time > ?) OR (start_time < ? AND end_time > ?))";
$stmt = $conn->prepare($sql);
$stmt->bind_param('sssss', $date, $endTime, $startTime, $startTime, $endTime);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
  echo json_encode(["isAvailable" => false]);
} else {
  echo json_encode(["isAvailable" => true]);
}

$stmt->close();
$conn->close();
?>
