<?php
include 'koneksi.php';

$id = $_POST['id'];
$title = $_POST['title'];
$table = $_POST['table'];
$action = $_POST['action'];

$image = '';

if (isset($_FILES['image']) && $_FILES['image']['name'] != '') {
    $image = $_FILES['image']['name'];
    $target = "../user/uploads/" . basename($image);
    move_uploaded_file($_FILES['image']['tmp_name'], $target);
}

if ($action == 'add') {
    if ($table == 'package') {
        $sql = "INSERT INTO packages (title, image) VALUES ('$title', '$image')";
    } else if ($table == 'gallery') {
        $sql = "INSERT INTO gallery (title, image) VALUES ('$title', '$image')";
    }
} else if ($action == 'edit') {
    if ($image != '') {
        if ($table == 'package') {
            $sql = "UPDATE packages SET title='$title', image='$image' WHERE id='$id'";
        } else if ($table == 'gallery') {
            $sql = "UPDATE gallery SET title='$title', image='$image' WHERE id='$id'";
        }
    } else {
        if ($table == 'package') {
            $sql = "UPDATE packages SET title='$title' WHERE id='$id'";
        } else if ($table == 'gallery') {
            $sql = "UPDATE gallery SET title='$title' WHERE id='$id'";
        }
    }
}

if ($conn->query($sql) === TRUE) {
    echo "Record saved successfully";
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}

$conn->close();
?>
