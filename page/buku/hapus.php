<?php if (!defined('EPUSTAKA_APP')) { http_response_code(403); die('Akses langsung tidak diizinkan!'); } ?>
<?php
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
	http_response_code(405);
	exit('Metode tidak diizinkan');
}
$id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);
if ($id === false) { include "404.php"; return; }

$cek = $koneksi->prepare("SELECT judul FROM tb_buku WHERE id=?");
$cek->bind_param("i", $id);
$cek->execute();
$buku = $cek->get_result()->fetch_assoc();
$cek->close();

$stmt = $koneksi->prepare("DELETE FROM tb_buku WHERE id=?");
$stmt->bind_param("i", $id);
$ok = $stmt->execute();
$stmt->close();

if ($ok) {
	audit_log('DELETE', 'Hapus buku ID ' . $id . ($buku ? ' (' . $buku['judul'] . ')' : ''), 'SUCCESS', $koneksi);
	echo '<script type="text/javascript">alert("Data Berhasil Dihapus"); window.location.href="?page=buku";</script>';
}
