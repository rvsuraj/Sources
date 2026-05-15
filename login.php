<?php
session_start();
include 'includes/config.php';  // database connection

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = md5($_POST['password']);  // In production, use password_hash()

    $query = "SELECT * FROM admins WHERE username='$username' AND password='$password'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) === 1) {
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_username'] = $username;
        header("Location: admin/dashboard.php");
        exit;
    } else {
        $_SESSION['login_error'] = "Invalid username or password!";
        header("Location: index.php");
        exit;
    }
}
?>
