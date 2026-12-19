<?php if (!defined('EPUSTAKA_APP')) { http_response_code(403); die('Akses langsung tidak diizinkan!'); } ?>
<?php
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
	http_response_code(405);
	exit('Metode tidak diizinkan');
}
$id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);
if ($id === false || $id === (int) $user_id) {
	audit_log('DELETE_DENIED', 'Percobaan hapus pengguna tidak valid atau hapus akun sendiri (ID ' . (int) $id . ')', 'DENIED', $koneksi);
	echo '<script>alert("Tidak dapat menghapus akun yang sedang aktif digunakan."); window.location.href="?page=pengguna";</script>';
	return;
}

$cek = $koneksi->prepare("SELECT username, level FROM tb_pengguna WHERE id=?");
$cek->bind_param("i", $id);
$cek->execute();
$target = $cek->get_result()->fetch_assoc();
$cek->close();

$stmt = $koneksi->prepare("DELETE FROM tb_pengguna WHERE id=?");
$stmt->bind_param("i", $id);
$ok = $stmt->execute();
$stmt->close();

if ($ok) {
	audit_log('DELETE', 'Hapus akun pengguna ID ' . $id . ($target ? ' (@' . $target['username'] . ', ' . $target['level'] . ')' : ''), 'SUCCESS', $koneksi);
	echo '<script>alert("Data Berhasil Dihapus"); window.location.href="?page=pengguna";</script>';
}
