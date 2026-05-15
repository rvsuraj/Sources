<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Software Access Request</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/animate.css@4.1.1/animate.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background-color: #f8f9fa;
      min-height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      padding: 20px;
    }
    .glass-card {
      background: #ffffff;
      border-radius: 20px;
      box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.2);
      border: 1px solid rgba(0, 0, 0, 0.1);
      max-width: 850px;
      width: 100%;
    }
    .glass-card .card-header {
      background: linear-gradient(to right, #007bff, #00c6ff);
      border-radius: 20px 20px 0 0;
      padding: 20px;
    }
    .glass-card .card-header h3 {
      margin: 0;
      font-weight: 600;
    }
    label {
      font-weight: 600;
    }
    .form-control, textarea {
      background-color: #f1f3f5;
      border: 1px solid #ced4da;
      border-radius: 10px;
    }
    .form-control:focus {
      box-shadow: 0 0 0 0.2rem rgba(0,123,255,.25);
      border-color: #80bdff;
    }
    .btn-submit {
      background: linear-gradient(to right, #28a745, #218838);
      border: none;
      transition: all 0.3s ease;
    }
    .btn-submit:hover {
      background: linear-gradient(to right, #218838, #28a745);
      transform: scale(1.05);
    }
  </style>
</head>
<body>

<div class="glass-card p-4 animate__animated animate__fadeInUp">
  <div class="card-header text-white text-center">
    <h3><i class="bi bi-shield-check me-2"></i> Software Access Request</h3>
  </div>
  <div class="card-body">
    <form action="submit_privilege_request.php" method="POST">
      <div class="row g-4">
        <div class="col-md-6">
          <label for="name" class="form-label"><i class="bi bi-person-fill"></i> Full Name <span class="text-danger">*</span></label>
          <input type="text" name="name" id="name" class="form-control" placeholder="John Doe" required>
        </div>
        <div class="col-md-6">
          <label for="employee_code" class="form-label"><i class="bi bi-hash"></i> Employee Code <span class="text-danger">*</span></label>
          <input type="text" name="employee_code" id="employee_code" class="form-control" placeholder="EMP123" required>
        </div>
        <div class="col-md-6">
          <label for="department" class="form-label"><i class="bi bi-building"></i> Department <span class="text-danger">*</span></label>
          <input type="text" name="department" id="department" class="form-control" placeholder="IT / HR / Finance" required>
        </div>
        <div class="col-md-6">
          <label for="email" class="form-label"><i class="bi bi-envelope-fill"></i> Email ID <span class="text-danger">*</span></label>
          <input type="email" name="email" id="email" class="form-control" placeholder="you@example.com" required>
        </div>
        <div class="col-md-6">
          <label for="software" class="form-label"><i class="bi bi-cpu"></i> Software Name <span class="text-danger">*</span></label>
          <input type="text" name="software" id="software" class="form-control" placeholder="e.g. HIS, SAP" required>
        </div>
        <div class="col-12">
          <label for="reason" class="form-label"><i class="bi bi-pencil-square"></i> Reason for Access <span class="text-danger">*</span></label>
          <textarea name="reason" id="reason" class="form-control" rows="3" placeholder="Describe your need..." required></textarea>
        </div>
      </div>
      <div class="mt-4 text-end">
        <button type="submit" class="btn btn-submit px-4 py-2 text-white shadow-sm">
          <i class="bi bi-send-check-fill me-1"></i> Submit Request
        </button>
      </div>
    </form>
  </div>
</div>

</body>
</html>
