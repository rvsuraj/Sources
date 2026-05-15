<?php
/* ==========================
   CONFIGURATION
========================== */
define('PDF_BASE_DIR', __DIR__ . '/admin/');
define('CACHE_DIR', __DIR__ . '/cache/pdf_images/');
define('DPI', 140);
define('QUALITY', 82);
define('MAX_PAGES', 200);

/* ==========================
   INPUT VALIDATION
========================== */
if (!isset($_GET['file'])) {
    http_response_code(400);
    exit('Invalid request');
}

$file = rawurldecode($_GET['file']);
$file = str_replace(['..','\\'], '', $file);

$pdfPath = realpath(PDF_BASE_DIR . $file);
if (!$pdfPath || !file_exists($pdfPath)) {
    http_response_code(404);
    exit('File not found');
}

/* ==========================
   CACHE HANDLING
========================== */
$cacheKey  = md5($pdfPath . filemtime($pdfPath));
$cachePath = CACHE_DIR . $cacheKey;

if (!is_dir($cachePath)) {
    mkdir($cachePath, 0755, true);
}

/* ==========================
   CONVERT PDF → JPG (ONCE)
========================== */
$images = glob($cachePath . '/*.jpg');

if (empty($images)) {
    $imagick = new Imagick();
    $imagick->setResolution(DPI, DPI);
    $imagick->readImage($pdfPath);

    $pageCount = min($imagick->getNumberImages(), MAX_PAGES);
    $i = 1;

    foreach ($imagick as $page) {
        if ($i > $pageCount) break;

        $page->setImageFormat('jpg');
        $page->setImageCompressionQuality(QUALITY);
        $page->stripImage();

        $pageFile = sprintf('%s/page_%03d.jpg', $cachePath, $i);
        $page->writeImage($pageFile);

        $i++;
    }

    $imagick->clear();
    $imagick->destroy();

    $images = glob($cachePath . '/*.jpg');
}

sort($images);

/* ==========================
   VIEWER RENDER
========================== */
$ip   = $_SERVER['REMOTE_ADDR'];
$date = date('d-M-Y H:i');
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Document Viewer</title>

<style>
body {
    margin: 0;
    background: #e5e5e5;
    font-family: Arial, sans-serif;
}

.page {
    position: relative;
    margin: 20px auto;
    max-width: 1000px;
    background: #fff;
    box-shadow: 0 2px 6px rgba(0,0,0,0.2);
}

.page img {
    width: 100%;
    display: block;
}

/* 🔥 Watermark */
.watermark {
    position: absolute;
    inset: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 30px;
    color: #000;
    opacity: 0.15;
    transform: rotate(-30deg);
    pointer-events: none;
    user-select: none;
    text-align: center;
    white-space: pre-line;
}
</style>
</head>

<body>

<?php foreach ($images as $img): ?>
<div class="page">
    <img loading="lazy" src="<?= str_replace(__DIR__, '', $img) ?>">
    <div class="watermark">
        CONFIDENTIAL – INTERNAL USE ONLY
        IP: <?= htmlspecialchars($ip) ?>

        <?= htmlspecialchars($date) ?>
    </div>
</div>
<?php endforeach; ?>

<script>
/* Best-effort deterrence */
document.addEventListener('contextmenu', e => e.preventDefault());
document.addEventListener('keydown', e => {
    if (e.ctrlKey && ['p','s','u'].includes(e.key.toLowerCase())) {
        e.preventDefault();
    }
});
</script>

</body>
</html>
