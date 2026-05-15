<?php
session_start();
include("includes/config.php");

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'it_admin') {
    header("Location: login.php");
    exit();
}

if (isset($_GET['id']) && isset($_GET['action'])) {
    $id = intval($_GET['id']);
    $action = $_GET['action'];

    if ($action === 'approved_by_it') {
        $status = 'approved_by_it';
    } elseif ($action === 'rejected') {
        $status = 'rejected';
    } else {
        die("Invalid action.");
    }

    $query = "UPDATE privilege_requests SET status='$status' WHERE id=$id";
    mysqli_query($conn, $query);

    header("Location: itdashboard.php");
    exit();
} else {
    echo "Invalid request.";
}
