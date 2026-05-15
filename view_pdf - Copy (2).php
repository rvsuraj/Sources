<?php
ob_start();                 // 🔴 CRITICAL
session_start();

require_once __DIR__ . '/vendor/autoload.php';

use Mpdf\Mpdf;

/* =========================
   Validate request
========================= */
if (!isset($_GET['file']) || empty($_GET['file'])) {
    http_response_code(400);
    exit('File parameter missing');
}

/* =========================
   Sanitize input
========================= */
$file = rawurldecode($_GET['file']);
$file = str_replace(['../', '..\\'], '', $file);
$fileName = basename($file);

/* =========================
   Build path (/admin/uploads)
========================= */
$uploadsDir = realpath(__DIR__ . '/admin/uploads');
$fullPath   = realpath($uploadsDir . '/' . $fileName);

if ($uploadsDir === false || $fullPath === false || strpos($fullPath, $uploadsDir) !== 0) {
    http_response_code(403);
    exit('Access denied');
}

if (!file_exists($fullPath) || filesize($fullPath) === 0) {
    http_response_code(404);
    exit('File not found or empty');
}

/* =========================
   Verify PDF MIME
========================= */
$finfo = finfo_open(FILEINFO_MIME_TYPE);
$mime  = finfo_file($finfo, $fullPath);
finfo_close($finfo);

if ($mime !== 'application/pdf') {
    http_response_code(415);
    exit('Invalid PDF file');
}

/* =========================
   Create mPDF
========================= */
$mpdf = new Mpdf([
    'tempDir' => __DIR__ . '/tmp'
]);

// 🔐 Disable print & download
$mpdf->SetProtection([], null, 'OWNER_SECRET');

// 💧 Watermark
$user = $_SESSION['username'] ?? 'Authorized User';
$mpdf->SetWatermarkText(
    "Controlled copy - Internal USE only | $user | " . date('d-m-Y H:i'),
    0.12
);
$mpdf->showWatermarkText = true;

/* =========================
   Import PDF via FPDI
========================= */
$pageCount = $mpdf->SetSourceFile($fullPath);

for ($i = 1; $i <= $pageCount; $i++) {
    $tpl = $mpdf->ImportPage($i);
    $mpdf->AddPage();
    $mpdf->UseTemplate($tpl);
}

/* =========================
   Stream PDF
========================= */
ob_end_clean();        // 🔴 CRITICAL
$mpdf->Output('', 'I');
exit;
