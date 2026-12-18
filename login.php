<?php
require_once "function.php";
start_secure_session();
request_log();

if (!empty($_SESSION['admin']) || !empty($_SESSION['petugas'])) {
    if (!empty($_SESSION['screen_locked'])) {
        header("Location: lock.php");
    } else {
        header("Location: index.php");
    }
    exit;
}

$koneksi = db_connect();
ensure_a5_tables($koneksi);
$error = "";
$username_input = "";
$max_attempt = 3;
$lock_duration = 30;
$ip_address = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
$user_agent = $_SERVER['HTTP_USER_AGENT'] ?? '';
$request_uri = $_SERVER['REQUEST_URI'] ?? '';
$referrer = $_SERVER['HTTP_REFERER'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username_input = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = $koneksi->prepare("SELECT id, password, level, status FROM tb_pengguna WHERE username=? OR email=? LIMIT 1");
    $stmt->bind_param("ss", $username_input, $username_input);
    $stmt->execute();
    $data = $stmt->get_result()->fetch_assoc();
    $account_id = isset($data['id']) ? (int) $data['id'] : null;
    $attempt_identity = $account_id !== null ? (string) $account_id : strtolower($username_input);
    $attempt_key = hash('sha256', $attempt_identity . '|' . $ip_address);

    $attempt_stmt = $koneksi->prepare("SELECT failed_attempt, lock_until FROM tb_login_attempt WHERE attempt_key=?");
    $attempt_stmt->bind_param("s", $attempt_key);
    $attempt_stmt->execute();
    $attempt = $attempt_stmt->get_result()->fetch_assoc();
    if ($attempt && $attempt['lock_until']) {
        $lock_until = strtotime($attempt['lock_until']);
        if ($lock_until > time()) {
            $error = "Terlalu banyak percobaan. Coba lagi dalam " . ($lock_until - time()) . " detik.";
        } else {
            $attempt['failed_attempt'] = 0;
        }
    }

    if ($error === "" && $data && ($data['status'] ?? 'aktif') !== 'aktif') {
        $error = "Akun tidak aktif. Hubungi administrator.";
        $description = "Percobaan login akun nonaktif: " . $username_input;
        $log_stmt = $koneksi->prepare("
            INSERT INTO tb_audit_log
                (user_id, user_level, action, description, ip_address, user_agent, url, referrer, status)
            VALUES (?, ?, 'LOGIN_FAILED', ?, ?, ?, ?, ?, 'DENIED')
        ");
        $level = $data['level'];
        $log_stmt->bind_param("issssss", $account_id, $level, $description, $ip_address, $user_agent, $request_uri, $referrer);
        $log_stmt->execute();
    }

    if ($error === "" && $data && password_verify($password, $data['password'])) {
        session_regenerate_id(true);
        $_SESSION['admin'] = null;
        $_SESSION['petugas'] = null;
        $_SESSION[$data['level'] === 'admin' ? 'admin' : 'petugas'] = (int) $data['id'];
        $_SESSION['last_activity'] = time();

        $level = $data['level'];
        $description = "Login berhasil";
        $log_stmt = $koneksi->prepare("
            INSERT INTO tb_audit_log
                (user_id, user_level, action, description, ip_address, user_agent, url, referrer, status)
            VALUES (?, ?, 'LOGIN', ?, ?, ?, ?, ?, 'SUCCESS')
        ");
        $log_stmt->bind_param("issssss", $account_id, $level, $description, $ip_address, $user_agent, $request_uri, $referrer);
        $log_stmt->execute();

        $delete_attempt = $koneksi->prepare("DELETE FROM tb_login_attempt WHERE attempt_key=?");
        $delete_attempt->bind_param("s", $attempt_key);
        $delete_attempt->execute();
        header("Location: index.php");
        exit;
    }

    if ($error === "") {
        $failed_attempt = (int) ($attempt['failed_attempt'] ?? 0) + 1;
        $lock_until = null;
        if ($failed_attempt >= $max_attempt) {
            $lock_until = date('Y-m-d H:i:s', time() + $lock_duration);
            $error = "Terlalu banyak percobaan. Login dikunci 30 detik.";
        } else {
            $error = "Username atau password salah. Sisa percobaan: " . ($max_attempt - $failed_attempt) . ".";
        }

        $description = "Percobaan login gagal: " . $username_input;
        $log_stmt = $koneksi->prepare("
            INSERT INTO tb_audit_log
                (user_id, user_level, action, description, ip_address, user_agent, url, referrer, status)
            VALUES (?, 'guest', 'LOGIN_FAILED', ?, ?, ?, ?, ?, 'DENIED')
        ");
        $guest_id = null;
        $log_stmt->bind_param("isssss", $guest_id, $description, $ip_address, $user_agent, $request_uri, $referrer);
        $log_stmt->execute();

        $save_attempt = $koneksi->prepare("
            INSERT INTO tb_login_attempt
                (attempt_key, account_id, username, ip_address, failed_attempt, lock_until, last_attempt)
            VALUES (?, ?, ?, ?, ?, ?, NOW())
            ON DUPLICATE KEY UPDATE
                account_id=VALUES(account_id),
                username=VALUES(username),
                ip_address=VALUES(ip_address),
                failed_attempt=VALUES(failed_attempt),
                lock_until=VALUES(lock_until),
                last_attempt=NOW()
        ");
        $save_attempt->bind_param("sissis", $attempt_key, $account_id, $username_input, $ip_address, $failed_attempt, $lock_until);
        $save_attempt->execute();
    }
}

$jumlah_buku = (int) $koneksi->query("SELECT COUNT(*) FROM tb_buku")->fetch_row()[0];
$jumlah_anggota = (int) $koneksi->query("SELECT COUNT(*) FROM tb_anggota")->fetch_row()[0];
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Masuk · E-Pustaka</title>
<link rel="stylesheet" href="dist/css/epustaka.css"></head>
<body>
<main><h1>Masuk E-Pustaka</h1>
<?php if ($error !== ""): ?><p role="alert"><?= e($error) ?></p><?php endif; ?>
<form method="post"><label>Username atau email</label><input type="text" name="username" value="<?= e($username_input) ?>" required>
<label>Password</label><input type="password" name="password" required><button type="submit">Masuk</button></form>
<p>Total buku: <?= $jumlah_buku ?> | Total anggota: <?= $jumlah_anggota ?></p></main>
</body></html>
