<?php
require_once "function.php";
start_secure_session();
request_log();

if (!empty($_SESSION['admin']) || !empty($_SESSION['petugas']) || !empty($_SESSION['kepala'])) {
    header("Location: " . (!empty($_SESSION['screen_locked']) ? "lock.php" : "index.php"));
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
    if (!validate_csrf()) {
        $error = "Permintaan login ditolak: token keamanan tidak valid.";
        audit_log('CSRF_DENIED', 'Percobaan login ditolak karena CSRF token tidak valid', 'DENIED', $koneksi);
    } else {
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
        $level = $data['level'];
        $log_stmt = $koneksi->prepare("
            INSERT INTO tb_audit_log
                (user_id, user_level, action, description, ip_address, user_agent, url, referrer, status)
            VALUES (?, ?, 'LOGIN_FAILED', ?, ?, ?, ?, ?, 'DENIED')
        ");
        $log_stmt->bind_param("issssss", $account_id, $level, $description, $ip_address, $user_agent, $request_uri, $referrer);
        $log_stmt->execute();
    }

    if ($error === "" && $data && password_verify($password, $data['password'])) {
        if (!is_within_work_hours($data['level'])) {
            $level = $data['level'];
            $description = "Login ditolak: di luar jam kerja petugas (06:00-23:00 WIB) untuk " . $username_input;
            $log_stmt = $koneksi->prepare("
                INSERT INTO tb_audit_log
                    (user_id, user_level, action, description, ip_address, user_agent, url, referrer, status)
                VALUES (?, ?, 'WORK_HOURS_DENIED', ?, ?, ?, ?, ?, 'DENIED')
            ");
            $log_stmt->bind_param("issssss", $account_id, $level, $description, $ip_address, $user_agent, $request_uri, $referrer);
            $log_stmt->execute();
            include __DIR__ . '/waktukerja.php';
            exit;
        }

        session_regenerate_id(true);
        $_SESSION['admin'] = null;
        $_SESSION['petugas'] = null;
        $_SESSION['kepala'] = null;
        $role_key = in_array($data['level'], ['admin', 'petugas', 'kepala'], true) ? $data['level'] : 'petugas';
        $_SESSION[$role_key] = (int) $data['id'];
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
        $guest_id = null;
        $log_stmt = $koneksi->prepare("
            INSERT INTO tb_audit_log
                (user_id, user_level, action, description, ip_address, user_agent, url, referrer, status)
            VALUES (?, 'guest', 'LOGIN_FAILED', ?, ?, ?, ?, ?, 'DENIED')
        ");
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
}

$jumlah_buku = (int) $koneksi->query("SELECT COUNT(*) FROM tb_buku")->fetch_row()[0];
$jumlah_anggota = (int) $koneksi->query("SELECT COUNT(*) FROM tb_anggota")->fetch_row()[0];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk · E-Pustaka</title>
    <link rel="icon" href="img/favicon.png">
    <link rel="stylesheet" href="bower_components/font-awesome/css/font-awesome.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,500;0,9..144,700;1,9..144,500&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap">
    <link rel="stylesheet" href="dist/css/epustaka.css">
</head>
<body class="login-page-ep">

<main class="login-shell">
    <section class="login-art" aria-hidden="true">
        <div class="brand"><i class="fa fa-bookmark"></i> E<em>-</em>Pustaka</div>
        <blockquote>
            “Buku adalah jendela dunia,<br>dan perpustakaan adalah <em>pintunya</em>.”
        </blockquote>
        <div class="shelf">
            <?php foreach ([['#c8553d', 78], ['#2f6f5e', 92], ['#e0b04f', 64], ['#1f2a2e', 86], ['#8a5a44', 72], ['#4f7a9a', 96], ['#c8553d', 58], ['#2f6f5e', 82], ['#e0b04f', 70]] as [$warna, $tinggi]): ?>
                <span style="background:<?= $warna ?>;height:<?= $tinggi ?>%"></span>
            <?php endforeach; ?>
        </div>
        <div class="login-stats">
            <div><strong><?= $jumlah_buku ?></strong><span>judul buku</span></div>
            <div><strong><?= $jumlah_anggota ?></strong><span>anggota</span></div>
        </div>
        <p class="school">SMP At Tin · Universitas Muhammadiyah Purwokerto</p>
    </section>

    <section class="login-form">
        <form method="post" autocomplete="on">
            <?= csrf_field() ?>
            <span class="eyebrow">Ruang Petugas</span>
            <h1>Selamat datang kembali</h1>
            <p class="muted">Masuk untuk mengelola koleksi dan sirkulasi perpustakaan.</p>

            <?php if ($error !== ""): ?>
                <div class="alert-ep" role="alert"><i class="fa fa-exclamation-circle"></i> <?= e($error) ?></div>
            <?php endif; ?>

            <label for="username">Username atau email</label>
            <div class="field">
                <i class="fa fa-user-o"></i>
                <input id="username" type="text" name="username" value="<?= e($username_input) ?>" placeholder="mis. admin" required autofocus>
            </div>

            <label for="password">Password</label>
            <div class="field">
                <i class="fa fa-lock"></i>
                <input id="password" type="password" name="password" placeholder="••••••••" required>
                <button type="button" class="toggle-pass" aria-label="Tampilkan password"
                        onclick="var p=document.getElementById('password');p.type=p.type==='password'?'text':'password';this.firstChild.className='fa '+(p.type==='password'?'fa-eye':'fa-eye-slash')"><i class="fa fa-eye"></i></button>
            </div>

            <button type="submit" class="btn-ep">Masuk <i class="fa fa-arrow-right"></i></button>
            <p class="hint">Hak akses (admin/petugas/kepala) dikenali otomatis dari akun Anda.</p>
        </form>
    </section>
</main>

</body>
</html>
