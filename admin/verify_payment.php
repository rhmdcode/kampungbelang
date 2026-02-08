<?php
include 'koneksi.php';

$id = $_POST['id'];

$sql = "UPDATE reservations SET status = 'Verified' WHERE id = $id";
if ($conn->query($sql) === TRUE) {
    echo "Payment has been verified successfully.";
} else {
    echo "Error: " . $conn->error;
}

$conn->close();
?>
