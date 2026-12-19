<?php
require_once "function.php";
start_secure_session();
request_log();
$user_id = current_user_id();
if (!$user_id) {
    header("Location: login.php");
    exit;
}
$message = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!validate_csrf()) {
        $koneksi = db_connect();
        audit_log('CSRF_DENIED', 'Percobaan ganti password ditolak karena CSRF token tidak valid', 'DENIED', $koneksi);
        $message = "Permintaan ditolak: token keamanan tidak valid.";
    } else {
    $password = $_POST['password'] ?? '';
    $huruf_besar = preg_match('@[A-Z]@', $password);
    $angka = preg_match('@[0-9]@', $password);
    $simbol = preg_match('@[^\w]@', $password);
    if (strlen($password) < 8 || !$huruf_besar || !$angka || !$simbol) {
        $message = "Password minimal 8 karakter dengan huruf besar, angka, dan simbol.";
    } else {
        $koneksi = db_connect();
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $koneksi->prepare("UPDATE tb_pengguna SET password=? WHERE id=?");
        $stmt->bind_param("si", $hash, $user_id);
        $stmt->execute();
        audit_log('CHANGE_PASSWORD', 'Pengguna mengganti password', 'SUCCESS', $koneksi);
        unset($_SESSION['force_password_change']);
        header("Location: index.php");
        exit;
    }
    }
}
?>
<!doctype html>
<html lang="id"><head><meta charset="utf-8"><title>Ganti Password</title></head>
<body><h1>Ganti Password</h1><?php if ($message) echo "<p>".e($message)."</p>"; ?><form method="post"><?= csrf_field() ?><label>Password baru</label><input type="password" name="password" minlength="8" required><button type="submit">Simpan</button></form></body></html>
