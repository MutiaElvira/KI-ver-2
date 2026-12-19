<?php if (!defined('EPUSTAKA_APP')) { http_response_code(403); die('Akses langsung tidak diizinkan!'); } ?>


<?php
 $id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);
 if ($id === false) {
     include "404.php";
     return;
 }
 $sql2 = $koneksi->prepare("SELECT * FROM tb_pengguna WHERE id=?");
 $sql2->bind_param("i", $id);
 $sql2->execute();
 $tampil = $sql2->get_result()->fetch_assoc();
 if (!$tampil) {
     include "404.php";
     return;
 }
 $level = $tampil['level'];
 $status = $tampil['status'] ?? 'aktif';

 
 
 
 ?>
 
  <div class="panel panel-default">
	<div class="panel-heading">
	Ubah Pengguna
	</div>

	<div class="panel-body">
	<div class="row">
	<div class="col-md-12">
							
							
							<div class="body">

							<form method="POST" enctype="multipart/form-data">
							<?= csrf_field() ?>
							
							<label for="">Username</label>
                            <div class="form-group">
                               <div class="form-line">
                                <input type="text" name="username" value="<?php echo e($tampil['username']); ?>" class="form-control" />
                          	 
								</div>
                            </div>
							
							<label for="">Nama</label>
                            <div class="form-group">
                               <div class="form-line">
                                <input type="text" name="nama" value="<?php echo e($tampil['nama']); ?>" class="form-control" />
                                     
									 
							</div>
                            </div>
							
							
							<label for="">Level</label>
							 <div class="form-group">
                               <div class="form-line">
                                    <select name="level" class="form-control show-tick" required>
										<option value="admin" <?php if ($level=='admin') {echo "selected"; } ?>>Administrator</option>
										<option value="petugas" <?php if ($level=='petugas') {echo "selected"; } ?>>Petugas</option>
										<option value="kepala" <?php if ($level=='kepala') {echo "selected"; } ?>>Kepala Perpustakaan</option>
                                    </select>
                            </div>
							</div>
							<label>Status Akun</label>
							<div class="form-group">
								<select name="status" class="form-control" required>
									<option value="aktif" <?= $status === 'aktif' ? 'selected' : '' ?>>Aktif</option>
									<option value="nonaktif" <?= $status === 'nonaktif' ? 'selected' : '' ?>>Nonaktif</option>
								</select>
							</div>
							
							<label for="">Foto</label>
                            <div class="form-group">
                               <div class="form-line">
                                <img src="img/<?php echo e($tampil['foto']); ?> "width="50" height="50"  alt="">
									 
							</div>
                            </div>
							
							
							<label for="">Ganti Foto</label>
                            <div class="form-group">
                               <div class="form-line">
                                <input type="file" name="foto" class="form-control" />
									 
							</div>
                            </div>
							
						
							
							<input type="submit" name="simpan" value="Simpan" class="btn btn-primary">
							
							</form>
							
							
							
							<?php
							
							if (isset($_POST['simpan'])) {
								
								$username= trim($raw_post['username'] ?? $_POST['username']);
								$nama= trim($raw_post['nama'] ?? $_POST['nama']);
								$level= in_array($_POST['level'], ['admin', 'petugas', 'kepala'], true) ? $_POST['level'] : 'petugas';
								$status= $_POST['status'] === 'nonaktif' ? 'nonaktif' : 'aktif';
								
								$foto= $_FILES['foto']['name'];
								$lokasi= $_FILES['foto']['tmp_name'];
								
								if (!empty($lokasi)) {
								$foto = simpan_foto($_FILES['foto']);
								if (!$foto) { echo "<script>alert('Foto harus berupa gambar JPG/PNG/GIF/WEBP maks. 2 MB!');</script>"; return; }
								
								
								
								$sql = $koneksi->prepare("UPDATE tb_pengguna SET username=?, nama=?, level=?, status=?, foto=? WHERE id=?");
								$sql->bind_param("sssssi", $username, $nama, $level, $status, $foto, $id);
								$sql->execute();
								
								if ($sql) {
									audit_log('UPDATE', 'Ubah status akun pengguna ID ' . $id . ' menjadi ' . $status, 'SUCCESS', $koneksi);
									?>
									
										<script type="text/javascript">
										alert("Data Berhasil Diubah");
										window.location.href="?page=pengguna";
										</script>
										
										<?php
								}
							
								}
								
								else {
									
								$sql = $koneksi->prepare("UPDATE tb_pengguna SET username=?, nama=?, level=?, status=? WHERE id=?");
								$sql->bind_param("ssssi", $username, $nama, $level, $status, $id);
								$sql->execute();
								
								if ($sql) {
									audit_log('UPDATE', 'Ubah data/status akun pengguna ID ' . $id . ' (@' . $username . ', level: ' . $level . ', status: ' . $status . ')', 'SUCCESS', $koneksi);
									?>
									
										<script type="text/javascript">
										alert("Data Berhasil Diubah");
										window.location.href="?page=pengguna";
										</script>
										
										<?php
								}
							
								}
							
							}
							?>
										
										
										
								
								
								
								
								
