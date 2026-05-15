<?php
session_start();
include("includes/config.php");

// Fetch slider images
$slider_sql = "SELECT * FROM sliders ORDER BY uploaded_at DESC";
$slider_result = mysqli_query($conn, $slider_sql);
$slider_images = mysqli_fetch_all($slider_result, MYSQLI_ASSOC);

// Fetch active documents
$docs_sql = "SELECT * FROM documents WHERE status = 'active' ORDER BY upload_date DESC LIMIT 5";
$docs_result = mysqli_query($conn, $docs_sql);

// Fetch active news updates
$news_sql = "SELECT * FROM news_updates WHERE status = 'active' ORDER BY date_posted DESC LIMIT 10";
$news_result = mysqli_query($conn, $news_sql);
$news_updates = mysqli_fetch_all($news_result, MYSQLI_ASSOC);

// Fetch today's birthdays
$birthday_sql = "SELECT * FROM employees WHERE DATE_FORMAT(date_of_birth, '%m-%d') = DATE_FORMAT(CURDATE(), '%m-%d')";
$birthday_result = mysqli_query($conn, $birthday_sql);
$birthday_list = mysqli_fetch_all($birthday_result, MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>The Insider - Medical Trust Hospital</title>
  <link rel="stylesheet" href="assets/bootstrap.min.css">
  <link rel="stylesheet" href="css/style.css">
  <style>
    :root {
      --primary-navy: #003366;
      --medical-blue: #007bff;
      --soft-bg: #f4f7f9;
      --card-border: #dee2e6;
      --text-dark: #212529;
    }

    body {
      background-color: var(--soft-bg);
      font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Arial, sans-serif;
      color: var(--text-dark);
      line-height: 1.6;
    }

    /* Layout Containers */
    .sidebar, .content-area, .card {
      background: #ffffff;
      border: 1px solid var(--card-border);
      border-radius: 8px;
      box-shadow: 0 2px 5px rgba(0,0,0,0.05);
      margin-bottom: 24px;
    }

    .section-header {
      font-size: 0.95rem;
      font-weight: 700;
      color: var(--primary-navy);
      text-transform: uppercase;
      border-bottom: 2px solid var(--medical-blue);
      padding-bottom: 5px;
      margin-bottom: 20px;
      display: inline-block;
    }

    /* --- Slider: Professional White Theme --- */
    .slider-container {
      background: #ffffff; /* Removed Black Background */
      border-radius: 8px;
      overflow: hidden;
      border: 1px solid var(--card-border);
      box-shadow: 0 4px 10px rgba(0,0,0,0.08);
    }

    .carousel-item {
      height: 400px;
      background-color: #ffffff;
    }

    .carousel-item img {
      width: 100%;
      height: 400px;
      object-fit: contain; /* Keeps all text/info visible */
      display: block;
      margin: 0 auto;
    }

    /* News Feed Styling */
    .news-title-bar {
      background: var(--primary-navy);
      color: white;
      padding: 12px 15px;
      font-weight: 600;
      border-radius: 8px 8px 0 0;
    }

    .news-scroll {
      max-height: 400px;
      overflow-y: auto;
      padding: 10px 15px;
    }

    .news-entry {
      border-bottom: 1px solid #f1f1f1;
      padding: 10px 0;
    }

    .news-entry:last-child { border-bottom: none; }

    /* Custom Buttons */
    .btn-medical {
      background: var(--medical-blue);
      color: white;
      font-weight: 600;
      transition: 0.2s;
    }

    .btn-medical:hover { background: var(--primary-navy); color: white; }

    /* Modal Styling */
    .modal-content { border-radius: 12px; border: none; }
    .birthday-header {
      background: var(--primary-navy);
      color: white;
      padding: 25px;
      text-align: center;
    }
  </style>
</head>
<body>

<div class="container py-4">
  <?php include("includes/header.php"); ?>
  <?php include("includes/menu.php"); ?>

  <div class="row">
    <div class="col-md-3">
      <div class="sidebar p-3 text-center">
        <a href="birthday.php" class="btn btn-success w-100 mb-3 fw-bold shadow-sm">
          🎂 Celebrate Birthdays
        </a>
        <div class="text-start">
          <?php include("includes/sidebar-left.php"); ?>
        </div>
      </div>
    </div>

    <div class="col-md-6">
      <div class="slider-container mb-4">
        <?php if (!empty($slider_images)): ?>
          <div id="mainCarousel" class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-inner">
              <?php foreach ($slider_images as $index => $slide): ?>
                <div class="carousel-item <?= $index == 0 ? 'active' : '' ?>">
                  <img src="images/slider/<?= htmlspecialchars($slide['image']) ?>" alt="Announcement">
                </div>
              <?php endforeach; ?>
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#mainCarousel" data-bs-slide="prev">
              <span class="carousel-control-prev-icon" style="filter: invert(1);"></span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#mainCarousel" data-bs-slide="next">
              <span class="carousel-control-next-icon" style="filter: invert(1);"></span>
            </button>
          </div>
        <?php else: ?>
          <div class="p-5 text-center text-muted">No active announcements available.</div>
        <?php endif; ?>
      </div>

      <div class="content-area p-4">
        <div class="row">
          <div class="col-md-6">
            <h6 class="section-header">📄 Recent Circulars</h6>
            <ul class="list-unstyled">
              <?php 
              $circ_sql = "SELECT * FROM circulars ORDER BY circular_date DESC LIMIT 5";
              $circ_res = mysqli_query($conn, $circ_sql);
              while($c = mysqli_fetch_assoc($circ_res)): ?>
                <li class="mb-3 border-bottom pb-2">
                  <span class="fw-bold d-block" style="font-size: 0.9rem;"><?= htmlspecialchars($c['title']) ?></span>
                  <small class="text-muted"><?= date('d M Y', strtotime($c['circular_date'])) ?></small>
                </li>
              <?php endwhile; ?>
            </ul>
            <a href="circular.php" class="btn btn-medical btn-sm w-100">View All</a>
          </div>

          <div class="col-md-6">
            <h6 class="section-header">📚 Hospital Policies</h6>
            <ul class="list-unstyled">
              <?php if (mysqli_num_rows($docs_result) > 0): ?>
                <?php while ($doc = mysqli_fetch_assoc($docs_result)): ?>
                  <li class="mb-3 border-bottom pb-2">
                    <span class="fw-bold d-block" style="font-size: 0.9rem;"><?= htmlspecialchars($doc['title']) ?></span>
                    <small class="text-muted"><?= date('d M Y', strtotime($doc['upload_date'])) ?></small>
                  </li>
                <?php endwhile; ?>
              <?php endif; ?>
            </ul>
            <a href="documents.php" class="btn btn-medical btn-sm w-100">Browse Library</a>
          </div>
        </div>
      </div>
    </div>

    <div class="col-md-3">
      <div class="sidebar">
        <div class="news-title-bar">📰 Hospital Updates</div>
        <div class="news-scroll">
          <?php foreach ($news_updates as $news): ?>
            <div class="news-entry">
              <strong class="d-block" style="font-size: 0.85rem;"><?= htmlspecialchars($news['title']) ?></strong>
              <small class="text-muted"><?= date('M d, Y', strtotime($news['date_posted'])) ?></small>
            </div>
          <?php endforeach; ?>
        </div>

        <div class="p-3 bg-light border-top">
          <?php if (!isset($_SESSION['user_id'])): ?>
            <h6 class="fw-bold small mb-3">Secure Login</h6>
            <form action="login.php" method="POST">
              <input type="text" name="username" class="form-control form-control-sm mb-2" placeholder="Username" required>
              <input type="password" name="password" class="form-control form-control-sm mb-2" placeholder="Password" required>
              <button class="btn btn-medical btn-sm w-100">Login</button>
            </form>
          <?php else: ?>
            <p class="small text-muted mb-1">Authenticated as:</p>
            <h6 class="fw-bold"><?= htmlspecialchars($_SESSION['username'] ?? 'Staff Member') ?></h6>
            <div class="mt-3">
              <a href="admin/dashboard.php" class="btn btn-dark btn-sm w-100 mb-2">Admin Dashboard</a>
              <a href="logout.php" class="btn btn-outline-danger btn-sm w-100">Logout</a>
            </div>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </div>
</div>

<?php if (!empty($birthday_list) && !isset($_SESSION['birthday_wished'])): ?>
  <div class="modal fade" id="birthdayModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content overflow-hidden">
        <div class="birthday-header">
          <div style="font-size: 3rem;">🎉</div>
          <h4 class="fw-bold">Happy Birthday!</h4>
        </div>
        <div class="modal-body p-4">
          <?php foreach ($birthday_list as $person): ?>
            <div class="d-flex justify-content-between align-items-center border-bottom py-2">
              <span class="fw-bold text-primary"><?= htmlspecialchars($person['name']) ?></span>
              <span class="badge bg-light text-dark"><?= htmlspecialchars($person['department']) ?></span>
            </div>
          <?php endforeach; ?>
          <div class="text-center mt-4">
            <button type="button" class="btn btn-dark px-5" data-bs-dismiss="modal">Close</button>
          </div>
        </div>
      </div>
    </div>
  </div>
  <script>
    window.addEventListener('load', () => {
      new bootstrap.Modal(document.getElementById('birthdayModal')).show();
    });
  </script>
  <?php $_SESSION['birthday_wished'] = true; ?>
<?php endif; ?>

<script src="assets/bootstrap.bundle.min.js"></script>
<?php include("includes/footer.php"); ?>
</body>
</html>