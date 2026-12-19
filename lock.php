<?php
require_once "function.php";
start_secure_session();
request_log();

$error = "";
$user_id = current_user_id();
if (!$user_id) {
    header("Location: login.php");
    exit;
}

$koneksi = db_connect();
$u_stmt = $koneksi->prepare("SELECT nama, username, level, password FROM tb_pengguna WHERE id=?");
$u_stmt->bind_param("i", $user_id);
$u_stmt->execute();
$row = $u_stmt->get_result()->fetch_assoc();
$u_stmt->close();

if (!$row) {
    session_destroy();
    header("Location: login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    if (empty($_SESSION['screen_locked'])) {
        audit_log('LOCK_SCREEN', 'Pengguna mengunci layar secara manual', 'SUCCESS', $koneksi);
    }
    $_SESSION['screen_locked'] = true;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!validate_csrf()) {
        audit_log('CSRF_DENIED', 'Percobaan membuka kunci ditolak karena CSRF token tidak valid', 'DENIED', $koneksi);
        $error = "Permintaan ditolak: token keamanan tidak valid.";
    } else {
    $password = $_POST['password'] ?? '';
    if (password_verify($password, $row['password'])) {
        unset($_SESSION['screen_locked']);
        $_SESSION['last_activity'] = time();
        audit_log('UNLOCK_SCREEN', 'Layar berhasil dibuka kembali', 'SUCCESS', $koneksi);
        header("Location: index.php");
        exit;
    }
    audit_log('UNLOCK_FAILED', 'Gagal membuka kunci layar: password salah', 'DENIED', $koneksi);
    $error = "Password salah.";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Layar Dikunci · E-Pustaka</title>
    <link rel="icon" href="img/favicon.png">
    <link rel="stylesheet" href="bower_components/font-awesome/css/font-awesome.min.css">
    <link rel="stylesheet" href="dist/css/epustaka.css">
    <style>
        body.lock-bg{min-height:100vh;display:flex;align-items:center;justify-content:center;background:#1f2a2e;font-family:'Plus Jakarta Sans',sans-serif;margin:0;padding:20px;}
        .lock-card{background:#fff;border-radius:14px;padding:34px 30px;max-width:400px;width:100%;text-align:center;box-shadow:0 20px 50px rgba(0,0,0,.35);}
        .lock-icon{width:64px;height:64px;border-radius:50%;background:#fdf1ee;color:#c8553d;display:inline-flex;align-items:center;justify-content:center;font-size:28px;margin-bottom:14px;}
        .lock-card h1{margin:0 0 6px;font-size:22px;color:#1f2a2e;}
        .lock-card .meta{color:#6c757d;font-size:13px;margin-bottom:20px;}
        .lock-card input{width:100%;padding:11px 14px;border:1px solid #d9d2c3;border-radius:8px;box-sizing:border-box;margin-bottom:12px;font-size:14px;}
        .lock-card button{width:100%;padding:11px;border:0;border-radius:8px;background:#c8553d;color:#fff;font-weight:600;font-size:14px;cursor:pointer;}
        .lock-card .err{background:#fdecea;color:#b42318;padding:9px 12px;border-radius:8px;font-size:13px;margin-bottom:12px;}
        .lock-card .alt{display:inline-block;margin-top:14px;font-size:13px;color:#6c757d;text-decoration:none;}
    </style>
</head>
<body class="lock-bg">
    <div class="lock-card">
        <div class="lock-icon"><i class="fa fa-lock"></i></div>
        <h1>Layar Dikunci</h1>
        <p class="meta"><strong><?= e($row['nama']) ?></strong> (@<?= e($row['username']) ?> · <?= e(ucfirst($row['level'])) ?>)</p>
        <?php if ($error): ?>
            <div class="err"><i class="fa fa-exclamation-circle"></i> <?= e($error) ?></div>
        <?php endif; ?>
        <form method="post">
            <?= csrf_field() ?>
            <input type="password" name="password" placeholder="Masukkan password untuk membuka" required autofocus>
            <button type="submit"><i class="fa fa-unlock"></i> Buka Kunci</button>
        </form>
        <a class="alt" href="logout.php">Bukan <?= e($row['nama']) ?>? Keluar</a>
    </div>
</body>
</html>
