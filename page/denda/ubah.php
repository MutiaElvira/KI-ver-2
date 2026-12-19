<?php if (!defined('EPUSTAKA_APP')) { http_response_code(403); die('Akses langsung tidak diizinkan!'); } ?>

 
 <?php
 $id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);
 if ($id === false) { include "404.php"; return; }
 $stmt = $koneksi->prepare("SELECT * FROM tb_denda WHERE id=?");
 $stmt->bind_param("i", $id);
 $stmt->execute();
 $tampil = $stmt->get_result()->fetch_assoc();
 $stmt->close();
 if (!$tampil) { include "404.php"; return; }

  $denda = $tampil['denda'];

 ?>
 
 <div class="panel panel-default">
	<div class="panel-heading">
	Ubah Denda
	</div>

	<div class="panel-body">
	<div class="row">
	<div class="col-md-12">
							
							
							<div class="body">
							
							<form method="POST">
							<?= csrf_field() ?>
							
							<label for="">Besaran Denda /Hari</label>
                            <div class="form-group">
                               <div class="form-line">
                                <input type="number" name="denda" value="<?php echo e($tampil['denda']);?>" class="form-control" />
                          	 
								</div>
                            </div>
							
							
							
							<input type="submit" name="simpan" value="Simpan" class="btn btn-primary">
							
							</form>
							
							
							
						<?php
							
							if (isset($_POST['simpan'])) {
								
								$denda= (string) max(0, (int) ($raw_post['denda'] ?? $_POST['denda']));
								
								$stmt2 = $koneksi->prepare("UPDATE tb_denda SET denda=? WHERE id=?");
								$stmt2->bind_param("si", $denda, $id);
								$sql2 = $stmt2->execute();
								$stmt2->close();
								
								if ($sql2) {
									audit_log('UPDATE', 'Ubah tarif denda menjadi Rp ' . $denda . '/hari', 'SUCCESS', $koneksi);
									?>
									
										<script type="text/javascript">
										alert("Data Berhasil Diubah");
										window.location.href="?page=denda";
										</script>
										
										<?php
								}
							}
							?>
										
										
										
								
								
								
								
								
