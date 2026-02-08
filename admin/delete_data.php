<?php
include 'koneksi.php';

$id = $_POST['id'];
$table = $_POST['table'];

if ($table == 'package') {
    $sql = "DELETE FROM packages WHERE id='$id'";
} else if ($table == 'gallery') {
    $sql = "DELETE FROM gallery WHERE id='$id'";
}

if ($conn->query($sql) === TRUE) {
    echo "Record deleted successfully";
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}

$conn->close();
?>
