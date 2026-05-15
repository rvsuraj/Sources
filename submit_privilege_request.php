<?php
session_start();
include("includes/config.php");

// Check if required fields are set
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $employee_code = mysqli_real_escape_string($conn, $_POST['employee_code']);
    $department = mysqli_real_escape_string($conn, $_POST['department']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $software = mysqli_real_escape_string($conn, $_POST['software']);
    $reason = mysqli_real_escape_string($conn, $_POST['reason']);

    // Optional: get logged in user ID (if using login system)
    $requested_by = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : 0;

    // Find HOD ID for the department (dummy logic - adapt to your DB schema)
    $hod_result = mysqli_query($conn, "SELECT id FROM users WHERE role='hod' AND department='$department' LIMIT 1");
    $hod_data = mysqli_fetch_assoc($hod_result);
    $hod_id = $hod_data ? $hod_data['id'] : null;

    if (!$hod_id) {
        die("HOD not found for selected department.");
    }

    // Insert request into database
    $sql = "INSERT INTO privilege_requests (requester_name, employee_code, department, email, software_name, justification, status, requested_by, hod_id)
            VALUES ('$name', '$employee_code', '$department', '$email', '$software', '$reason', 'pending', '$requested_by', '$hod_id')";

    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Request submitted successfully!'); window.location.href='index.php';</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
} else {
    echo "Invalid request method.";
}
?>
