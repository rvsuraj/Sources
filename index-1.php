<?php
session_start();
include("includes/config.php");

// Fetch slider images
$slider_sql = "SELECT * FROM sliders ORDER BY uploaded_at DESC";
$slider_result = mysqli_query($conn, $slider_sql);
$slider_images = mysqli_fetch_all($slider_result, MYSQLI_ASSOC);

// Fetch active documents
$docs_sql = "SELECT * FROM documents WHERE status = 'active' ORDER BY upload_date DESC LIMIT 2";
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
  <title>The Insider - Medical Trust Hospital</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="css/style.css">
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
      max-height: 300px;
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

    .birthday-modal .modal-content {
      background: radial-gradient(circle, #fffbe6, #fff0c2);
      border-radius: 20px;
      overflow: hidden;
      position: relative;
      animation: fadeInUp 1s ease;
    }
    @keyframes fadeInUp {
      from { opacity: 0; transform: translateY(50px); }
      to { opacity: 1; transform: translateY(0); }
    }
    .confetti {
      position: absolute;
      width: 100%;
      height: 100%;
      pointer-events: none;
      z-index: 0;
      background: url('https://cdn.jsdelivr.net/gh/amitmerchant1990/confetti-js/confetti.gif') repeat;
      opacity: 0.15;
    }
    .birthday-icon {
      font-size: 4rem;
      animation: bounce 1s infinite alternate;
    }
    @keyframes bounce {
      from { transform: translateY(0); }
      to { transform: translateY(-10px); }
    }
  </style>
</head>
<body>

<div class="container">
  <!-- Header -->
    <?php include("includes/header.php"); ?>

  <!-- Menu -->
  <?php include("includes/menu.php"); ?>

  <div class="row">
    <!-- Left Sidebar -->
    <div class="col-md-3">
      <div class="sidebar">
        <a href="birthday.php" class="btn btn-sm w-100 mb-3 text-white" style="background: linear-gradient(45deg, #28a745, #218838); font-weight: bold; font-size: 16px; border: none;">
          🎂 Celebrate Your Birthday!
        </a>
        <?php include("includes/sidebar-left.php"); ?>
      </div>
    </div>

    <!-- Main Content -->
    <div class="col-md-6">
      <!-- Slider -->
      <div class="slider-container mb-4">
        <?php if (count($slider_images) > 1): ?>
          <div id="carouselExampleCaptions" class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-inner">
              <?php foreach ($slider_images as $index => $slide): ?>
                <div class="carousel-item <?= $index == 0 ? 'active' : '' ?>">
                  <img src="images/slider/<?= htmlspecialchars($slide['image']) ?>" class="d-block w-100" alt="Slide">
                </div>
              <?php endforeach; ?>
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="prev">
              <span class="carousel-control-prev-icon"></span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="next">
              <span class="carousel-control-next-icon"></span>
            </button>
          </div>
        <?php elseif (count($slider_images) == 1): ?>
          <img src="images/slider/<?= htmlspecialchars($slider_images[0]['image']) ?>" class="d-block w-100" alt="Single Image">
        <?php else: ?>
          <p>No slider images available.</p>
        <?php endif; ?>
      </div>

     <!-- Documents & Policies (Newspaper Style) -->
<div class="content-area" style="font-family: Georgia, serif;">
  <div class="row">
    <!-- Circulars -->
    <div class="col-md-6 mb-4">
      <div class="card shadow-sm border h-100" style="background-color: #fcfcfc; border-left: 5px solid #007bff;">
        <div class="card-body">
          <h4 class="card-title border-bottom pb-2 mb-3 text-dark">📄 Circulars</h4>
          <p class="text-muted" style="font-size: 0.95rem;">Latest internal circulars about schedules and announcements.</p>
          <a href="circular.php" class="btn btn-sm text-white" style="background: linear-gradient(45deg, #007bff, #00c6ff); border-radius: 20px;">View Circulars</a>
        </div>
      </div>
    </div>

    <!-- Documents & Policies -->
    <div class="col-md-6 mb-4">
      <div class="card shadow-sm border h-100" style="background-color: #fcfcfc; border-left: 5px solid #20c997;">
        <div class="card-body">
          <h4 class="card-title border-bottom pb-2 mb-3 text-dark">📚 Documents & Policies</h4>

          <?php if (mysqli_num_rows($docs_result) > 0): ?>
            <ul class="list-unstyled" style="font-size: 0.95rem;">
              <?php while ($doc = mysqli_fetch_assoc($docs_result)): ?>
                <li class="mb-3 pb-2 border-bottom">
                  <strong><?= htmlspecialchars($doc['title']) ?></strong><br>
                  <small class="text-muted">🗓 <?= date("F j, Y", strtotime($doc['upload_date'])) ?></small>
                </li>
              <?php endwhile; ?>
            </ul>
            <a href="documents.php" class="btn btn-sm text-white mt-2" style="background: linear-gradient(45deg, #007bff, #00c6ff); border-radius: 20px;">View Documents</a>
          <?php else: ?>
            <p class="text-muted">No documents found.</p>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </div>
</div>


  <!-- Right Sidebar -->
    <div class="col-md-3">
      <div class="sidebar">
        <h5 class="mb-3">📰 News & Updates</h5>
        <div class="news-scroll <?= count($news_updates) > 1 ? '' : 'stopped' ?>">
          <div class="inner">
            <?php foreach ($news_updates as $news): ?>
              <div class="mb-3">
                <strong><?= htmlspecialchars($news['title']) ?></strong><br>
                <small><?= date('F j, Y', strtotime($news['date_posted'])) ?></small>
                <p><?= nl2br(htmlspecialchars($news['content'])) ?></p>
              </div>
            <?php endforeach; ?>
          </div>
        </div>
        <hr>
        <?php if (!isset($_SESSION['user_id'])): ?>
          <h5>🔐 Admin Login</h5>
          <form action="login.php" method="POST">
            <input type="text" name="username" class="form-control mb-2" placeholder="Username" required>
            <input type="password" name="password" class="form-control mb-2" placeholder="Password" required>
            <button type="submit" class="btn btn-primary w-100">Login</button>
          </form>
        <?php else: ?>
          <h5>👋 Welcome, <?= htmlspecialchars($_SESSION['username']) ?></h5>
          <a href="admin/dashboard.php" class="btn btn-success btn-sm w-100 mb-2">Go to Dashboard</a>
          <a href="logout.php" class="btn btn-danger btn-sm w-100">Logout</a>
        <?php endif; ?>
      </div>
    </div>
  </div>
      
 

<!-- 🎉 Birthday Modal -->
<?php if (!empty($birthday_list) && !isset($_SESSION['birthday_wished'])): ?>
  <?php $_SESSION['birthday_wished'] = true; ?>
  <div class="modal fade birthday-modal" id="birthdayModal" tabindex="-1" aria-labelledby="birthdayModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content text-center position-relative">
        <div class="confetti"></div>
        <div class="modal-header bg-success text-white">
          <h5 class="modal-title w-100">🎉 Happy Birthday Wishes!</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <div class="birthday-icon mb-3">🎂</div>
          <h4>Wishing a very Happy Birthday to:</h4>
          <ul class="list-unstyled fs-5">
            <?php foreach ($birthday_list as $person): ?>
              <li>🎉 <strong><?= htmlspecialchars($person['name']) ?></strong></li>
            <?php endforeach; ?>
          </ul>
          <p class="mt-3">May your year be filled with joy, health, and success! 🎁</p>
        </div>
        <div class="modal-footer justify-content-center">
          <button type="button" class="btn btn-secondary px-4" data-bs-dismiss="modal">Close</button>
        </div>
      </div>
    </div>
  </div>
  <script>
    window.addEventListener('load', () => {
      const birthdayModal = new bootstrap.Modal(document.getElementById('birthdayModal'));
      birthdayModal.show();
    });
  </script>
<?php endif; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
 <!-- Footer -->
  <?php include("includes/footer.php"); ?>
</body>
</html>
