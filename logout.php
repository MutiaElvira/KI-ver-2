<?php
require_once "function.php";
start_secure_session();
request_log();
$koneksi = db_connect();
ensure_a5_tables($koneksi);
audit_log('LOGOUT', 'Pengguna logout', 'SUCCESS', $koneksi);
$_SESSION = [];
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000, $params["path"], $params["domain"], $params["secure"], $params["httponly"]);
}
session_destroy();
header("Location: login.php");
exit;
