<?php
include 'koneksi.php';

$sql = "SELECT * FROM announcements";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo "<tr>
            <td>{$row['id']}</td>
            <td>{$row['title']}</td>
            <td>{$row['content']}</td>
            <td><img src='../user/uploads/{$row['image']}' class='img-fluid' width='100'></td>
            <td>
                <button class='btn btn-warning' onclick=\"showEditModal('{$row['id']}', '{$row['title']}', '{$row['content']}', '{$row['image']}')\">Edit</button>
                <button class='btn btn-danger' onclick=\"deleteAnnouncement('{$row['id']}')\">Delete</button>
            </td>
        </tr>";
    }
} else {
    echo "<tr><td colspan='5'>No announcements found</td></tr>";
}

$conn->close();
?>
