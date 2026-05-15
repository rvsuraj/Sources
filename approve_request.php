<?php
include("includes/config.php");

$id = $_GET['id'];
$action = $_GET['action'];

// Update the request status to "approved_by_hod"
$sql = "UPDATE privilege_requests SET status = '$action' WHERE id = '$id'";
mysqli_query($conn, $sql);

// Redirect to HOD's approval page after action
header("Location: hod_approval.php");
?>
