<?php 

$id = $_GET['id'];
$ganti_rugi = $_GET['ganti_rugi'];


$sql = $koneksi->query("UPDATE tb_transaksi SET status='Lunas', ganti_rugi='$ganti_rugi' WHERE id='$id'");


?>


		<script type="text/javascript">
		alert("Proses Ganti Rugi Buku Berhasil");
		window.location.href="?page=transaksi_gantirugi";
		</script>
		<?php
		