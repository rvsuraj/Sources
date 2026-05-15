<?php
session_start();
include("includes/config.php");

$search = $_GET['search'] ?? '';
$year_filter = $_GET['year'] ?? '';
$type = $_GET['type'] ?? '';

// Category labels
$categoryLabels = [
    'Manuals' => '📕 Manuals & SOPs',
    'Policies' => '📘 Policies & Procedure',
    'Risk' => '⚠ Risk Assessment & Emergency management',
    'Drug' => '💊 Drug Formulary & Emergency high Risk & LASA Drug List',
    'Committees' => '👥 Committees'
];

// Build query
$sql = "SELECT * FROM documents WHERE status='active'";
$params = [];
$types = "";

// Category filter
if (!empty($type)) {
    $sql .= " AND category = ?";
    $params[] = $type;
    $types .= "s";
}

// Search filter
if (!empty($search)) {
    $sql .= " AND title LIKE ?";
    $params[] = "%$search%";
    $types .= "s";
}

// Year filter
if (!empty($year_filter)) {
    $sql .= " AND YEAR(upload_date) = ?";
    $params[] = $year_filter;
    $types .= "i";
}

$sql .= " ORDER BY upload_date DESC";

$stmt = $conn->prepare($sql);

if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    $result = $conn->query($sql);
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Documents</title>
<link rel="stylesheet" href="assets/bootstrap.min.css">

<style>
body {
    background: #f5f8fa;
}

.category-btn {
    margin: 5px;
    border-radius: 20px;
}

.category-btn.active {
    background: #007bff;
    color: #fff;
}

.card-box {
    background: #fff;
    border-radius: 12px;
    padding: 20px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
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

<div class="card-box">

<h4 class="text-primary mb-3">
<?= $categoryLabels[$type] ?? '📚 Documents & Policies' ?>
</h4>

<!-- CATEGORY BUTTONS -->
<div class="mb-3">

<a href="documents.php" class="btn btn-outline-secondary category-btn <?= empty($type)?'active':'' ?>">
All
</a>

<?php foreach ($categoryLabels as $key => $label): ?>
<a href="documents.php?type=<?= $key ?>" 
   class="btn btn-outline-primary category-btn <?= ($type==$key)?'active':'' ?>">
   <?= $label ?>
</a>
<?php endforeach; ?>

</div>

<!-- SEARCH + FILTER -->
<form class="row g-2 mb-4">

<input type="hidden" name="type" value="<?= htmlspecialchars($type) ?>">

<div class="col-md-5">
<input type="text" name="search" class="form-control" 
       placeholder="🔍 Search document..." 
       value="<?= htmlspecialchars($search) ?>">
</div>

<div class="col-md-4">
<select name="year" class="form-select">
<option value="">📅 Filter by Year</option>

<?php
$years = $conn->query("SELECT DISTINCT YEAR(upload_date) as year FROM documents ORDER BY year DESC");
while ($row = $years->fetch_assoc()):
?>
<option value="<?= $row['year'] ?>" <?= ($year_filter==$row['year'])?'selected':'' ?>>
<?= $row['year'] ?>
</option>
<?php endwhile; ?>

</select>
</div>

<div class="col-md-3">
<button class="btn btn-primary w-100">Search</button>
</div>

</form>

<!-- TABLE -->
<div class="table-responsive">

<table class="table table-bordered table-hover align-middle">

<thead class="table-primary text-center">
<tr>
<th>📌 Title</th>
<th>📂 Category</th>
<th>📁 File</th>
<th>👤 Uploaded By</th>
<th>🗓 Date</th>
</tr>
</thead>

<tbody>

<?php if ($result && $result->num_rows > 0): ?>

<?php while ($row = $result->fetch_assoc()): ?>

<tr>

<td><?= htmlspecialchars($row['title']) ?></td>

<td class="text-center">
<span class="badge bg-info">
<?= $categoryLabels[$row['category']] ?? 'General' ?>
</span>
</td>

<td class="text-center">
<a href="pdf_view_page.php?file=<?= urlencode($row['filename']) ?>" target="_blank">
📄 View
</a>
</td>

<td><?= htmlspecialchars($row['uploaded_by']) ?></td>

<td class="text-center">
<?= date("d M Y", strtotime($row['upload_date'])) ?>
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

</body>
</html>