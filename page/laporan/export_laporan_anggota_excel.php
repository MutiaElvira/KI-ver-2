<?php
include_once __DIR__ . "/../../function.php";
start_secure_session();
request_log();
$koneksi = db_connect();
if (empty($_SESSION['admin']) && empty($_SESSION['kepala'])) {
    audit_log('ACCESS_DENIED', 'Percobaan akses export laporan anggota tanpa izin', 'DENIED', $koneksi);
    http_response_code(403);
    exit('Akses ditolak');
}
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !validate_csrf()) {
    audit_log('CSRF_DENIED', 'Export laporan anggota ditolak karena CSRF token tidak valid', 'DENIED', $koneksi);
    http_response_code(403);
    exit('Permintaan ditolak: token keamanan tidak valid.');
}
audit_log('EXPORT', 'Mengunduh Excel Laporan Data Anggota', 'SUCCESS', $koneksi);

	header("Content-type: application/vnd-ms-excel");
	header("Content-Disposition: attachment; filename=Laporan_data_anggota(".date('d-m-Y').").xls");

?>	

<h2>Laporan Data Anggota</h2>

<table border="1">
  <tr>
                                            <th>No</th>
                                            <th>NIS</th>
                                            <th>Nama</th>
                                            <th>Tempat Lahir</th>
											<th>Tanggal Lahir</th>
                                            <th>Jenis Kelamin</th>
											<th>Kelas</th>
										
                                        </tr>
                                    </thead>
									
						<tbody>
							
						<?php 
									
									$no = 1;
									$sql = $koneksi->query("select * from tb_anggota");
									while ($data = $sql->fetch_assoc()) {
									
									
										
									?>
						
						<tr>
							<td><?php echo $no++; ?></td>
							<td><?php echo e($data['nis']); ?></td>
							<td><?php echo e($data['nama']); ?></td>
							<td><?php echo e($data['tempat_lahir']); ?></td>
							<td><?php echo e($data['tanggal_lahir']); ?></td>
							<td><?php echo e($data['jenis_kelamin']); ?></td>
							<td><?php echo e($data['kelas']); ?></td>
					
							
						
							
						</td>
						</tr>
									<?php }?>


							 
                                </table>