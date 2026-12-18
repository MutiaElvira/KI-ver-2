<?php
require_once "function.php";
start_secure_session();
$user_id = (int) ($_SESSION['admin'] ?? $_SESSION['petugas'] ?? 0);
if (!$user_id) {
    header("Location: login.php");
    exit;
}
$message = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $password = $_POST['password'] ?? '';
    if (strlen($password) < 8) {
        $message = "Password minimal 8 karakter.";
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
?>
<!doctype html>
<html lang="id"><head><meta charset="utf-8"><title>Ganti Password</title></head>
<body><h1>Ganti Password</h1><?php if ($message) echo "<p>".e($message)."</p>"; ?><form method="post"><label>Password baru</label><input type="password" name="password" minlength="8" required><button type="submit">Simpan</button></form></body></html>
