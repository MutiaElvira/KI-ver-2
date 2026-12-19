<?php if (!defined('EPUSTAKA_APP')) { http_response_code(403); die('Akses langsung tidak diizinkan!'); } ?>
<?php
// Hitung keterlambatan & denda di server; nilai dari URL tidak dipercaya
$id = (int) ($_GET['id'] ?? 0);
$stmt = $koneksi->prepare("SELECT judul, tanggal_kembali FROM tb_transaksi WHERE id=? AND status='Pinjam'");
$stmt->bind_param("i", $id);
$stmt->execute();
$trx = $stmt->get_result()->fetch_assoc();
$stmt->close();

$denda = 0;
if ($trx) {
	$tarif = (int) $koneksi->query("SELECT denda FROM tb_denda LIMIT 1")->fetch_assoc()['denda'];
	$lambat = terlambat($trx['tanggal_kembali'], date('Y-m-d'));
	$denda = $lambat * $tarif;
	$lambat_str = (string) $lambat;
	$denda_str = (string) $denda;

	$up_trx = $koneksi->prepare("UPDATE tb_transaksi SET status='Kembali', lambat=?, denda=? WHERE id=?");
	$up_trx->bind_param("ssi", $lambat_str, $denda_str, $id);
	$up_trx->execute();
	$up_trx->close();

	$up_buku = $koneksi->prepare("UPDATE tb_buku SET jumlah_buku=(jumlah_buku + 1) WHERE judul=?");
	$up_buku->bind_param("s", $trx['judul']);
	$up_buku->execute();
	$up_buku->close();

	audit_log('RETURN', 'Pengembalian buku transaksi ID ' . $id . ' (' . $trx['judul'] . '), denda Rp ' . $denda, 'SUCCESS', $koneksi);
}
?>
<script type="text/javascript">
alert(<?= json_encode($trx ? "Buku berhasil dikembalikan" . ($denda ? ". Denda: " . rupiah($denda) : "") : "Transaksi tidak ditemukan atau sudah diproses") ?>);
window.location.href="?page=transaksi_kembali";
</script>
