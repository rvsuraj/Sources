<?php
session_start();
include("includes/config.php");

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: plogin.php");
    exit();
}

$hod_id = $_SESSION['user_id']; // Assuming HOD is logged in

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>HOD Privilege Approvals</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container my-5">
    <div class="card shadow-lg">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">Pending Privilege Requests for Approval</h4>
        </div>
        <div class="card-body">
            <?php
            $stmt = $conn->prepare("SELECT r.*, u.name AS requester_name FROM privilege_requests r
                                    JOIN users u ON r.requested_by = u.id
                                    WHERE r.hod_id = ? AND r.status = 'pending'");
            $stmt->bind_param("i", $hod_id);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    echo "<div class='mb-4 p-3 border rounded bg-white'>
                            <h5 class='mb-2 text-primary'>Request from: {$row['requester_name']}</h5>
                            <p><strong>Software:</strong> {$row['software_name']}</p>
                            <p><strong>Reason:</strong> {$row['justification']}</p>
                            <a href='approve_request.php?id={$row['id']}&action=approved_by_hod' class='btn btn-success btn-sm me-2'>Approve</a>
                            <a href='approve_request.php?id={$row['id']}&action=rejected' class='btn btn-danger btn-sm'>Reject</a>
                          </div>";
                }
            } else {
                echo "<p class='text-muted'>No pending requests for your department.</p>";
            }

            $stmt->close();
            $conn->close();
            ?>
        </div>
    </div>
</div>
</body>
</html>
