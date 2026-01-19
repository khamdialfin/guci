<?php
require '../../config/database.php';

$id = $_GET['id'];
mysqli_query($conn,"DELETE FROM galleries WHERE id='$id'");

header("Location: index.php");
