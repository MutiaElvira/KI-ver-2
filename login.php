<?php
session_start();
$koneksi = new mysqli("localhost","root","","db_perpustakaan1");

if ($koneksi->connect_error) {
    die("Koneksi database gagal");
}

/* =========================
   LOGIN LIMIT (ANTI BRUTE FORCE)
   ========================= */
if (!isset($_SESSION['login_attempt'])) {
    $_SESSION['login_attempt'] = 0;
}
if (!isset($_SESSION['lock_time'])) {
    $_SESSION['lock_time'] = null;
}

$max_attempt = 3;
$lock_duration = 300; // 5 menit
$error = "";

// Cek apakah akun sedang terkunci
if ($_SESSION['lock_time'] && time() - $_SESSION['lock_time'] < $lock_duration) {
    $sisa = $lock_duration - (time() - $_SESSION['lock_time']);
    $error = "Login dikunci sementara. Coba lagi dalam ".ceil($sisa/60)." menit.";
}

/* =========================
   PROSES LOGIN
   ========================= */
if (isset($_POST['login']) && empty($error)) {

    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $level    = $_POST['level'];

    // VALIDASI KOSONG (BACKEND)
    if ($username === "" || $password === "" || $level === "") {
        $error = "Semua field wajib diisi.";
    } else {

        $stmt = $koneksi->prepare(
            "SELECT id, password, level FROM tb_pengguna WHERE username=?"
        );
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $data = $result->fetch_assoc();

            if (password_verify($password, $data['password']) && $level === $data['level']) {

                // RESET LOGIN LIMIT
                $_SESSION['login_attempt'] = 0;
                $_SESSION['lock_time'] = null;

                session_regenerate_id(true);
                $_SESSION['login'] = true;
                $_SESSION['id']    = $data['id'];
                $_SESSION['level'] = $data['level'];

                if ($level === 'admin') {
                    header("Location: index.php");
                } elseif ($level === 'petugas') {
                    header("Location: index2.php");
               
                }
                exit;

            } else {
                $_SESSION['login_attempt']++;
                $error = "Username, password, atau level salah.";
            }
        } else {
            $_SESSION['login_attempt']++;
            $error = "Akun tidak ditemukan.";
        }

        // KUNCI LOGIN JIKA GAGAL TERLALU BANYAK
        if ($_SESSION['login_attempt'] >= $max_attempt) {
            $_SESSION['lock_time'] = time();
            $error = "Terlalu banyak percobaan gagal. Login dikunci 5 menit.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login | Sistem Perpustakaan</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="bg-light">

<div class="container d-flex justify-content-center align-items-center vh-100">
    <div class="card shadow-lg p-4" style="width:400px;">
        <h4 class="text-center mb-4">Sistem Informasi Perpustakaan</h4>

        <form method="post" id="loginForm">

            <!-- USERNAME -->
            <div class="mb-3">
                <label class="form-label">Username</label>
                <input type="text" name="username" id="username" class="form-control" required>
            </div>

            <!-- PASSWORD -->
            <div class="mb-2">
                <label class="form-label">Kata Sandi</label>
                <div class="input-group">
                    <input type="password" name="password" id="password" class="form-control" required>
                    <span class="input-group-text bg-white">
                        <i class="bi bi-eye-slash" id="togglePassword" style="cursor:pointer"></i>
                    </span>
                </div>
            </div>

            <!-- LUPA PASSWORD -->
            <div class="text-start mb-3">
                <a href="lupa_password.php" class="text-decoration-none">Lupa kata sandi?</a>
            </div>

            <!-- LEVEL -->
            <div class="mb-3">
                <label class="form-label">Level</label>
                <select name="level" id="level" class="form-select" required>
                    <option value="">-- Pilih Level --</option>
                    <option value="admin">Administrator</option>
                    <option value="petugas">Petugas</option>
                </select>
            </div>

            <button type="submit" name="login" class="btn btn-primary w-100">
                Login
            </button>
        </form>
    </div>
</div>

<?php if (!empty($error)): ?>
<script>
Swal.fire({
    icon: 'error',
    title: 'Login Gagal',
    text: '<?= $error ?>'
});
</script>
<?php endif; ?>

<script>
// TOGGLE PASSWORD
const togglePassword = document.getElementById('togglePassword');
const passwordInput = document.getElementById('password');

togglePassword.addEventListener('click', function () {
    const type = passwordInput.type === 'password' ? 'text' : 'password';
    passwordInput.type = type;
    this.classList.toggle('bi-eye');
    this.classList.toggle('bi-eye-slash');
});

// VALIDASI KOSONG FRONTEND
document.getElementById("loginForm").addEventListener("submit", function(e){
    if (
        document.getElementById("username").value === "" ||
        document.getElementById("password").value === "" ||
        document.getElementById("level").value === ""
    ) {
        e.preventDefault();
        Swal.fire({
            icon: 'warning',
            title: 'Form Belum Lengkap',
            text: 'Semua field wajib diisi.'
        });
    }
});
</script>

</body>
</html>
