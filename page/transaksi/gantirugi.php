<?php if (!defined('EPUSTAKA_APP')) { http_response_code(403); die('Akses langsung tidak diizinkan!'); } ?>
<?php
$id = (int) ($_GET['id'] ?? 0);
$ganti_rugi = max(0, (int) ($_GET['ganti_rugi'] ?? 0));

$stmt = $koneksi->prepare("UPDATE tb_transaksi SET status='Lunas', ganti_rugi=? WHERE id=? AND status='Hilang'");
$stmt->bind_param("ii", $ganti_rugi, $id);
$stmt->execute();
$affected = $stmt->affected_rows;
$stmt->close();

if ($affected > 0) {
    audit_log('COMPENSATION', 'Pembayaran ganti rugi transaksi ID ' . $id . ' sebesar Rp ' . $ganti_rugi, 'SUCCESS', $koneksi);
}
?>
<script type="text/javascript">
alert("Proses Ganti Rugi Buku Berhasil");
window.location.href="?page=transaksi_gantirugi";
</script>
