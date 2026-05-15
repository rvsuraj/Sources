<?php
session_start();
include("includes/config.php"); // Connect to DB

// Get search and year filter from query string
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$year_filter = isset($_GET['year']) ? intval($_GET['year']) : 0;

// Build documents query
$sql = "SELECT * FROM documents WHERE status='active'";
$params = [];

if ($search !== '') {
    $sql .= " AND title LIKE ?";
    $params[] = "%{$search}%";
}
if ($year_filter) {
    $sql .= " AND YEAR(upload_date) = ?";
    $params[] = $year_filter;
}
$sql .= " ORDER BY upload_date DESC";

if (!empty($params)) {
    $stmt = $conn->prepare($sql);
    // Determine types: string for search, integer for year
    $types = '';
    foreach ($params as $p) {
        $types .= is_int($p) ? 'i' : 's';
    }
    $stmt->bind_param($types, ...$params);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    $result = $conn->query($sql);
}

// Fetch upcoming birthdays
$birthday_sql = "
    SELECT name, date_of_birth
    FROM employees
    WHERE MONTH(date_of_birth) = MONTH(CURDATE())
      AND DAY(date_of_birth) >= DAY(CURDATE())
    ORDER BY DAY(date_of_birth)
    LIMIT 5
";
$birthday_list = [];
if ($birthday_result = $conn->query($birthday_sql)) {
    while ($row = $birthday_result->fetch_assoc()) {
        $birthday_list[] = $row;
    }
}

// Fetch latest news
$news_sql = "
    SELECT title, content, date_posted
    FROM news_updates
    WHERE status = 'active'
    ORDER BY date_posted DESC
    LIMIT 3
";
$news_list = [];
if ($news_result = $conn->query($news_sql)) {
    while ($row = $news_result->fetch_assoc()) {
        $news_list[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>The Insider – Documents</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
  <link rel="stylesheet" href="css/style.css">
  <style>
    body {
      background: #f5f8fa;
    }
    .header {
      background-color: #007bff;
      color: white;
      padding: 20px;
      text-align: center;
      border-radius: 8px;
    }
    .sidebar, .right-sidebar, .content-area {
      background-color: #ffffff;
      padding: 20px;
      border-radius: 8px;
      box-shadow: 0 0 10px rgba(0,0,0,0.05);
      margin-bottom: 20px;
    }
    .birthday-item, .news-item {
      border-bottom: 1px solid #eee;
      padding: 8px 0;
    }
    .birthday-item:last-child, .news-item:last-child {
      border-bottom: none;
    }
  </style>
</head>
<body>

<div class="container-fluid mt-3">
  <!-- Header -->
  <div class="header mb-4">
    <h1>🩺 The Insider – Medical Trust Hospital</h1>
    <p class="mb-0">Internal portal for hospital updates and document access</p>
  </div>

  <!-- Navigation Menu -->
  <?php include("includes/menu.php"); ?>

  <div class="row">
    <!-- Left Sidebar -->
    <div class="col-md-3 sidebar">
      <h5>🎂 Upcoming Birthdays</h5>
      <?php if (count($birthday_list) > 0): ?>
        <?php foreach ($birthday_list as $b): ?>
          <div class="birthday-item">
            <strong><?= htmlspecialchars($b['name']) ?></strong><br>
            <small>Birthday: <?= date('F j', strtotime($b['date_of_birth'])) ?></small>
          </div>
        <?php endforeach; ?>
      <?php else: ?>
        <p>No upcoming birthdays.</p>
      <?php endif; ?>
      <hr>
      <?php include("includes/sidebar-left.php"); ?>
    </div>

    <!-- Main Content Area -->
    <div class="col-md-6 content-area">
      <h4 class="mb-4 text-primary"><i class="bi bi-file-earmark-text"></i> Documents</h4>

      <!-- Search & Filter Form -->
      <form class="row g-3 mb-4" method="GET">
        <div class="col-md-6">
          <input
            type="text"
            name="search"
            class="form-control"
            placeholder="Search by title..."
            value="<?= htmlspecialchars($search) ?>"
          >
        </div>
        <div class="col-md-4">
          <select name="year" class="form-select">
            <option value="">-- Filter by Year --</option>
            <?php
            $years = $conn->query("SELECT DISTINCT YEAR(upload_date) AS year FROM documents WHERE status='active' ORDER BY year DESC");
            while ($yr = $years->fetch_assoc()):
              $sel = ($year_filter == $yr['year']) ? 'selected' : '';
            ?>
              <option value="<?= $yr['year'] ?>" <?= $sel ?>>
                <?= $yr['year'] ?>
              </option>
            <?php endwhile; ?>
          </select>
        </div>
        <div class="col-md-2">
          <button type="submit" class="btn btn-primary w-100">
            🔍 Search
          </button>
        </div>
      </form>

      <!-- Documents Table -->
      <div class="table-responsive">
        <table class="table table-bordered table-hover bg-white">
          <thead class="table-light text-center">
            <tr>
              <th>#</th>
              <th>Title</th>
              <th>File</th>
              <th>Uploaded By</th>
              <th>Date</th>
              <th>Status</th>
            </tr>
          </thead>
          <tbody>
            <?php if ($result && $result->num_rows > 0): ?>
              <?php while ($doc = $result->fetch_assoc()): ?>
                <tr>
                  <td class="text-center"><?= $doc['id'] ?></td>
                  <td><?= htmlspecialchars($doc['title']) ?></td>
                  <td class="text-center">
                    <a
                      href="admin/uploads/<?= htmlspecialchars(basename($doc['filename'])) ?>"
                      target="_blank"
                      class="btn btn-sm btn-info"
                    ><i class="bi bi-eye"></i></a>
                  </td>
                  <td><?= htmlspecialchars($doc['uploaded_by']) ?></td>
                  <td class="text-center"><?= date("d M Y", strtotime($doc['upload_date'])) ?></td>
                  <td class="text-center">
                    <span class="badge bg-success">Active</span>
                  </td>
                </tr>
              <?php endwhile; ?>
            <?php else: ?>
              <tr>
                <td colspan="6" class="text-center text-muted">
                  No documents found.
                </td>
              </tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>

    <!-- Right Sidebar -->
    <div class="col-md-3 right-sidebar">
      <h5>📰 News & Updates</h5>
      <?php if (count($news_list) > 0): ?>
        <?php foreach ($news_list as $n): ?>
          <div class="news-item">
            <strong><?= htmlspecialchars($n['title']) ?></strong><br>
            <small class="text-muted"><?= date("F j, Y", strtotime($n['date_posted'])) ?></small>
            <p><?= nl2br(htmlspecialchars($n['content'])) ?></p>
          </div>
        <?php endforeach; ?>
      <?php else: ?>
        <p>No active news.</p>
      <?php endif; ?>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
