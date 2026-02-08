<?php
include 'koneksi.php';
include 'send_email.php';

$id = $_POST['id'];

$sql = "SELECT email, name FROM reservations WHERE id = $id";
$result = $conn->query($sql);
$row = $result->fetch_assoc();

if ($row) {
    $email = $row['email'];
    $name = $row['name'];

    sendRejectionEmail($email, $name);

    $sql = "UPDATE reservations SET status = 'Rejected' WHERE id = $id";
    if ($conn->query($sql) === TRUE) {
        echo "Payment has been rejected and email has been sent successfully.";
    } else {
        echo "Error: " . $conn->error;
    }
} else {
    echo "Reservation not found.";
}

$conn->close();
?>
