<?php
include 'koneksi.php';

$id = $_POST['id'];

$sql = "DELETE FROM announcements WHERE id='$id'";

if ($conn->query($sql) === TRUE) {
    echo "Announcement deleted successfully";
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}

$conn->close();
?>
