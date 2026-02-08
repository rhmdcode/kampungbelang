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

// Mendapatkan data dari form
$name = $_POST['reservationName'];
$phone = $_POST['reservationPhone'];
$email = $_POST['reservationEmail'];
$address = $_POST['reservationAddress'];
$occasion = $_POST['reservationOccasion'];
$custom_event = isset($_POST['customEventInput']) ? $_POST['customEventInput'] : null;
$person_count = $_POST['person-count'];
$date = $_POST['datepicker'];
$start_time = $_POST['startTimepicker'];
$end_time = $_POST['endTimepicker'];
$transfer_proof = $_FILES['transferProofInput']['name'];
$target_dir = "uploads/";
$target_file = $target_dir . basename($_FILES["transferProofInput"]["name"]);

// Memindahkan file yang diunggah ke direktori target
if (move_uploaded_file($_FILES["transferProofInput"]["tmp_name"], $target_file)) {
    $upload_status = "File " . basename($_FILES["transferProofInput"]["name"]) . " berhasil diunggah.";
} else {
    echo json_encode(["status" => "error", "message" => "Maaf, terjadi kesalahan saat mengunggah file Anda."]);
    exit;
}

// Menyisipkan data ke dalam tabel
$sql = "INSERT INTO reservations (name, phone, email, address, occasion, custom_event, person_count, date, start_time, end_time, transfer_proof) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ssssssissss", $name, $phone, $email, $address, $occasion, $custom_event, $person_count, $date, $start_time, $end_time, $transfer_proof);

if ($stmt->execute()) {
    echo json_encode(["status" => "success"]);
} else {
    echo json_encode(["status" => "error", "message" => $stmt->error]);
}

$stmt->close();
$conn->close();
?>
