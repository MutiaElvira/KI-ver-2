<?php if (!defined('EPUSTAKA_APP')) { http_response_code(403); die('Akses langsung tidak diizinkan!'); } ?>
<?php
$id = (int) ($_GET['id'] ?? 0);

$stmt = $koneksi->prepare("SELECT tanggal_kembali, lambat FROM tb_transaksi WHERE id=? AND status='Pinjam'");
$stmt->bind_param("i", $id);
$stmt->execute();
$data = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$data) {
    echo "<script>alert('Transaksi tidak ditemukan.'); window.location.href='?page=transaksi';</script>";
    return;
}

$tanggal_kembali = $data['tanggal_kembali'];
$lambat          = (int) $data['lambat'];
$hari_ini        = date("Y-m-d");
$sisa_hari       = (strtotime($tanggal_kembali) - strtotime($hari_ini)) / (60 * 60 * 24);

if ($lambat > 0) {
    audit_log('EXTEND_DENIED', 'Perpanjangan ditolak (sudah terlambat) transaksi ID ' . $id, 'DENIED', $koneksi);
    echo "<script>alert('Pinjaman sudah terlambat. Silakan kembalikan buku terlebih dahulu.'); window.location.href='?page=transaksi';</script>";
    return;
}

if ($sisa_hari > 2) {
    audit_log('EXTEND_DENIED', 'Perpanjangan ditolak (>2 hari sebelum jatuh tempo) transaksi ID ' . $id, 'DENIED', $koneksi);
    echo "<script>alert('Perpanjangan hanya dapat dilakukan maksimal 2 hari sebelum jatuh tempo.'); window.location.href='?page=transaksi';</script>";
    return;
}

if ($sisa_hari < 0) {
    audit_log('EXTEND_DENIED', 'Perpanjangan ditolak (melewati tanggal kembali) transaksi ID ' . $id, 'DENIED', $koneksi);
    echo "<script>alert('Tanggal kembali sudah terlewati. Perpanjangan tidak diperbolehkan.'); window.location.href='?page=transaksi';</script>";
    return;
}

$hari_next = date("Y-m-d", strtotime($tanggal_kembali . " +7 days"));
$up = $koneksi->prepare("UPDATE tb_transaksi SET tanggal_kembali=? WHERE id=?");
$up->bind_param("si", $hari_next, $id);
$sql = $up->execute();
$up->close();

if ($sql) {
    audit_log('EXTEND', 'Perpanjangan transaksi ID ' . $id . ' s.d. ' . $hari_next, 'SUCCESS', $koneksi);
    echo "<script>alert('Perpanjangan berhasil. Masa pinjam ditambah 7 hari.'); window.location.href='?page=transaksi';</script>";
} else {
    echo "<script>alert('Perpanjangan gagal.'); window.location.href='?page=transaksi';</script>";
}
