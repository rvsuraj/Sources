<?php
session_start();
include("includes/config.php");

$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$year_filter = isset($_GET['year']) ? intval($_GET['year']) : 0;

// Fetch documents
$sql = "SELECT * FROM documents WHERE status='active'";
$params = [];

if (!empty($search)) {
    $sql .= " AND title LIKE ?";
    $params[] = "%$search%";
}
if (!empty($year_filter)) {
    $sql .= " AND YEAR(upload_date) = ?";
    $params[] = $year_filter;
}
$sql .= " ORDER BY upload_date DESC";
$stmt = $conn->prepare($sql);

if (!empty($params)) {
    $types = str_repeat('s', count(array_filter($params, 'is_string'))) .
             str_repeat('i', count(array_filter($params, 'is_int')));
    $stmt->bind_param($types, ...$params);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    $result = $conn->query($sql);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>The Insider - Documents</title>
    <link rel="stylesheet" href="assets/bootstrap.min.css">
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
        .footer {
            background: linear-gradient(45deg, #007bff, #00c6ff);
            color: white;
            padding: 20px 0;
            border-radius: 12px;
            font-size: 14px;
            margin-top: 40px;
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
                <h4 class="mb-4 text-primary">📄 Documents & Policies</h4>

                <form class="row g-3 mb-4" method="GET">
                    <div class="col-md-6">
                        <input type="text" name="search" class="form-control" placeholder="🔍 Search by title..." value="<?= htmlspecialchars($search) ?>">
                    </div>
                    <div class="col-md-4">
                        <select name="year" class="form-select">
                            <option value="">📅 Filter by Year</option>
                            <?php
                            $years = $conn->query("SELECT DISTINCT YEAR(upload_date) as year FROM documents WHERE status='active' ORDER BY year DESC");
                            while ($row = $years->fetch_assoc()) {
                                $selected = ($year_filter == $row['year']) ? 'selected' : '';
                                echo "<option value='{$row['year']}' $selected>{$row['year']}</option>";
                            }
                            ?>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn w-100 text-white" style="background: linear-gradient(45deg, #007bff, #00c6ff); border: none;">
                            🔍 Search
                        </button>
                    </div>
                </form>

                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle">
                        <thead class="table-primary text-center">
                            <tr>
                                <th>📌 Title</th>
                                <th>📁 File</th>
                                <th>👤 Uploaded By</th>
                                <th>🗓 Date</th>
                                <th>✔️ Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($result && $result->num_rows > 0): ?>
                                <?php while ($row = $result->fetch_assoc()): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($row['title']) ?></td>
                                        <td class="text-center">
                                            <a href="pdf_view_page.php?file=<?= urlencode($row['filename']) ?>" target="_blank">
                                                View Document
                                            </a>
                                        </td>
                                        <td><?= htmlspecialchars($row['uploaded_by']) ?></td>
                                        <td class="text-center"><?= date("d M Y", strtotime($row['upload_date'])) ?></td>
                                        <td class="text-center">
                                            <span class="badge bg-success">Active</span>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="5" class="text-center text-muted">
                                        No documents found.
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>

    <?php include("includes/footer.php"); ?>
</div>

<script src="assets/bootstrap.bundle.min.js"></script>
</body>
</html>
