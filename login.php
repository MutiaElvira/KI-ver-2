<?php
session_start();

if (!empty($_SESSION['admin']) || !empty($_SESSION['petugas'])) {
    header("location:index.php");
    exit;
}

$koneksi = new mysqli("localhost", "root", "", "db_perpustakaan");
if ($koneksi->connect_error) {
    die("Koneksi database gagal. Pastikan MySQL di XAMPP sudah berjalan.");
}

// shortcut: batas percobaan disimpan di session, bisa direset dengan hapus cookie. Upgrade: simpan per IP/akun di database.
$max_attempt = 5;
$lock_duration = 30; // detik
$error = "";
$username_input = "";
$_SESSION['login_attempt'] = $_SESSION['login_attempt'] ?? 0;

if (isset($_SESSION['lock_time'])) {
    $sisa_waktu = $lock_duration - (time() - $_SESSION['lock_time']);
    if ($sisa_waktu > 0) {
        $error = "Terlalu banyak percobaan. Coba lagi dalam $sisa_waktu detik.";
    } else {
        unset($_SESSION['lock_time']);
        $_SESSION['login_attempt'] = 0;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $error === "") {
    $username_input = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = $koneksi->prepare("SELECT id, password, level FROM tb_pengguna WHERE username=? OR email=? LIMIT 1");
    $stmt->bind_param("ss", $username_input, $username_input);
    $stmt->execute();
    $data = $stmt->get_result()->fetch_assoc();

    if ($data && password_verify($password, $data['password'])) {
        session_regenerate_id(true);
        $_SESSION['login_attempt'] = 0;
        $_SESSION[$data['level'] === 'admin' ? 'admin' : 'petugas'] = $data['id'];
        header("location:index.php");
        exit;
    }

    // Pesan sama untuk akun tak dikenal & password salah, agar username tidak bisa ditebak
    $_SESSION['login_attempt']++;
    $sisa = $max_attempt - $_SESSION['login_attempt'];
    $error = "Username atau password salah. Sisa percobaan: $sisa.";
    if ($sisa <= 0) {
        $_SESSION['lock_time'] = time();
        $error = "Terlalu banyak percobaan. Login dikunci $lock_duration detik.";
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
            <span class="eyebrow">Ruang Petugas</span>
            <h1>Selamat datang kembali</h1>
            <p class="muted">Masuk untuk mengelola koleksi dan sirkulasi perpustakaan.</p>

            <?php if ($error !== ""): ?>
                <div class="alert-ep" role="alert"><i class="fa fa-exclamation-circle"></i> <?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <label for="username">Username atau email</label>
            <div class="field">
                <i class="fa fa-user-o"></i>
                <input id="username" type="text" name="username" value="<?= htmlspecialchars($username_input) ?>" placeholder="mis. admin" required autofocus>
            </div>

            <label for="password">Password</label>
            <div class="field">
                <i class="fa fa-lock"></i>
                <input id="password" type="password" name="password" placeholder="••••••••" required>
                <button type="button" class="toggle-pass" aria-label="Tampilkan password"
                        onclick="var p=document.getElementById('password');p.type=p.type==='password'?'text':'password';this.firstChild.className='fa '+(p.type==='password'?'fa-eye':'fa-eye-slash')"><i class="fa fa-eye"></i></button>
            </div>

            <button type="submit" class="btn-ep">Masuk <i class="fa fa-arrow-right"></i></button>
            <p class="hint">Hak akses (admin/petugas) dikenali otomatis dari akun Anda.</p>
        </form>
    </section>
</main>

</body>
</html>
