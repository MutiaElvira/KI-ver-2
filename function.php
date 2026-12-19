<?php
date_default_timezone_set('Asia/Jakarta');
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

function terlambat($tanggal_dateline, $tanggal_kembali)
{
    $selisih = (strtotime($tanggal_kembali) - strtotime($tanggal_dateline)) / 86400;
    return $selisih >= 1 ? floor($selisih) : 0;
}

function e($teks)
{
    return htmlspecialchars((string) $teks, ENT_QUOTES, 'UTF-8');
}

function rupiah($angka)
{
    return 'Rp ' . number_format((float) $angka, 0, ',', '.');
}

function db_connect()
{
    static $koneksi = null;
    if ($koneksi instanceof mysqli) {
        return $koneksi;
    }
    $koneksi = @new mysqli("127.0.0.1", "root", "", "db_perpusver2", 3307);
    if ($koneksi->connect_error) {
        die("Koneksi database gagal. Pastikan MySQL di XAMPP sudah berjalan.");
    }
    $koneksi->set_charset("utf8mb4");
    return $koneksi;
}

function start_secure_session()
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_set_cookie_params([
            'lifetime' => 0,
            'path' => '/',
            'httponly' => true,
            'samesite' => 'Lax'
        ]);
        session_start();
    }
}

function csrf_token()
{
    start_secure_session();
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_field()
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

function validate_csrf($rotate = false)
{
    start_secure_session();
    $submitted = (string) ($_POST['csrf_token'] ?? '');
    $session_token = (string) ($_SESSION['csrf_token'] ?? '');
    $valid = $session_token !== '' && $submitted !== '' && hash_equals($session_token, $submitted);
    if ($valid && $rotate) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $valid;
}

function current_user_id()
{
    return (int) ($_SESSION['admin'] ?? $_SESSION['petugas'] ?? $_SESSION['kepala'] ?? 0);
}

function current_user_level()
{
    if (!empty($_SESSION['admin'])) {
        return 'admin';
    }
    if (!empty($_SESSION['petugas'])) {
        return 'petugas';
    }
    if (!empty($_SESSION['kepala'])) {
        return 'kepala';
    }
    return 'guest';
}

function is_within_work_hours($level)
{
    if ($level !== 'petugas') {
        return true;
    }
    $jam = (int) date('G');
    return $jam >= 6 && $jam < 23; // Operasional petugas: 06:00 - 23:00 WIB
}

function ensure_a5_tables($koneksi)
{
    static $checked = false;
    if ($checked) {
        return;
    }
    $checked = true;

    $status_column = $koneksi->query("SHOW COLUMNS FROM tb_pengguna LIKE 'status'");
    if ($status_column->num_rows === 0) {
        $koneksi->query("ALTER TABLE tb_pengguna ADD COLUMN status enum('aktif','nonaktif') NOT NULL DEFAULT 'aktif'");
    }
    $level_col = $koneksi->query("SHOW COLUMNS FROM tb_pengguna LIKE 'level'")->fetch_assoc();
    if ($level_col && strpos($level_col['Type'], "'kepala'") === false) {
        $koneksi->query("ALTER TABLE tb_pengguna MODIFY COLUMN level enum('admin','petugas','kepala') NOT NULL");
    }
    $koneksi->query("
        CREATE TABLE IF NOT EXISTS tb_login_attempt (
            attempt_key varchar(64) NOT NULL PRIMARY KEY,
            account_id int DEFAULT NULL,
            username varchar(100) NOT NULL,
            ip_address varchar(45) NOT NULL,
            failed_attempt int NOT NULL DEFAULT 0,
            lock_until datetime DEFAULT NULL,
            last_attempt datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
    ");
    $koneksi->query("
        CREATE TABLE IF NOT EXISTS tb_audit_log (
            id bigint AUTO_INCREMENT PRIMARY KEY,
            user_id int DEFAULT NULL,
            user_level varchar(20) NOT NULL DEFAULT 'guest',
            action varchar(50) NOT NULL,
            description text,
            ip_address varchar(45) NOT NULL,
            user_agent varchar(255) NOT NULL DEFAULT '',
            url varchar(255) NOT NULL DEFAULT '',
            referrer varchar(255) NOT NULL DEFAULT '',
            status varchar(20) NOT NULL DEFAULT 'SUCCESS',
            created_at datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
    ");
}

function audit_log($action, $description, $status = 'SUCCESS', $koneksi = null)
{
    if ($koneksi === null) {
        $koneksi = db_connect();
    }
    start_secure_session();
    $user_id = current_user_id();
    $user_level = current_user_level();
    $ip_address = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
    $user_agent = substr((string) ($_SERVER['HTTP_USER_AGENT'] ?? ''), 0, 255);
    $url = substr((string) ($_SERVER['REQUEST_URI'] ?? ''), 0, 255);
    $referrer = substr((string) ($_SERVER['HTTP_REFERER'] ?? ''), 0, 255);
    $stmt = $koneksi->prepare("
        INSERT INTO tb_audit_log
            (user_id, user_level, action, description, ip_address, user_agent, url, referrer, status)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");
    $stmt->bind_param("issssssss", $user_id, $user_level, $action, $description, $ip_address, $user_agent, $url, $referrer, $status);
    $stmt->execute();
    $stmt->close();
}

function request_log()
{
    static $logged = false;
    if ($logged) {
        return;
    }
    $logged = true;

    $user_id = current_user_id();
    $user_level = current_user_level();
    $waktu = date('Y-m-d H:i:s');
    $ip_address = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
    $referrer = $_SERVER['HTTP_REFERER'] ?? '-';
    $url = $_SERVER['REQUEST_URI'] ?? '';
    $browser = $_SERVER['HTTP_USER_AGENT'] ?? '-';
    $baris = sprintf(
        "User ID: %d (%s) | Waktu: %s | IP Address: %s | Referrer: %s | URL: %s | Browser: %s%s",
        $user_id,
        $user_level,
        $waktu,
        str_replace(["\r", "\n"], ' ', $ip_address),
        str_replace(["\r", "\n"], ' ', $referrer),
        str_replace(["\r", "\n"], ' ', $url),
        str_replace(["\r", "\n"], ' ', $browser),
        PHP_EOL
    );
    @file_put_contents(__DIR__ . '/log.txt', $baris, FILE_APPEND | LOCK_EX);
}

function require_login()
{
    start_secure_session();
    $user_id = current_user_id();
    if (!$user_id) {
        request_log();
        header("Location: login.php");
        exit;
    }

    $koneksi = db_connect();
    $stmt = $koneksi->prepare("SELECT id, username, level, status FROM tb_pengguna WHERE id=? LIMIT 1");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $akun = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if (!$akun || ($akun['status'] ?? 'aktif') !== 'aktif') {
        audit_log('ACCESS_REVOKED', 'Sesi dihentikan karena akun dihapus atau dinonaktifkan (ID ' . $user_id . ')', 'DENIED', $koneksi);
        $_SESSION = [];
        session_destroy();
        header("Location: login.php");
        exit;
    }

    if (!is_within_work_hours($akun['level'])) {
        audit_log('WORK_HOURS_DENIED', 'Akses petugas di luar jam kerja (06:00-23:00 WIB)', 'DENIED', $koneksi);
        $_SESSION = [];
        session_destroy();
        include __DIR__ . '/waktukerja.php';
        exit;
    }

    if (!empty($_SESSION['screen_locked'])) {
        header("Location: lock.php");
        exit;
    }

    $idle_limit = 180; // Auto-lock setelah 3 menit (180 detik) tanpa aktivitas
    $inactive_seconds = time() - (int) ($_SESSION['last_activity'] ?? time());
    if ($inactive_seconds > $idle_limit) {
        $_SESSION['screen_locked'] = true;
        audit_log('AUTO_LOCK', 'Layar dikunci otomatis karena idle > ' . $idle_limit . ' detik', 'SUCCESS', $koneksi);
        header("Location: lock.php");
        exit;
    }
    $_SESSION['last_activity'] = time();
}

function simpan_foto($file)
{
    $ext = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/gif' => 'gif', 'image/webp' => 'webp'];
    if (empty($file['tmp_name']) || $file['error'] !== UPLOAD_ERR_OK || $file['size'] > 2 * 1024 * 1024) {
        return false;
    }
    $info = @getimagesize($file['tmp_name']);
    if (!$info || !isset($ext[$info['mime']])) {
        return false;
    }
    $nama = time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext[$info['mime']];
    return move_uploaded_file($file['tmp_name'], __DIR__ . '/img/' . $nama) ? $nama : false;
}
