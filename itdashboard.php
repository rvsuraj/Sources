<?php
session_start();
include("includes/config.php");

// Ensure IT admin is logged in
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'it_admin') {
    header("Location: login.php");
    exit();
}

$it_admin_id = $_SESSION['user_id'];  // IT admin is logged in

// Fetch approved requests for IT admin to process
$sql = "SELECT r.*, u.name AS hod_name FROM privilege_requests r
        JOIN users u ON r.hod_id = u.id
        WHERE r.status = 'approved_by_hod'";

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>IT Dashboard - Software Privileges</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background: #f4f6f9;
      padding: 30px;
    }
    .card {
      margin-bottom: 20px;
      border-radius: 15px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }
    .card h5 {
      font-weight: bold;
    }
    .btn-approve {
      background-color: #28a745;
      color: white;
    }
    .btn-reject {
      background-color: #dc3545;
      color: white;
    }
  </style>
</head>
<body>

<div class="container">
  <h2 class="mb-4">IT Dashboard - Pending Software Access Approvals</h2>

  <?php
  if (mysqli_num_rows($result) > 0) {
      while ($row = mysqli_fetch_assoc($result)) {
          echo "<div class='card p-4'>
                  <h5>User: {$row['requester_name']}</h5>
                  <p><strong>Software:</strong> {$row['software_name']}</p>
                  <p><strong>Reason:</strong> {$row['justification']}</p>
                  <p><strong>Approved By:</strong> {$row['hod_name']}</p>
                  <div>
                      <a href='approve_by_it.php?id={$row['id']}&action=approved_by_it' class='btn btn-approve me-2'>Assign Privileges</a>
                      <a href='approve_by_it.php?id={$row['id']}&action=rejected' class='btn btn-reject'>Reject</a>
                  </div>
              </div>";
      }
  } else {
      echo "<div class='alert alert-info'>No approved requests from HOD found.</div>";
  }
  ?>

</div>
</body>
</html>
