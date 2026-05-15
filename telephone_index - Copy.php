<?php
session_start();
include("includes/config.php");

// Fetch upcoming birthdays
$birthday_sql = "SELECT name, date_of_birth FROM employees WHERE MONTH(date_of_birth) = MONTH(CURDATE()) AND DAY(date_of_birth) >= DAY(CURDATE()) ORDER BY DAY(date_of_birth) LIMIT 5"; 
$birthday_result = mysqli_query($conn, $birthday_sql);
$birthday_list = mysqli_fetch_all($birthday_result, MYSQLI_ASSOC);

// Fetch documents
$docs_sql = "SELECT * FROM documents WHERE status = 'active' ORDER BY upload_date DESC LIMIT 2";
$docs_result = mysqli_query($conn, $docs_sql);


// Fetch telephone index records
$query = "SELECT * FROM telephone_index";
$result = mysqli_query($conn, $query);

// Store records in an array
$records = [];
while ($row = mysqli_fetch_assoc($result)) {
    $records[] = $row;
}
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
?>



<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <title>The Insider - Medical Trust Hospital</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="css/style.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> 📞Telephone Directory</title>

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
    <!-- Poppins Font -->
    <link rel="stylesheet" href="../assets/css/poppins.css">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="../assets/css/font-awesome.min.css">

    <style>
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




        body {
            background-color: #f4f8fc;
            font-family: 'Poppins', sans-serif;
            font-size: 15px;
            margin: 0;
            padding: 0;
        }

        .container-box {
            max-width: 1100px;
            margin: 50px auto;
            background-color: #ffffff;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }

        .page-title {
            text-align: center;
            font-size: 26px;
            font-weight: 600;
            color: #007bff;
            margin-bottom: 30px;
        }

        .search-bar {
            width: 100%;
            padding: 12px;
            font-size: 15px;
            border: 2px solid #007bff;
            border-radius: 10px;
            margin-bottom: 30px;
        }

        .table-container {
            overflow-x: auto;
        }

        .table {
            width: 100%;
            border-collapse: collapse;
            font-size: 15px;
        }

        .table th {
    background: linear-gradient(45deg, #007bff, #00c6ff);
    color: white;
    text-align: center;
    padding: 14px;
    font-weight: 600;
    font-size: 14px;
}

        .table td {
            padding: 14px;
            text-align: center;
            background-color: #fdfdfd;
            border-bottom: 1px solid #e0e0e0;
            font-size: 14px;
        }

        .table-hover tbody tr:hover {
            background-color: #e9f3ff;
        }

        @media (max-width: 768px) {
            .page-title {
                font-size: 22px;
            }

            .search-bar {
                font-size: 14px;
            }

            .table th, .table td {
                font-size: 14px;
                padding: 10px;
            }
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

<div class="row">
    <!-- Left Sidebar -->
    <div class="col-md-3">
      <div class="sidebar">
        
        
        <?php include("includes/sidebar-left.php"); ?>
      </div>
    </div>



<div class="col-md-9">
    <div class="container mb-4">
     
<h4 class="mb-4 text-primary">📞Telephone Directory </h4>
        <!-- Search Input -->
        <input type="text" class="form-control search-bar" id="searchInput" placeholder="Search by name, designation, or phone number...">

        <!-- Telephone Directory Table -->
        <div class="table-container">
            <table class="table table-bordered table-hover">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Designation</th>
                        <th>Telephone</th>
                        <th>Mobile</th>
                        <th>Extension</th>
                    </tr>
                </thead>
                <tbody id="tableBody">
                    <?php foreach ($records as $record): ?>
                        <tr>
                            <td><?= htmlspecialchars($record['name']) ?></td>
                            <td><?= htmlspecialchars($record['designation']) ?></td>
                            <td><?= htmlspecialchars($record['telephone']) ?></td>
                            <td><?= htmlspecialchars($record['mobile']) ?></td>
                            <td><?= htmlspecialchars($record['extension']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Scripts -->
    <script src="../assets/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        // Live search filter
        $(document).ready(function() {
            $("#searchInput").on("keyup", function() {
                var value = $(this).val().toLowerCase();
                $("#tableBody tr").filter(function() {
                    $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1);
                });
            });
        });
    </script>

</div> <!-- container inside main content -->
        </div> <!-- col-md-9 -->

    </div> <!-- row -->
</div> <!-- container-fluid -->

<!-- Footer -->
<div class="container">
  <div class="footer text-center">
    &copy; <?= date('Y') ?> Medical Trust Hospital | Powered by IT Department
  </div>
</div>
</div>

</body>
</html>
