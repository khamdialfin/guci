<?php
require '../../config/database.php';

$title  = mysqli_real_escape_string($conn, $_POST['title']);
$desc   = mysqli_real_escape_string($conn, $_POST['description']);
$cat    = (int) $_POST['category_id'];
$loc    = mysqli_real_escape_string($conn, $_POST['location']);
$status = $_POST['status'];

$img = $_FILES['image']['name'];
$tmp = $_FILES['image']['tmp_name'];

move_uploaded_file($tmp, "../../uploads/".$img);

$query = "
INSERT INTO posts (category_id, title, description, image, location, status)
VALUES ($cat, '$title', '$desc', '$img', '$loc', '$status')
";

if (!mysqli_query($conn, $query)) {
    die(mysqli_error($conn));
}

header("Location: index.php");
