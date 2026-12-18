<?php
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
    $koneksi = new mysqli("127.0.0.1", "root", "", "db_perpustakaan", 3307);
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

function ensure_a5_tables($koneksi)
{
    $status_column = $koneksi->query("SHOW COLUMNS FROM tb_pengguna LIKE 'status'");
    if ($status_column->num_rows === 0) {
        $koneksi->query("ALTER TABLE tb_pengguna ADD COLUMN status enum('aktif','nonaktif') NOT NULL DEFAULT 'aktif'");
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
    $user_id = (int) ($_SESSION['admin'] ?? $_SESSION['petugas'] ?? 0);
    $user_level = !empty($_SESSION['admin']) ? 'admin' : (!empty($_SESSION['petugas']) ? 'petugas' : 'guest');
    $ip_address = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
    $user_agent = $_SERVER['HTTP_USER_AGENT'] ?? '';
    $url = $_SERVER['REQUEST_URI'] ?? '';
    $referrer = $_SERVER['HTTP_REFERER'] ?? '';
    $stmt = $koneksi->prepare("
        INSERT INTO tb_audit_log
            (user_id, user_level, action, description, ip_address, user_agent, url, referrer, status)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");
    $stmt->bind_param("issssssss", $user_id, $user_level, $action, $description, $ip_address, $user_agent, $url, $referrer, $status);
    $stmt->execute();
}

function request_log()
{
    $user_id = (int) ($_SESSION['admin'] ?? $_SESSION['petugas'] ?? 0);
    $waktu = date('Y-m-d H:i:s');
    $ip_address = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
    $referrer = $_SERVER['HTTP_REFERER'] ?? '-';
    $url = $_SERVER['REQUEST_URI'] ?? '';
    $browser = $_SERVER['HTTP_USER_AGENT'] ?? '';
    $baris = sprintf(
        "User ID: %d | Waktu: %s | IP Address: %s | Referrer: %s | URL: %s | Browser: %s%s",
        $user_id,
        $waktu,
        $ip_address,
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
    $user_id = $_SESSION['admin'] ?? $_SESSION['petugas'] ?? null;
    if (!$user_id) {
        header("Location: login.php");
        exit;
    }
    if (!empty($_SESSION['screen_locked'])) {
        header("Location: lock.php");
        exit;
    }
    $inactive_seconds = time() - (int) ($_SESSION['last_activity'] ?? 0);
    if ($inactive_seconds > 900) {
        $_SESSION['screen_locked'] = true;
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
