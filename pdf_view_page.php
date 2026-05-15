<?php
session_start();

if (!isset($_GET['file'])) {
    die("Invalid file");
}

$file = $_GET['file'];

$ip   = $_SERVER['REMOTE_ADDR'] ?? 'N/A';
$user = $_SESSION['username'] ?? 'Guest';
$date = date('d-m-Y H:i');
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Secure Viewer</title>

<style>
body {
    margin: 0;
    font-family: Arial;
    background: #f4f6f8;
}

/* Header */
.top-bar {
    background: #1f2937;
    color: #fff;
    padding: 10px;
    font-size: 13px;
    display: flex;
    justify-content: space-between;
}

/* Watermark */
.watermark {
    position: fixed;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    font-size: 40px;
    color: rgba(0,0,0,0.08);
    pointer-events: none;
    z-index: 9999;
}

/* iframe */
iframe {
    width: 100%;
    height: calc(100vh - 42px);
    border: none;
}
</style>

<script>
// Disable right click
document.addEventListener("contextmenu", e => e.preventDefault());

// Block shortcuts
document.addEventListener("keydown", function(e) {
    if (
        (e.ctrlKey && ['p','s','u','c'].includes(e.key.toLowerCase())) ||
        (e.metaKey && ['p','s'].includes(e.key.toLowerCase()))
    ) {
        e.preventDefault();
    }
});

// Disable print
window.print = function() {
    alert("Printing disabled");
};

// Block F12 (basic)
document.onkeydown = function(e) {
    if (e.keyCode == 123) return false;
};
</script>

</head>

<body>

<div class="top-bar">
<span>🔒 CONTROLLED COPY – INTERNAL USE ONLY</span>
<span>
User: <?= htmlspecialchars($user) ?> |
IP: <?= htmlspecialchars($ip) ?> |
<?= $date ?>
</span>
</div>

<div class="watermark">
<?= htmlspecialchars($user) ?> | <?= $ip ?>
</div>

<iframe
src="view_pdf.php?file=<?= urlencode($file) ?>#toolbar=0&navpanes=0&scrollbar=0&view=FitH">
</iframe>

</body>
</html>