<?php
// Set target URL for the IE-only CARE application
$url = "http://192.9.140.240";

// Windows command to open Internet Explorer
$command = 'start iexplore.exe "' . $url . '"';

// Only run shell command on Windows
if (strtoupper(substr(PHP_OS, 0, 3)) === 'WIN') {
    shell_exec($command);
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Launching PACS Application</title>
    <link rel="stylesheet" href="assets/bootstrap.min.css">
    <style>
        body {
            background-color: #f4f6f9;
            font-family: 'Segoe UI', sans-serif;
            padding-top: 100px;
        }
        .msg-box {
            max-width: 600px;
            margin: auto;
            padding: 30px;
            background: white;
            border-radius: 8px;
            text-align: center;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        .msg-box h3 {
            color: #007bff;
            margin-bottom: 15px;
        }
        .msg-box p {
            color: #555;
        }
    </style>
</head>
<body>
    <div class="msg-box">
        <h3>🚀 Launching PACS Application in Internet Explorer...</h3>
        <p>If it doesn't open automatically, please ensure that Internet Explorer is installed and not disabled on your system.</p>
        <p><strong>CARE URL:</strong> <a href="<?= $url ?>" target="_blank"><?= $url ?></a></p>
    </div>
</body>
</html>
