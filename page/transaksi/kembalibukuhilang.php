<?php if (!defined('EPUSTAKA_APP')) { http_response_code(403); die('Akses langsung tidak diizinkan!'); } ?>
<?php
$id = (int) ($_GET['id'] ?? 0);
$stmt = $koneksi->prepare("SELECT tanggal_kembali FROM tb_transaksi WHERE id=? AND status='Pinjam'");
$stmt->bind_param("i", $id);
$stmt->execute();
$trx = $stmt->get_result()->fetch_assoc();
$stmt->close();

if ($trx) {
	$tarif = (int) $koneksi->query("SELECT denda FROM tb_denda LIMIT 1")->fetch_assoc()['denda'];
	$lambat = terlambat($trx['tanggal_kembali'], date('Y-m-d'));
	$denda = $lambat * $tarif;
	$lambat_str = (string) $lambat;
	$denda_str = (string) $denda;

	$up = $koneksi->prepare("UPDATE tb_transaksi SET status='Hilang', lambat=?, denda=? WHERE id=?");
	$up->bind_param("ssi", $lambat_str, $denda_str, $id);
	$up->execute();
	$up->close();

	audit_log('LOST_BOOK', 'Buku ditandai hilang pada transaksi ID ' . $id . ' (denda: Rp ' . $denda . ')', 'SUCCESS', $koneksi);
}
?>
<script type="text/javascript">
alert("Buku ditandai hilang");
window.location.href="?page=transaksi_hilang";
</script>
