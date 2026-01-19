<?php
session_start();
require '../config/database.php';

$action = $_POST['action'];

// REGISTER
if ($action == 'register') {

    $name  = htmlspecialchars($_POST['username']);
    $email = htmlspecialchars($_POST['email']);
    $pass  = password_hash($_POST['password'], PASSWORD_DEFAULT);

    mysqli_query($conn,
        "INSERT INTO users (username,email,password,role)
         VALUES ('$name','$email','$pass','user')"
    );

    header("Location: login.php");
}


// LOGIN
if ($action == 'login') {

    $email = $_POST['email'];
    $pass  = $_POST['password'];

    $q = mysqli_query($conn,
        "SELECT * FROM users WHERE email='$email'"
    );

    $user = mysqli_fetch_assoc($q);

    if ($user && password_verify($pass, $user['password'])) {

        $_SESSION['login'] = true;
        $_SESSION['user']  = [
            'id'   => $user['id'],
            'email' => $user['email'],
            'username' => $user['username'],
            'role' => $user['role']
        ];

        // Redirect sesuai role
        if ($user['role'] == 'admin') {
            header("Location: ../admin/dashboard/index.php");
        } else {
            header("Location: ../user/dashboard/index.php");
        }

    } else {
        echo "Login gagal";
    }
}
