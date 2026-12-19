<?php if (!defined('EPUSTAKA_APP')) { http_response_code(403); die('Akses langsung tidak diizinkan!'); } ?>
<?php 

$tanggal_pinjam = date("Y-m-d");
$tujuh_hari = mktime(0,0,0, date("n"), date("j")+7, date("Y"));
$tanggal_kembali = date("Y-m-d", $tujuh_hari);

?>

<div class="panel panel-default">
	<div class="panel-heading">
		Tambah Transaksi
	</div>

	<div class="panel-body">
		<div class="row">
			<div class="col-md-12">
				<div class="body">

					<form method="POST">
					<?= csrf_field() ?>

						<label for="">Judul Buku</label>
						<div class="form-group">
							<div class="form-line">
								<select required name="buku" class="form-control">
									<option value="">-- Pilih Judul Buku --</option>
									<?php
									$sql = $koneksi->query("SELECT * FROM tb_buku ORDER BY id");
									while ($data = $sql->fetch_assoc()) {
										echo "<option value='" . e($data['id'] . '.' . $data['judul']) . "'>" . e($data['judul']) . "</option>";
									}
									?>
								</select>
							</div>
						</div>

						<label for="">Nama Peminjam</label>
						<div class="form-group">
							<div class="form-line">
								<select required name="nama" class="form-control">
									<option value="">-- Pilih Nama Peminjam --</option>
									<?php
									$sql = $koneksi->query("SELECT * FROM tb_anggota ORDER BY nis");
									while ($data = $sql->fetch_assoc()) {
										echo "<option value='" . e($data['nis'] . '.' . $data['nama']) . "'>" . e($data['nis'] . ', ' . $data['nama']) . "</option>";
									}
									?>
								</select>
							</div>
						</div>

						<label for="">Tanggal Pinjam</label>
						<div class="form-group">
							<div class="form-line">
								<input type="date" name="tanggal_pinjam" class="form-control" value="<?php echo e($raw_post['tanggal_pinjam'] ?? $tanggal_pinjam); ?>">
							</div>
						</div>

						<label for="">Tanggal Kembali</label>
						<div class="form-group">
							<div class="form-line">
								<input type="date" name="tanggal_kembali" class="form-control" value="<?php echo e($raw_post['tanggal_kembali'] ?? $tanggal_kembali); ?>">
							</div>
						</div>

						<input type="submit" name="simpan" value="Simpan" class="btn btn-primary">
					</form>

					<?php
					if (isset($_POST['simpan'])) {
						$tanggal_pinjam = $_POST['tanggal_pinjam'];
						$tanggal_kembali = $_POST['tanggal_kembali'];

						$buku = $_POST['buku'];
						$pecah_buku = explode(".", $buku);
						$id = filter_var($pecah_buku[0], FILTER_VALIDATE_INT);
						$judul = $pecah_buku[1] ?? '';

						$nama = $_POST['nama'];
						$pecah_nama = explode(".", $nama);
						$nis = filter_var($pecah_nama[0], FILTER_VALIDATE_INT);
						$nama = $pecah_nama[1] ?? '';

						if ($id === false || $nis === false) {
							echo "<script>alert('Data buku atau anggota tidak valid.');</script>";
						} else {
							$stok_stmt = $koneksi->prepare("SELECT judul, jumlah_buku FROM tb_buku WHERE id=?");
							$stok_stmt->bind_param("i", $id);
							$stok_stmt->execute();
							$data = $stok_stmt->get_result()->fetch_assoc();
							$sisa = (int) ($data['jumlah_buku'] ?? 0);
							$judul = $data['judul'] ?? $judul;

						if ($sisa <= 0) {
							audit_log('BORROW_DENIED', 'Peminjaman ditolak: stok habis, buku ID ' . $id, 'DENIED', $koneksi);
							echo "<script>alert('Stok Buku Habis! Transaksi Tidak Dapat Dilakukan.'); window.location.href='?page=transaksi&aksi=tambahtransaksi';</script>";
						} else {
							$total_stmt = $koneksi->prepare("SELECT COUNT(*) AS total FROM tb_transaksi WHERE nis=? AND status='Pinjam'");
							$nis_string = (string) $nis;
							$total_stmt->bind_param("s", $nis_string);
							$total_stmt->execute();
							$total_pinjam = (int) $total_stmt->get_result()->fetch_assoc()['total'];
							if ($total_pinjam >= 2) {
								audit_log('BORROW_DENIED', 'Peminjaman ditolak: anggota sudah meminjam 2 buku, NIS ' . $nis, 'DENIED', $koneksi);
								echo "<script>alert('Anda sudah meminjam buku!'); window.location.href='?page=transaksi';</script>";
							} else {
								$status = 'Pinjam';
								$insert_stmt = $koneksi->prepare("INSERT INTO tb_transaksi(judul, nis, nama, tanggal_pinjam, tanggal_kembali, status) VALUES (?, ?, ?, ?, ?, ?)");
								$insert_stmt->bind_param("ssssss", $judul, $nis_string, $nama, $tanggal_pinjam, $tanggal_kembali, $status);
								$insert_stmt->execute();
								$update_stmt = $koneksi->prepare("UPDATE tb_buku SET jumlah_buku=jumlah_buku-1 WHERE id=? AND jumlah_buku>0");
								$update_stmt->bind_param("i", $id);
								$update_stmt->execute();
								audit_log('CREATE', 'Tambah peminjaman buku ' . $judul . ' untuk NIS ' . $nis, 'SUCCESS', $koneksi);
								echo "<script>alert('Transaksi Berhasil!'); window.location.href='?page=transaksi';</script>";
							}
						}
						}
					}
					?>

				</div>
			</div>
		</div>
	</div>
</div>
