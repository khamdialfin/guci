<?php
require '../../config/database.php';

$post = (int) $_POST['post_id'];
$img  = $_FILES['image']['name'];
$tmp  = $_FILES['image']['tmp_name'];

move_uploaded_file($tmp, "../../uploads/".$img);

mysqli_query($conn,"
    INSERT INTO galleries (post_id,image)
    VALUES ('$post','$img')
");

header("Location: index.php");
