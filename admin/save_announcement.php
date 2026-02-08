<?php
include 'koneksi.php';

$id = $_POST['id'];
$title = $_POST['title'];
$content = $_POST['content'];
$image = '';

if (isset($_FILES['image']) && $_FILES['image']['name'] != '') {
    $image = $_FILES['image']['name'];
    $target = "../user/uploads/" . basename($image);
    move_uploaded_file($_FILES['image']['tmp_name'], $target);
}

if (empty($id)) {
    $sql = "INSERT INTO announcements (title, content, image) VALUES ('$title', '$content', '$image')";
} else {
    if ($image != '') {
        $sql = "UPDATE announcements SET title='$title', content='$content', image='$image' WHERE id='$id'";
    } else {
        $sql = "UPDATE announcements SET title='$title', content='$content' WHERE id='$id'";
    }
}

if ($conn->query($sql) === TRUE) {
    echo "Announcement saved successfully";
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}

$conn->close();
?>
