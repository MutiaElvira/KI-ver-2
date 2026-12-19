<?php
http_response_code(403);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>403 · Di Luar Jam Kerja</title>
    <link rel="icon" href="img/favicon.png">
    <style>
        body{margin:0;min-height:100vh;display:flex;align-items:center;justify-content:center;background:#1f2a2e;font-family:'Plus Jakarta Sans',sans-serif;color:#fff;padding:20px;}
        .box{background:#fff;color:#1f2a2e;border-radius:14px;padding:36px 32px;max-width:460px;width:100%;text-align:center;box-shadow:0 20px 50px rgba(0,0,0,.35);}
        .code{font-size:52px;font-weight:800;color:#c8553d;line-height:1;margin-bottom:8px;}
        h1{margin:0 0 10px;font-size:21px;color:#b42318;}
        p{margin:0 0 18px;color:#4a5559;font-size:14px;line-height:1.6;}
        a.btn{display:inline-block;background:#1f2a2e;color:#fff;text-decoration:none;padding:10px 18px;border-radius:8px;font-size:14px;font-weight:600;}
    </style>
</head>
<body>
    <div class="box">
        <div class="code">403</div>
        <h1>Tidak Boleh Mengakses di Luar Jam Kerja</h1>
        <p>Akses untuk role <strong>Petugas</strong> hanya diperbolehkan pada jam operasional <strong>06:00 s.d. 23:00 WIB</strong>.<br>Waktu server saat ini: <strong><?= date('H:i:s') ?> WIB</strong>.</p>
        <a class="btn" href="login.php">Kembali ke Halaman Login</a>
    </div>
</body>
</html>
