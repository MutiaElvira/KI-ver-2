<?php
require_once __DIR__ . "/function.php";
start_secure_session();
request_log();
http_response_code(404);
$target_url = current_user_id() > 0 ? 'index.php' : 'login.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 · Halaman Tidak Ditemukan</title>
    <link rel="icon" href="img/favicon.png">
    <style>
        body{margin:0;min-height:100vh;display:flex;align-items:center;justify-content:center;background:#f7f4ec;font-family:'Plus Jakarta Sans',sans-serif;color:#1f2a2e;padding:20px;}
        .err-box{background:#fff;border:1px solid #e6dfd0;border-radius:14px;padding:36px 32px;max-width:460px;width:100%;text-align:center;box-shadow:0 14px 35px rgba(31,42,46,.08);}
        .err-box img{max-width:160px;margin-bottom:14px;}
        h1{margin:0 0 8px;font-size:22px;color:#c8553d;}
        p{margin:0 0 20px;color:#5c666a;font-size:14px;line-height:1.6;}
        a.btn{display:inline-block;background:#1f2a2e;color:#fff;text-decoration:none;padding:10px 18px;border-radius:8px;font-size:14px;font-weight:600;}
    </style>
</head>
<body>
    <div class="err-box">
        <img src="img/404.png" alt="404">
        <h1>404 · Halaman Tidak Ditemukan</h1>
        <p>URL atau halaman yang Anda tuju tidak tersedia di sistem E-Pustaka.</p>
        <a class="btn" href="<?= e($target_url) ?>">Kembali ke Beranda</a>
    </div>
</body>
</html>
