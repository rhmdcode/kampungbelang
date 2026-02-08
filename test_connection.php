<?php
include 'admin/koneksi.php';
if ($conn->connect_error) {
    echo "Connection failed: " . $conn->connect_error;
    exit(1);
}
echo "Connected successfully to database '$dbname'";
?>
