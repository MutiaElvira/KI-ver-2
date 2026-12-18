<?php
require_once "function.php";
start_secure_session();
$error = "";
$user_id = (int) ($_SESSION['admin'] ?? $_SESSION['petugas'] ?? 0);
if (!$user_id) {
    header("Location: login.php");
    exit;
}
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $_SESSION['screen_locked'] = true;
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $password = $_POST['password'] ?? '';
    $koneksi = db_connect();
    $stmt = $koneksi->prepare("SELECT password FROM tb_pengguna WHERE id=?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    if ($row && password_verify($password, $row['password'])) {
        unset($_SESSION['screen_locked']);
        $_SESSION['last_activity'] = time();
        header("Location: index.php");
        exit;
    }
    $error = "Password salah.";
}
?>
<!doctype html>
<html lang="id"><head><meta charset="utf-8"><title>Lock Screen</title></head>
<body><h1>Layar Dikunci</h1><?php if ($error) echo "<p>".e($error)."</p>"; ?><form method="post"><label>Password akun</label><input type="password" name="password" required><button type="submit">Unlock</button></form></body></html>
