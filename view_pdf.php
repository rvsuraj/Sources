<?php
ob_start();
session_start();

require_once __DIR__ . '/vendor/autoload.php';

use Mpdf\Mpdf;

/* =========================
   VALIDATION
========================= */
if (!isset($_GET['file']) || empty($_GET['file'])) {
    http_response_code(400);
    exit('File parameter missing');
}

/* =========================
   SANITIZE
========================= */
$file = rawurldecode($_GET['file']);
$file = str_replace(['../', '..\\'], '', $file);
$fileName = basename($file);

/* =========================
   PATH (admin/uploads)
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
   VERIFY PDF
========================= */
$finfo = finfo_open(FILEINFO_MIME_TYPE);
$mime  = finfo_file($finfo, $fullPath);
finfo_close($finfo);

if ($mime !== 'application/pdf') {
    http_response_code(415);
    exit('Invalid PDF file');
}

/* =========================
   USER INFO
========================= */
$user = $_SESSION['username'] ?? 'Authorized User';

/* =========================
   TRY MPDF (WITH FPDI)
========================= */
try {

    $mpdf = new Mpdf([
        'tempDir' => __DIR__ . '/tmp'
    ]);

    // 🔐 Restrict actions
    $mpdf->SetProtection([], null, 'OWNER_SECRET');

    // 💧 Watermark
    $mpdf->SetWatermarkText(
        "Controlled Copy | $user | " . date('d-m-Y H:i'),
        0.12
    );
    $mpdf->showWatermarkText = true;

    // Import PDF
    $pageCount = $mpdf->SetSourceFile($fullPath);

    for ($i = 1; $i <= $pageCount; $i++) {
        $tpl = $mpdf->ImportPage($i);
        $mpdf->AddPage();
        $mpdf->UseTemplate($tpl);
    }

    ob_end_clean();
    $mpdf->Output('', 'I');
    exit;

} catch (\Throwable $e) {

    /* =========================
       FALLBACK (IMPORTANT)
    ========================= */

    ob_end_clean();

    // Direct display if FPDI fails
    header("Content-Type: application/pdf");
    header("Content-Disposition: inline; filename=\"" . basename($fullPath) . "\"");

    // Security headers
    header("X-Frame-Options: SAMEORIGIN");
    header("X-Content-Type-Options: nosniff");

    readfile($fullPath);
    exit;
}