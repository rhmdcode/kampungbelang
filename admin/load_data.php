<?php
include 'koneksi.php';

$table = $_GET['table'];

if ($table == 'package') {
    $sql = "SELECT * FROM packages";
} else if ($table == 'gallery') {
    $sql = "SELECT * FROM gallery";
}

$result = $conn->query($sql);

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo "<tr>
            <td>{$row['id']}</td>
            <td>{$row['title']}</td>
            <td><img src='../user/uploads/{$row['image']}' class='img-fluid' width='100'></td>
            <td>
                <button class='btn btn-warning' onclick=\"showEditModal('{$row['id']}', '{$row['title']}', '{$table}')\">Edit</button>
                <button class='btn btn-danger' onclick=\"deleteRecord('{$row['id']}', '{$table}')\">Delete</button>
            </td>
        </tr>";
    }
} else {
    echo "<tr><td colspan='4'>No records found</td></tr>";
}

$conn->close();
?>
