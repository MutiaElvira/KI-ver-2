<?php
include_once __DIR__ . "/../../function.php";
start_secure_session();
request_log();
$koneksi = db_connect();
if (empty($_SESSION['admin']) && empty($_SESSION['kepala'])) {
    audit_log('ACCESS_DENIED', 'Percobaan akses export laporan pengembalian tanpa izin', 'DENIED', $koneksi);
    http_response_code(403);
    exit('Akses ditolak');
}
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !validate_csrf()) {
    audit_log('CSRF_DENIED', 'Export laporan pengembalian ditolak karena CSRF token tidak valid', 'DENIED', $koneksi);
    http_response_code(403);
    exit('Permintaan ditolak: token keamanan tidak valid.');
}
?>
<?php
if (isset($_POST['submit']))
{
	audit_log('EXPORT', 'Mengunduh Excel Laporan Pengembalian Buku', 'SUCCESS', $koneksi);
	header("Content-type: application/vnd-ms-excel");
	header("Content-Disposition: attachment; filename=Laporan_pengembalian_buku(".date('d-m-Y').").xls");
	
	$bln = $_POST['bln'] === 'all' ? 'all' : (int) $_POST['bln'];
	$thn = (int) $_POST['thn'];

?>	

<body>
<center>
<h2>Laporan Pengembalian Buku Bulan <?php echo $bln;?> Tahun <?php echo $thn;?></h2>
</center>
<table border="1">
	<tr>
                                            <th>No</th>
                                            <th>Judul</th>
                                            <th>Nis</th>
                                            <th>Nama Peminjam</th>
											<th>Tanggal Pinjam</th>
                                            <th>Tanggal Kembali</th>
											
											<th>Terlambat</th>
											
											<th>Status</th>
	</tr>
	
	<?php
		$no = 1;
		$stmt = $koneksi->prepare("SELECT * FROM tb_transaksi WHERE status=? AND MONTH(tanggal_pinjam)=? AND YEAR(tanggal_pinjam)=?");
		$status = 'Kembali'; $stmt->bind_param("sii", $status, $bln, $thn); $stmt->execute(); $sql = $stmt->get_result();
			while ($data = $sql->fetch_assoc()) {
									
	
	
	?>
	

						<tr>
							<td><?php echo $no++; ?></td>
							<td><?php echo e($data['judul']); ?></td>
							<td><?php echo e($data['nis']); ?></td>
							<td><?php echo e($data['nama']); ?></td>
							<td><?php echo e($data['tanggal_pinjam']); ?></td>
							<td><?php echo e($data['tanggal_kembali']); ?></td>
							<td>
								<?php 
								
								$denda = 1000;
								$tanggal_dateline2 = $data['tanggal_kembali'];
								$tanggal_kembali = date('d-m-Y');
								
								$lambat = terlambat($tanggal_dateline2, $tanggal_kembali);
								$denda1 = $lambat * $denda;
								
								if ($lambat>0) {
									echo "
									
									<font color='red'>$lambat hari<br>(Rp $denda1)</font>
									";
								}else{
									echo $lambat." Hari";
								}
								
								?>
							</td>
							<td><?php echo e($data['status']); ?></td>
					
							</tr>
	
	<?php
	
	}
	
	?>
	
	</table>
	</body>
	<?php }?>
	
	<?php
	$bln = $_POST['bln'] === 'all' ? 'all' : (int) $_POST['bln'];
	$thn = (int) $_POST['thn'];
	?>
	
	<?php
	if ($bln == 'all') {
		?>
	<div class="table-responsive">
							
                                <table  class="display table table-bordered" id="transaksi">
								
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Judul</th>
                                            <th>Nis</th>
                                            <th>Nama Peminjam</th>
											<th>Tanggal Pinjam</th>
                                            <th>Tanggal Kembali</th>
											<th>Terlambat</th>
											
											<th>Status</th>
											
                                        </tr>
                                    </thead>
		<tbody>
									
		
		<?php
		$no = 1;
		$stmt = $koneksi->prepare("SELECT * FROM tb_transaksi WHERE status=? AND YEAR(tanggal_pinjam)=?");
		$status = 'Kembali'; $stmt->bind_param("si", $status, $thn); $stmt->execute(); $sql = $stmt->get_result();
		while ($data = $sql->fetch_assoc()) {
									
		?>
	
						
						<tr>
							<td><?php echo $no++; ?></td>
							<td><?php echo e($data['judul']); ?></td>
							<td><?php echo e($data['nis']); ?></td>
							<td><?php echo e($data['nama']); ?></td>
							<td><?php echo e($data['tanggal_pinjam']); ?></td>
							<td><?php echo e($data['tanggal_kembali']); ?></td>
							<td>
								<?php 
								
								$denda = 1000;
								$tanggal_dateline2 = $data['tanggal_kembali'];
								$tanggal_kembali = date('d-m-Y');
								
								$lambat = terlambat($tanggal_dateline2, $tanggal_kembali);
								$denda1 = $lambat * $denda;
								
								if ($lambat>0) {
									echo "
									
									<font color='red'>$lambat hari<br>(Rp $denda1)</font>
									";
								}else{
									echo $lambat." Hari";
								}
								
								?>
								
							</td>
							<td><?php echo e($data['status']); ?></td>
					
							
							
							
						</td>
						</tr>
						<?php 
						}
						?>

					</tbody>
                    </table>
					</div>
					
					
					<?php
					}
					else{ ?>
						<div class="table-responsive">
							
                                <table  class="display table table-bordered" id="transaksi">
								
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Judul</th>
                                            <th>Nis</th>
                                            <th>Nama Peminjam</th>
											<th>Tanggal Pinjam</th>
                                            <th>Tanggal Kembali</th>
											<th>Terlambat</th>
											
											<th>Status</th>
											
                                        </tr>
                                    </thead>
		<tbody>
									
		
		<?php
		$no = 1;
		$stmt = $koneksi->prepare("SELECT * FROM tb_transaksi WHERE status=? AND MONTH(tanggal_pinjam)=? AND YEAR(tanggal_pinjam)=?");
		$status = 'Kembali'; $stmt->bind_param("sii", $status, $bln, $thn); $stmt->execute(); $sql = $stmt->get_result();
			while ($data = $sql->fetch_assoc()) {
									
		?>
	
						
						<tr>
							<td><?php echo $no++; ?></td>
							<td><?php echo e($data['judul']); ?></td>
							<td><?php echo e($data['nis']); ?></td>
							<td><?php echo e($data['nama']); ?></td>
							<td><?php echo e($data['tanggal_pinjam']); ?></td>
							<td><?php echo e($data['tanggal_kembali']); ?></td>
							<td>
								<?php 
								
								$denda = 1000;
								$tanggal_dateline2 = $data['tanggal_kembali'];
								$tanggal_kembali = date('d-m-Y');
								
								$lambat = terlambat($tanggal_dateline2, $tanggal_kembali);
								$denda1 = $lambat * $denda;
								
								if ($lambat>0) {
									echo "
									
									<font color='red'>$lambat hari<br>(Rp $denda1)</font>
									";
								}else{
									echo $lambat." Hari";
								}
								
								?>
								
							</td>
							<td><?php echo e($data['status']); ?></td>
					
							
							
							
						</td>
						</tr>
						<?php 
		}
		?>
    </tbody>
	</table>
</div>
	
	<?php

}

?>