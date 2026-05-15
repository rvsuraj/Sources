<?php
include("includes/config.php");

// Get today's birthday employees
$query = "SELECT name, department, date_of_birth FROM employees 
          WHERE DAY(date_of_birth) = DAY(CURDATE()) AND MONTH(date_of_birth) = MONTH(CURDATE())";
$result = mysqli_query($conn, $query);
$birthdays = mysqli_fetch_all($result, MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>🎈 Happy Birthdays</title>
  <link href="assets/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="assets/all.min.css">
  <style>
    body {
      background: #f0f4f8;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      overflow-x: hidden;
    }

    .hero-section {
      background: url('assets/image/birthday_banner.jpg') no-repeat center center/cover;
      padding: 80px 30px;
      color: white;
      text-align: center;
      position: relative;
      border-radius: 15px;
      margin-bottom: 40px;
      overflow: hidden;
      animation: fadeInDown 1s ease;
    }

    .hero-section::before {
      content: "";
      position: absolute;
      top: 0; left: 0;
      width: 100%; height: 100%;
      background: rgba(0, 0, 0, 0.5);
      z-index: 0;
    }

    .hero-section h1, .hero-section p {
      position: relative;
      z-index: 1;
    }

    .birthday-card {
      border: none;
      border-radius: 16px;
      transition: transform 0.3s ease, box-shadow 0.3s ease;
      background: linear-gradient(135deg, #fdfbfb 0%, #ebedee 100%);
      box-shadow: 0 4px 12px rgba(0,0,0,0.08);
      animation: floatCard 3s ease-in-out infinite alternate;
    }

    .birthday-card:hover {
      transform: translateY(-6px) scale(1.03);
      box-shadow: 0 10px 24px rgba(0,0,0,0.12);
    }

    .animate-fade {
      animation: fadeInUp 0.6s ease both;
    }

    @keyframes fadeInUp {
      from { opacity: 0; transform: translateY(20px); }
      to { opacity: 1; transform: translateY(0); }
    }

    @keyframes fadeInDown {
      from { opacity: 0; transform: translateY(-20px); }
      to { opacity: 1; transform: translateY(0); }
    }

    @keyframes floatCard {
      0% { transform: translateY(0); }
      100% { transform: translateY(-10px); }
    }

    .alert-pill {
      border-radius: 50rem;
      padding: 12px 24px;
      font-weight: 500;
      background: #fff3cd;
      border: 1px solid #ffeeba;
      display: inline-block;
      animation: fadeInUp 1s ease both;
    }

    .footer {
      background: #007bff;
      color: white;
      padding: 20px 0;
      text-align: center;
      margin-top: 50px;
      border-radius: 12px;
      font-size: 14px;
    }

    .birthday-icon {
      font-size: 2.2rem;
      color: #dc3545;
      margin-bottom: 10px;
    }

    .balloons {
      position: fixed;
      top: 100%;
      left: 0;
      width: 100%;
      height: 100%;
      z-index: 0;
      pointer-events: none;
      overflow: hidden;
    }

    .balloon {
      position: absolute;
      bottom: -150px;
      width: 40px;
      height: 60px;
      background-color: #ff4d6d;
      border-radius: 50% 50% 50% 50% / 60% 60% 40% 40%;
      animation: flyUp 10s linear infinite;
    }

    .balloon::after {
      content: '';
      position: absolute;
      left: 50%;
      top: 60px;
      width: 2px;
      height: 40px;
      background-color: #555;
      transform: translateX(-50%);
    }

    @keyframes flyUp {
      0% { transform: translateY(0) scale(1); opacity: 0.9; }
      100% { transform: translateY(-120vh) scale(1.1); opacity: 0; }
    }

    .balloon:nth-child(1) { left: 10%; animation-delay: 0s; background-color: #ffc107; }
    .balloon:nth-child(2) { left: 25%; animation-delay: 2s; background-color: #17a2b8; }
    .balloon:nth-child(3) { left: 40%; animation-delay: 4s; background-color: #dc3545; }
    .balloon:nth-child(4) { left: 60%; animation-delay: 1s; background-color: #28a745; }
    .balloon:nth-child(5) { left: 75%; animation-delay: 3s; background-color: #6f42c1; }
    .balloon:nth-child(6) { left: 90%; animation-delay: 5s; background-color: #fd7e14; }
  </style>
</head>
<body>

<!-- Balloons -->
<div class="balloons">
  <div class="balloon"></div>
  <div class="balloon"></div>
  <div class="balloon"></div>
  <div class="balloon"></div>
  <div class="balloon"></div>
  <div class="balloon"></div>
</div>

<!-- Confetti Animation -->
<canvas id="confetti-canvas" style="position:fixed; top:0; left:0; width:100%; height:100%; pointer-events:none; z-index:0;"></canvas>

<div class="container position-relative" style="z-index: 1;">

  <!-- Hero -->
  <div class="hero-section">
    <h1 class="display-4 fw-bold">🎉 Happy Birthday to Our Heroes!</h1>
    <p class="lead">Medical Trust Hospital celebrates your special day 🎂</p>
  </div>

  <!-- Menu -->
  <?php include("includes/menu.php"); ?>

  <div class="text-center mb-4">
    <h4 class="fw-semibold">🎈 Team Birthday Board</h4>
    <p class="text-muted">Celebrating our amazing team members today</p>
  </div>

  <?php if (!empty($birthdays)): ?>
    <div class="text-center mb-4">
      <div class="alert alert-warning alert-pill">
        Wishing you all the joy and success in the world! 🥳
      </div>
    </div>

    <div class="row justify-content-center">
      <?php foreach ($birthdays as $emp): ?>
        <div class="col-md-4 col-lg-3 mb-4">
          <div class="card text-center birthday-card animate-fade">
            <div class="card-body py-4">
              <div class="birthday-icon">🎂</div>
              <h5 class="fw-semibold mb-1"><?= htmlspecialchars($emp['name']) ?></h5>
              <p class="text-muted small mb-0"><?= htmlspecialchars($emp['department']) ?></p>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  <?php else: ?>
    <div class="text-center mt-5">
      <h4 class="text-muted">No birthdays today 🎈</h4>
      <p class="text-secondary">Come back tomorrow for more celebration!</p>
    </div>
  <?php endif; ?>

  <!-- Footer -->
  <?php include("includes/footer.php"); ?>

  <script src="assets/bootstrap.bundle.min.js"></script>
  <script src="assets/confetti.browser.min.js"></script>
  <script>
    const canvas = document.getElementById('confetti-canvas');
    const myConfetti = confetti.create(canvas, { resize: true });

    setTimeout(() => {
      myConfetti({
        particleCount: 150,
        spread: 120,
        origin: { y: 0.6 }
      });
    }, 500);
  </script>
</div>

</body>
</html>
