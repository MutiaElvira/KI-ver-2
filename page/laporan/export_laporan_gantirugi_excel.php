<?php session_start(); if (empty($_SESSION['admin']) && empty($_SESSION['petugas'])) { http_response_code(403); exit('Akses ditolak'); } ?>
<?php
if (isset($_POST['submit']))
{?>

 <?php

	include_once __DIR__ . "/../../function.php";
	$koneksi = new mysqli("localhost","root","","db_perpustakaan");


	header("Content-type: application/vnd-ms-excel");
	header("Content-Disposition: attachment; filename=Laporan_ganti_rugi_buku(".date('d-m-Y').").xls");
	
	$bln = $_POST['bln'] === 'all' ? 'all' : (int) $_POST['bln'];
	$thn = (int) $_POST['thn'];

?>	

<body>
<center>
<h2>Laporan Ganti Rugi Buku Bulan <?php echo $bln;?> Tahun <?php echo $thn;?></h2>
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
											
											<th>Denda</th>
											
											<th>Ganti Rugi</th>
											<th>Total</th>
											
											<th>Status</th>
                                        </tr>
	
	<?php
		$no = 1;
		$sql = $koneksi->query("select * from tb_transaksi where status='Lunas' and MONTH(tanggal_pinjam) = '$bln' and YEAR(tanggal_pinjam) = '$thn'");
			while ($data = $sql->fetch_assoc()) {
									
	
	
	?>
	

						<tr>
							<td><?php echo $no++; ?></td>
							<td><?php echo e($data['judul']); ?></td>
							<td><?php echo e($data['nis']); ?></td>
							<td><?php echo e($data['nama']); ?></td>
							<td><?php echo e($data['tanggal_pinjam']); ?></td>
							<td><?php echo e($data['tanggal_kembali']); ?></td>
							<td><?php echo e($data['lambat']).'hari'; ?></td>
							<td><?php echo e($data['denda']); ?></td>
							
							
								<td><?php
						
							?>
							
							</td>
							
							
							<td><?php
				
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

	$koneksi = new mysqli("localhost","root","","db_perpustakaan");

	include_once __DIR__ . "/../../function.php";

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
											
											<th>Denda</th>
											
											<th>Ganti Rugi</th>
											<th>Total</th>
											
											<th>Status</th>
                                        </tr>
                                    </thead>
		<tbody>
									
		
		<?php
		$no = 1;
		$sql = $koneksi->query("select * from tb_transaksi where status='Lunas' and YEAR(tanggal_pinjam) = '$thn'");
		while ($data = $sql->fetch_assoc()) {
									
		?>
	
						
						<tr>
							<td><?php echo $no++; ?></td>
							<td><?php echo e($data['judul']); ?></td>
							<td><?php echo e($data['nis']); ?></td>
							<td><?php echo e($data['nama']); ?></td>
							<td><?php echo e($data['tanggal_pinjam']); ?></td>
							<td><?php echo e($data['tanggal_kembali']); ?></td>
							<td><?php echo e($data['lambat']).'hari'; ?></td>
							<td><?php echo e($data['denda']); ?></td>
							
							
								<td><?php
				
							?>
							
							</td>
							
							
							<td><?php
						
							?>
							
							</td>
							<td><?php echo e($data['status']); ?></td>
						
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
											
											<th>Denda</th>
											
											<th>Ganti Rugi</th>
											<th>Total</th>
											
											<th>Status</th>
                                        </tr>
                                    </thead>
		<tbody>
									
		
		<?php
		$no = 1;
		$sql = $koneksi->query("select * from tb_transaksi where status='Lunas' and MONTH(tanggal_pinjam) = '$bln' and YEAR(tanggal_pinjam) = '$thn'");
			while ($data = $sql->fetch_assoc()) {
									
		?>
	
						
					<tr>
							<td><?php echo $no++; ?></td>
							<td><?php echo e($data['judul']); ?></td>
							<td><?php echo e($data['nis']); ?></td>
							<td><?php echo e($data['nama']); ?></td>
							<td><?php echo e($data['tanggal_pinjam']); ?></td>
							<td><?php echo e($data['tanggal_kembali']); ?></td>
							<td><?php echo e($data['lambat']).'hari'; ?></td>
							<td><?php echo e($data['denda']); ?></td>
							
							
								<td><?php
						
							?>
							
							</td>
							
							
							<td><?php
					
						
							?>
							
							</td>
							<td><?php echo e($data['status']); ?></td>
						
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