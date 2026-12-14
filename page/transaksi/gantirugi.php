<?php
$id = (int) $_GET['id'];
$ganti_rugi = max(0, (int) $_GET['ganti_rugi']);

$koneksi->query("UPDATE tb_transaksi SET status='Lunas', ganti_rugi=$ganti_rugi WHERE id=$id AND status='Hilang'");
?>
<script type="text/javascript">
alert("Proses Ganti Rugi Buku Berhasil");
window.location.href="?page=transaksi_gantirugi";
</script>
