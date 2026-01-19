<?php
require '../../config/database.php';

$id = $_POST['id'];
$title = $_POST['title'];
$desc  = $_POST['description'];
$cat   = $_POST['category_id'];
$loc   = $_POST['location'];
$status= $_POST['status'];

$image = $_POST['old_image'];

if ($_FILES['image']['name']) {
    $image = $_FILES['image']['name'];
    move_uploaded_file($_FILES['image']['tmp_name'], "../../uploads/".$image);
}

mysqli_query($conn,"
    UPDATE posts SET
    category_id='$cat',
    title='$title',
    description='$desc',
    image='$image',
    location='$loc',
    status='$status'
    WHERE id='$id'
");

header("Location: index.php");
