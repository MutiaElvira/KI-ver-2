<?php if (!defined('EPUSTAKA_APP')) { http_response_code(403); die('Akses langsung tidak diizinkan!'); } ?>
<?php
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
	http_response_code(405);
	exit('Metode tidak diizinkan');
}
$nis = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);
if ($nis === false) { include "404.php"; return; }

$cek = $koneksi->prepare("SELECT nama FROM tb_anggota WHERE nis=?");
$cek->bind_param("i", $nis);
$cek->execute();
$agt = $cek->get_result()->fetch_assoc();
$cek->close();

$stmt = $koneksi->prepare("DELETE FROM tb_anggota WHERE nis=?");
$stmt->bind_param("i", $nis);
$ok = $stmt->execute();
$stmt->close();

if ($ok) {
	audit_log('DELETE', 'Hapus anggota NIS ' . $nis . ($agt ? ' (' . $agt['nama'] . ')' : ''), 'SUCCESS', $koneksi);
	echo '<script type="text/javascript">alert("Data Berhasil Dihapus"); window.location.href="?page=anggota";</script>';
}
