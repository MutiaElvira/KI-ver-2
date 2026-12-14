<?php
// Hitung keterlambatan & denda di server; nilai dari URL tidak dipercaya
$id = (int) $_GET['id'];
$trx = $koneksi->query("select judul, tanggal_kembali from tb_transaksi where id=$id and status='Pinjam'")->fetch_assoc();

if ($trx) {
	$tarif = (int) $koneksi->query("select denda from tb_denda limit 1")->fetch_assoc()['denda'];
	$lambat = terlambat($trx['tanggal_kembali'], date('Y-m-d'));
	$denda = $lambat * $tarif;
	$judul = $koneksi->real_escape_string($trx['judul']);
	$koneksi->query("update tb_transaksi set status='Kembali', lambat='$lambat', denda='$denda' where id=$id");
	$koneksi->query("update tb_buku set jumlah_buku=(jumlah_buku + 1) where judul='$judul'");
}
?>
<script type="text/javascript">
alert(<?= json_encode($trx ? "Buku berhasil dikembalikan" . ($denda ? ". Denda: " . rupiah($denda) : "") : "Transaksi tidak ditemukan atau sudah diproses") ?>);
window.location.href="?page=transaksi_kembali";
</script>
