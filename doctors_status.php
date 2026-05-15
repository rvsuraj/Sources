<?php
session_start();
include("includes/config.php");

// Get selected date from user input or default to today
$selected_date = isset($_GET['date']) ? $_GET['date'] : date('Y-m-d');

// Build WHERE condition
$where_condition = " '$selected_date' BETWEEN l.start_date AND l.end_date AND l.status = 'active' ";

// Doctors on Leave
$leave_sql = "
    SELECT e.name, e.department 
    FROM employees e 
    JOIN leave_master l ON e.id = l.employee_id 
    WHERE $where_condition AND l.type = 'Leave'
";
$leave_result = $conn->query($leave_sql);
$leave_count = $leave_result ? $leave_result->num_rows : 0;

// Doctors on OT Duty
$ot_sql = "
    SELECT e.name, e.department 
    FROM employees e 
    JOIN leave_master l ON e.id = l.employee_id 
    WHERE $where_condition AND l.type = 'OT Duty'
";
$ot_result = $conn->query($ot_sql);
$ot_count = $ot_result ? $ot_result->num_rows : 0;
?>
<!DOCTYPE html>
<html>
<head>
    <title>Doctor Duty Status</title>
    <link rel="stylesheet" href="assets/bootstrap.min.css">
    <link rel="stylesheet" href="css/style.css">
    <style>
        body {
            background-color: #f9f9f9;
        }
        .badge-pill {
            font-size: 0.85rem;
        }
        .section-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 10px;
        }
        .content-box {
            background: #fff;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 25px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        .date-inline-form {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 10px;
            margin-bottom: 20px;
        }
        .date-inline-form input[type="date"] {
            height: 30px;
            font-size: 0.9rem;
            padding: 3px 8px;
        }
        .date-inline-form button {
            height: 30px;
            font-size: 0.8rem;
            padding: 3px 10px;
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

        <!-- Main Content -->
        <div class="col-md-9">
            <div class="content-box">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h4 class="text-primary">📄 Doctor's Leaves & Duty</h4>
                </div>

                <!-- Date Picker in 'Showing records for' -->
                <form class="date-inline-form" method="get">
                    <label for="date"><strong>Showing records for:</strong></label>
                    <input type="date" name="date" id="date" value="<?= htmlspecialchars($selected_date) ?>" required>
                    <button type="submit" class="btn btn-sm btn-primary">Go</button>
                </form>

                <!-- Leave Table -->
                <div class="mb-4">
                    <div class="section-heading">
                        <h5>👨‍⚕️ Doctors on <span class="text-danger">Leave</span></h5>
                        <span class="badge badge-danger badge-pill"><?= $leave_count ?></span>
                    </div>
                    <table class="table table-bordered table-striped">
                        <thead class="thead-light">
                            <tr><th>Name</th><th>Department</th></tr>
                        </thead>
                        <tbody>
                        <?php if ($leave_count > 0): ?>
                            <?php while($row = $leave_result->fetch_assoc()): ?>
                                <tr>
                                    <td><?= htmlspecialchars($row['name']) ?></td>
                                    <td><?= htmlspecialchars($row['department']) ?></td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr><td colspan="2" class="text-center text-muted">No doctors on leave.</td></tr>
                        <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <!-- OT Duty Table -->
                <div class="mt-4">
                    <div class="section-heading">
                        <h5>🏥 Doctors on <span class="text-success">OT Duty</span></h5>
                        <span class="badge badge-success badge-pill"><?= $ot_count ?></span>
                    </div>
                    <table class="table table-bordered table-striped">
                        <thead class="thead-light">
                            <tr><th>Name</th><th>Department</th></tr>
                        </thead>
                        <tbody>
                        <?php if ($ot_count > 0): ?>
                            <?php while($row = $ot_result->fetch_assoc()): ?>
                                <tr>
                                    <td><?= htmlspecialchars($row['name']) ?></td>
                                    <td><?= htmlspecialchars($row['department']) ?></td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr><td colspan="2" class="text-center text-muted">No doctors on OT Duty.</td></tr>
                        <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <?php include("includes/footer.php"); ?>
</div>
</body>
</html>
