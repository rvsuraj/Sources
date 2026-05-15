<?php
session_start();
include("includes/config.php");

// Fetch upcoming birthdays

$birthday_sql = "SELECT name, date_of_birth FROM employees 
                 WHERE MONTH(date_of_birth) = MONTH(CURDATE()) 
                 AND DAY(date_of_birth) >= DAY(CURDATE()) 
                 ORDER BY DAY(date_of_birth) LIMIT 5";
$birthday_result = $conn->query($birthday_sql);
$birthday_list = [];

if ($birthday_result && $birthday_result->num_rows > 0) {
    while ($row = $birthday_result->fetch_assoc()) {
        $birthday_list[] = $row;
    }
}

// Search query
$searchQuery = isset($_POST['search']) ? mysqli_real_escape_string($conn, $_POST['search']) : "";

// Fetch circulars
$sql = "SELECT * FROM circulars WHERE status = 'active' 
        AND (title LIKE '%$searchQuery%' OR description LIKE '%$searchQuery%') 
        ORDER BY circular_date DESC";
$result = mysqli_query($conn, $sql);
$base_url = "http://" . $_SERVER['HTTP_HOST'] . "/intranet_insider/admin/";
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Circulars | The Insider - Medical Trust Hospital</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body {
      background: #f5f8fa;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    .header {
      background: linear-gradient(45deg, #007bff, #00c6ff);
      color: white;
      padding: 30px;
      text-align: center;
      border-radius: 12px;
      margin-bottom: 30px;
    }
    .sidebar, .content-area {
      background: #ffffff;
      padding: 20px;
      border-radius: 12px;
      box-shadow: 0 4px 8px rgba(0,0,0,0.1);
      margin-bottom: 20px;
      height: 100%;
    }
    .birthday-item, .news_updates-item {
      padding: 10px 0;
      border-bottom: 1px solid #eaeaea;
    }
    .birthday-item:last-child, .news_updates-item:last-child {
      border-bottom: none;
    }
    .slider-container img {
      border-radius: 12px;
    }
    .footer {
      background: linear-gradient(45deg, #007bff, #00c6ff);
      color: white;
      padding: 20px 0;
      border-radius: 12px;
      font-size: 14px;
      margin-top: 40px;
    }
    .news-scroll {
      overflow: hidden;
      height: 300px;
      position: relative;
    }
    .news-scroll .inner {
      display: flex;
      flex-direction: column;
      animation: scroll-up 15s linear infinite;
    }
    @keyframes scroll-up {
      0% { transform: translateY(0); }
      100% { transform: translateY(-100%); }
    }
    .news-scroll.stopped .inner {
      animation: none;
    }
    .table thead th, .table td {
      vertical-align: middle;
    }
  </style>
</head>
<body>

 <?php include("includes/header.php"); ?>
  <?php include("includes/menu.php"); ?>

  <!-- Layout Row -->
  <div class="row min-vh-100">
    <!-- Left Sidebar -->
    <div class="col-md-3 sidebar h-100">
     
      <?php include("includes/sidebar-left.php"); ?>
    </div>

    <!-- Main Content Area -->
    <div class="col-md-9"> 
      <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-4 text-primary">📄 Circulars </h4>

      </div>

      <!-- Search Form -->
      <form method="POST" class="mb-4">
        <div class="input-group">
          <input type="text" name="search" value="<?= htmlspecialchars($searchQuery); ?>" class="form-control" placeholder="Search circulars...">
          <button type="submit" class="btn btn-outline-primary">
            <i class="bi bi-search"></i>
          </button>
        </div>
      </form>

      <!-- Circulars Table -->
      <div class="table-responsive">
        <table class="table table-hover table-bordered align-middle">
          <thead class="table-primary text-center">
            <tr>
              <th>#</th>
              <th>Title</th>
              <th>Description</th>
              <th>Date</th>
              <th>Status</th>
              <th>View</th>
              <th>Download</th>
            </tr>
          </thead>
          <tbody>
            <?php if (mysqli_num_rows($result) > 0): ?>
              <?php $count = 1; ?>
              <?php while ($row = mysqli_fetch_assoc($result)): ?>
                <tr>
                  <td class="text-center"><?= $count++ ?></td>
                  <td class="circular-title"><?= htmlspecialchars($row['title']) ?></td>
                  <td><?= nl2br(htmlspecialchars($row['description'])) ?></td>
                  <td class="text-center"><?= date('d-m-Y', strtotime($row['circular_date'])) ?></td>
                  <td class="text-center">
                    <span class="badge bg-success"><?= ucfirst($row['status']) ?></span>
                  </td>
                  <td class="text-center">
                    <?php if (!empty($row['file_path'])): ?>
                      <a href="<?= $base_url . htmlspecialchars($row['file_path']) ?>" target="_blank" class="btn btn-outline-primary btn-view">
                        <i class="bi bi-eye"></i>
                      </a>
                    <?php else: ?>
                      <span class="text-muted">N/A</span>
                    <?php endif; ?>
                  </td>
                  <td class="text-center">
                    <?php if (!empty($row['file_path'])): ?>
                      <a href="<?= $base_url . htmlspecialchars($row['file_path']) ?>" download class="btn btn-outline-success btn-download">
                        <i class="bi bi-download"></i>
                      </a>
                    <?php else: ?>
                      <span class="text-muted">N/A</span>
                    <?php endif; ?>
                  </td>
                </tr>
              <?php endwhile; ?>
            <?php else: ?>
              <tr>
                <td colspan="7" class="text-center text-muted">
                  <i class="bi bi-info-circle"></i> No active circulars found.
                </td>
              </tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div> <!-- content-area -->
  </div> <!-- row -->

  <!-- Footer -->
  <div class="footer text-center mt-4">
    &copy; <?= date('Y') ?> Medical Trust Hospital | Powered by IT Department
  </div>
</div> <!-- container -->

</body>
</html>
