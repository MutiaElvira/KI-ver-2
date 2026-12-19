<?php
require_once __DIR__ . "/function.php";
start_secure_session();
request_log();
http_response_code(403);

$is_logged_in = current_user_id() > 0;
$level = current_user_level();
$target_url = $is_logged_in ? 'index.php' : 'login.php';
$label_tujuan = $is_logged_in ? 'Dashboard ' . ucfirst($level) : 'Halaman Login';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>403 · Akses Ditolak</title>
    <link rel="icon" href="img/favicon.png">
    <style>
        body{margin:0;min-height:100vh;display:flex;align-items:center;justify-content:center;background:#f7f4ec;font-family:'Plus Jakarta Sans',sans-serif;color:#1f2a2e;padding:20px;}
        .err-box{background:#fff;border:1px solid #e6dfd0;border-radius:14px;padding:36px 32px;max-width:460px;width:100%;text-align:center;box-shadow:0 14px 35px rgba(31,42,46,.08);}
        .err-code{font-size:56px;font-weight:800;color:#c8553d;line-height:1;margin-bottom:8px;}
        h1{margin:0 0 10px;font-size:22px;}
        p{margin:0 0 16px;color:#5c666a;font-size:14px;line-height:1.6;}
        .countdown{display:inline-block;background:#fdf1ee;color:#b42318;padding:8px 14px;border-radius:8px;font-size:13px;font-weight:600;margin-bottom:18px;}
        a.btn{display:inline-block;background:#1f2a2e;color:#fff;text-decoration:none;padding:10px 18px;border-radius:8px;font-size:14px;font-weight:600;}
    </style>
</head>
<body>
    <div class="err-box">
        <div class="err-code">403</div>
        <h1>Akses Ditolak (Forbidden)</h1>
        <p>Anda tidak diperbolehkan mengakses halaman atau direktori ini.</p>
        <div class="countdown">Halaman akan dialihkan ke <?= e($label_tujuan) ?> dalam <span id="detik">5</span> detik</div><br>
        <a class="btn" href="<?= e($target_url) ?>">Kembali ke <?= e($label_tujuan) ?></a>
    </div>
    <script>
        var sisa = 5;
        var el = document.getElementById('detik');
        var timer = setInterval(function () {
            sisa--;
            if (sisa <= 0) {
                clearInterval(timer);
                window.location.href = <?= json_encode($target_url) ?>;
            } else {
                el.textContent = sisa;
            }
        }, 1000);
    </script>
</body>
</html>
