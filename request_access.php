<?php
session_start();

// Assuming you have a connection to the database (replace with actual credentials)
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "his_db";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get form data
$requested_by = $_POST['requested_by'];
$email = $_POST['email'];
$department = $_POST['department'];
$access_type = $_POST['access_type'];
$reason = $_POST['reason'];
$it_admin_review = ''; // Initially empty, to be filled by IT Admin later

// Insert into the database
$sql = "INSERT INTO access_requests (requested_by, email, department, access_type, reason, it_admin_review)
VALUES ('$requested_by', '$email', '$department', '$access_type', '$reason', '$it_admin_review')";

if ($conn->query($sql) === TRUE) {
    echo "Access request submitted successfully";
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}

$conn->close();
?>
