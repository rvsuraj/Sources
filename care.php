<?php
session_start();
?>
<!DOCTYPE html>
<html>
<head>
  <title>CARE ‑ Centralized Assistance & Resource Environment</title>
  <link rel="stylesheet" href="assets/bootstrap.min.css">
  <link rel="stylesheet" href="css/style.css">
  <style>
    body {
      background-color: #f4f6f9;
      color: #333;
    }
    .main-box {
      background: #fff;
      padding: 25px;
      margin: 30px auto;
      border-radius: 8px;
      box-shadow: 0 3px 15px rgba(0,0,0,0.1);
      max-width: 800px;
    }
    .main-header {
      display: flex;
      align-items: center;
      margin-bottom: 20px;
    }
    .main-header img {
      width: 48px;
      margin-right: 15px;
    }
    .main-header h2 {
      margin: 0;
      font-weight: 600;
      font-size: 1.8rem;
    }
    p {
      font-size: 0.95rem;
      line-height: 1.6;
    }
    .btn-care-login {
      display: inline-block;
      margin-top: 25px;
      background-color: #007bff;
      color: #fff;
      font-weight: 500;
      padding: 10px 20px;
      border: none;
      border-radius: 5px;
      text-decoration: none;
      transition: background-color 0.3s ease;
    }
    .btn-care-login:hover {
      background-color: #0056b3;
      color: #fff;
    }
  </style>
</head>
<body>
<div class="container">
  <?php include("includes/header.php"); ?>
  <?php include("includes/menu.php"); ?>

  <div class="row">
    <div class="col-md-3 sidebar">
      <?php include("includes/sidebar-left.php"); ?>
    </div>

    <div class="col-md-9">
      <div class="p-4 rounded" style="background: #fefefe; box-shadow: 0 4px 12px rgba(0, 123, 255, 0.2);">
        <div class="main-box">
          <div class="main-header">
            <img src="images/care-icon.png" alt="CARE Icon">
            <h2>C.A.R.E — Centralized Assistance & Resource Environment</h2>
          </div>

          <p><strong>C.A.R.E</strong> is our internal IT‑support and incident‑reporting platform, designed to streamline how issues are submitted, managed, and resolved. It empowers employees to create and track tickets, while allowing IT teams to prioritize, assign, and escalate tasks efficiently.</p>

          <p><em>Key features:</em></p>
          <ul>
            <li>📝 Easy issue submission with timestamped tickets</li>     
            <li>📊 Automated escalation based on priority and SLA</li>
            <li>🔍 Tracking and history logs for full visibility</li>       
            <li>🔔 Real‑time status updates and notifications</li>
            <li>📚 Centralized knowledge base for self-service</li>
            <li>📈 SLA compliance monitoring and reporting</li>
          </ul>

          <p>This centralized system replaces ad-hoc email threads and ensures consistent response across all IT services, including hardware issues, software bugs, network requests, and user support.</p>  
             <a class="btn-care-login" href="http://192.9.200.225/ims/" target="_blank">🚀 C.A.R.E Login</a>
                 
        </div>
      </div>
    </div>
  </div>

  <?php include("includes/footer.php"); ?>
</div>
</body>
</html>
