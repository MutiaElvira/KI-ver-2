<?php if (!defined('EPUSTAKA_APP')) { http_response_code(403); die('Akses langsung tidak diizinkan!'); } ?>


    
    <div class="panel panel-default">
	<div class="panel-heading">
	Tambah Anggota
	</div>

	<div class="panel-body">
	<div class="row">
	<div class="col-md-12">
	 
                            
							
							
							<div class="body">
							
							<form method="POST">
							<?= csrf_field() ?>
							
							<label for="">NIS</label>
                            <div class="form-group">
                               <div class="form-line">
                                <input required="" type="number" name="nis" class="form-control" />
                          	 
								</div>
                            </div>
							
							<label for="">Nama Anggota</label>
                            <div class="form-group">
                               <div class="form-line">
                                <input required="" type="text" name="nama" class="form-control" />
                                     
									 
							</div>
                            </div>
							
							<label for="">Tempat Lahir</label>
							 <div class="form-group">
                               <div class="form-line">
                               <input required="" type="text" name="tempat_lahir" class="form-control" />
                                        
                                  
                            </div>
							</div>
							

							   
							   
							
							<label for="">Tanggal Lahir</label>
                            <div class="form-group">
                               <div class="form-line">
                                <input required="" type="date" name="tanggal_lahir" class="form-control" />
                                     
									 
							</div>
                            </div>
							
						
							<div class ="form-group">
							<label>Jenis Kelamin</label>
							<select required="" class+"form-control" name="jenis_kelamin">
								<option value="Laki-laki">Laki-Laki</option>
								<option value="Perempuan">Perempuan</option>


							</select>
							</div>
                            </div>
							
							<label for="">Kelas</label>
                            <div class="form-group">
                               <div class="form-line">
                                <select required="" name="kelas" class="form-control" />
                                <option value="">-- Pilih Kelas  --</option>
                                <option value="7">7</option>
                                <option value="8">8</option>
                                <option value="9">9</option>



								
                                     
							</div>
                            </div>
									 
							
							<input type="submit" name="simpan" value="Simpan" class="btn btn-primary">
							
							</form>
							
							
							
							<?php
							
							if (isset($_POST['simpan'])) {
								
								$nis= (int) ($raw_post['nis'] ?? $_POST['nis']);
								$nama= trim($raw_post['nama'] ?? $_POST['nama']);
								$tempat_lahir= trim($raw_post['tempat_lahir'] ?? $_POST['tempat_lahir']);
								$tanggal_lahir= $raw_post['tanggal_lahir'] ?? $_POST['tanggal_lahir'];
								$jenis_kelamin= ($raw_post['jenis_kelamin'] ?? $_POST['jenis_kelamin']) === 'Perempuan' ? 'Perempuan' : 'Laki-laki';
								$kelas= trim($raw_post['kelas'] ?? $_POST['kelas']);
								
								$stmt = $koneksi->prepare("INSERT INTO tb_anggota (nis, nama, tempat_lahir, tanggal_lahir, jenis_kelamin, kelas) VALUES (?, ?, ?, ?, ?, ?)");
								$stmt->bind_param("isssss", $nis, $nama, $tempat_lahir, $tanggal_lahir, $jenis_kelamin, $kelas);
								$sql = $stmt->execute();
								$stmt->close();
								
								if ($sql) {
									audit_log('CREATE', 'Tambah anggota NIS ' . $nis . ' (' . $nama . ')', 'SUCCESS', $koneksi);
									?>
									
										<script type="text/javascript">
										alert("Data Berhasil Disimpan");
										window.location.href="?page=anggota";
										</script>
										
										<?php
								}
							}
							?>
										
								
										
										
								
								
								
								
								
