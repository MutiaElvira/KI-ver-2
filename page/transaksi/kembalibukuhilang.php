<?php
$id = (int) $_GET['id'];
$trx = $koneksi->query("select tanggal_kembali from tb_transaksi where id=$id and status='Pinjam'")->fetch_assoc();

if ($trx) {
	$tarif = (int) $koneksi->query("select denda from tb_denda limit 1")->fetch_assoc()['denda'];
	$lambat = terlambat($trx['tanggal_kembali'], date('Y-m-d'));
	$denda = $lambat * $tarif;
	$koneksi->query("update tb_transaksi set status='Hilang', lambat='$lambat', denda='$denda' where id=$id");
}
?>
<script type="text/javascript">
alert("Buku ditandai hilang");
window.location.href="?page=transaksi_hilang";
</script>
