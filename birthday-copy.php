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
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <style>
    body {
      background: #f8f9fa;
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

    .header.no-bg {
      background: none;
      color: #333;
      box-shadow: none;
    }

    .footer {
      background: linear-gradient(45deg, #007bff, #00c6ff);
      color: white;
      padding: 20px 0;
      border-radius: 12px;
      font-size: 14px;
      margin-top: 40px;
      text-align: center;
    }

    .birthday-card {
      transition: transform 0.3s ease, box-shadow 0.3s ease;
      border-radius: 16px;
    }

    .birthday-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 8px 24px rgba(0, 0, 0, 0.1);
    }

    .animate-fade {
      animation: fadeInUp 0.6s ease-in-out both;
    }

    @keyframes fadeInUp {
      from {
        opacity: 0;
        transform: translateY(20px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    .alert-pill {
      border-radius: 50rem;
      display: inline-block;
      padding: 10px 20px;
    }

    .text-muted p {
      font-size: 15px;
    }
  </style>
</head>
<body>
<div class="container">

  <!-- Header -->
  <div class="header">
    <h1>🩺 The Insider - Medical Trust Hospital</h1>
    <p class="mb-0">Internal portal for hospital updates and management</p>
  </div>

  <!-- Menu Bar -->
  <?php include("includes/menu.php"); ?>

  <!-- Birthday Section -->
  <div class="header no-bg">
    <h4 class="display-6 fw-semibold">🎉 Happy Birthday Wishes!</h4>
    <p class="lead text-muted">Celebrating our amazing team members today 🎂</p>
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
          <div class="card text-center border-0 shadow-sm birthday-card animate-fade">
            <div class="card-body">
              <div class="mb-3">
                <i class="fas fa-birthday-cake fa-2x text-danger"></i>
              </div>
              <h5 class="card-title"><?= htmlspecialchars($emp['name']) ?></h5>
              <p class="card-text text-muted"><?= htmlspecialchars($emp['department']) ?></p>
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
  <div class="footer">
    &copy; <?= date('Y') ?> Medical Trust Hospital | Celebrating Our People
  </div>

</div>
</body>
</html>
