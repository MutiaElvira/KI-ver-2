<?php
include_once __DIR__ . "/../../function.php";
start_secure_session();
request_log();
$koneksi = db_connect();
if (empty($_SESSION['admin']) && empty($_SESSION['kepala'])) {
    audit_log('ACCESS_DENIED', 'Percobaan akses export laporan buku tanpa izin', 'DENIED', $koneksi);
    http_response_code(403);
    exit('Akses ditolak');
}
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !validate_csrf()) {
    audit_log('CSRF_DENIED', 'Export laporan buku ditolak karena CSRF token tidak valid', 'DENIED', $koneksi);
    http_response_code(403);
    exit('Permintaan ditolak: token keamanan tidak valid.');
}
?>
<?php
if (isset($_POST['submit']))
{
	audit_log('EXPORT', 'Mengunduh Excel Laporan Data Buku', 'SUCCESS', $koneksi);
	header("Content-type: application/vnd-ms-excel");
	header("Content-Disposition: attachment; filename=Laporan_data_buku(".date('d-m-Y').").xls");
	
	$bln = $_POST['bln'] === 'all' ? 'all' : (int) $_POST['bln'];
	$thn = (int) $_POST['thn'];

?>	

<body>
<center>
<h2>Laporan Data Buku Bulan <?php echo $bln;?> Tahun <?php echo $thn;?></h2>
</center>
<table border="1">
  <tr>
                                            <th>No</th>
                                            <th>Judul</th>
                                            <th>Pengarang</th>
                                            <th>Penerbit</th>
											<th>Tahun Terbit</th>
                                            <th>ISBN</th>
											<th>Jumlah Buku</th>
											<th>Lokasi Buku</th>
											<th>Tanggal Input</th>
										
                                        </tr>
                               
	
	<?php
		$no = 1;
		$stmt = $koneksi->prepare("SELECT * FROM tb_buku WHERE MONTH(tanggal_input)=? AND YEAR(tanggal_input)=?");
		$stmt->bind_param("ii", $bln, $thn);
		$stmt->execute();
		$sql = $stmt->get_result();
		while ($data = $sql->fetch_assoc()) {
									

	?>

						
						<tr>
							<td><?php echo $no++; ?></td>
							<td><?php echo e($data['judul']); ?></td>
							<td><?php echo e($data['pengarang']); ?></td>
							<td><?php echo e($data['penerbit']); ?></td>
							<td><?php echo e($data['tahun_terbit']); ?></td>
							<td><?php echo ($data['isbn']);?></td>
							<td><?php echo e($data['jumlah_buku']); ?></td>
							<td><?php echo e($data['lokasi']); ?></td>
							<td><?php echo e($data['tanggal_input']); ?></td>
							
						
							
						</tr>
					
	<?php
	
	}
	
	?>
	
	</table>
	</body>
	<?php 
	}
	?>
	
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
                                            <th>Pengarang</th>
                                            <th>Penerbit</th>
											<th>Tahun Terbit</th>
                                            <th>ISBN</th>
											<th>Jumlah Buku</th>
											<th>Lokasi Buku</th>
											<th>Tanggal Input</th>
										
                                        </tr>
                                    </thead>
		<tbody>
									
		
		<?php
		$no = 1;
		$stmt = $koneksi->prepare("SELECT * FROM tb_buku WHERE YEAR(tanggal_input)=?");
		$stmt->bind_param("i", $thn);
		$stmt->execute();
		$sql = $stmt->get_result();
		while ($data = $sql->fetch_assoc()) {
									
		?>
	
						
				<tr>
							<td><?php echo $no++; ?></td>
							<td><?php echo e($data['judul']); ?></td>
							<td><?php echo e($data['pengarang']); ?></td>
							<td><?php echo e($data['penerbit']); ?></td>
							<td><?php echo e($data['tahun_terbit']); ?></td>
							<td><?php echo e($data['isbn']); ?></td>
							<td><?php echo e($data['jumlah_buku']); ?></td>
							<td><?php echo e($data['lokasi']); ?></td>
							<td><?php echo e($data['tanggal_input']); ?></td>
							
						
						
							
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
                                            <th>Pengarang</th>
                                            <th>Penerbit</th>
											<th>Tahun Terbit</th>
                                            <th>ISBN</th>
											<th>Jumlah Buku</th>
											<th>Lokasi Buku</th>
											<th>Tanggal Input</th>
										
                                        </tr>
                                    </thead>
		<tbody>
									
		
		<?php
		$no = 1;
		$stmt = $koneksi->prepare("SELECT * FROM tb_buku WHERE MONTH(tanggal_input)=? AND YEAR(tanggal_input)=?");
		$stmt->bind_param("ii", $bln, $thn);
		$stmt->execute();
		$sql = $stmt->get_result();
			while ($data = $sql->fetch_assoc()) {
									
		?>
	
						<tr>
							<td><?php echo $no++; ?></td>
							<td><?php echo e($data['judul']); ?></td>
							<td><?php echo e($data['pengarang']); ?></td>
							<td><?php echo e($data['penerbit']); ?></td>
							<td><?php echo e($data['tahun_terbit']); ?></td>
							<td><?php echo e($data['isbn']); ?></td>
							<td><?php echo e($data['jumlah_buku']); ?></td>
							<td><?php echo e($data['lokasi']); ?></td>
							<td><?php echo e($data['tanggal_input']); ?></td>
							
						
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