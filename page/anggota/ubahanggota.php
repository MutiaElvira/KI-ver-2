<?php if (!defined('EPUSTAKA_APP')) { http_response_code(403); die('Akses langsung tidak diizinkan!'); } ?>
<?php
// Pastikan koneksi database ada
if (!isset($koneksi)) {
    die("Koneksi database tidak ditemukan.");
}

// Pastikan ID dikirim melalui GET
if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("ID tidak ditemukan!");
}

// Ambil NIS lama untuk referensi update
$nis_lama = filter_var($_GET['id'], FILTER_VALIDATE_INT);
if ($nis_lama === false) {
    include "404.php";
    return;
}

// Ambil data anggota berdasarkan NIS
$stmt = $koneksi->prepare("SELECT * FROM tb_anggota WHERE nis = ?");
$stmt->bind_param("i", $nis_lama);
$stmt->execute();
$tampil = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$tampil) {
    die("Data tidak ditemukan di database!");
}

// Ambil data untuk ditampilkan
$jenis_kelamin = isset($tampil['jenis_kelamin']) ? $tampil['jenis_kelamin'] : '';
$kelas = isset($tampil['kelas']) ? $tampil['kelas'] : '';
?>

<div class="panel panel-default">
    <div class="panel-heading">
        Ubah Anggota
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
                                <input type="number" name="nis" value="<?php echo htmlspecialchars($tampil['nis']); ?>" class="form-control" required />
                            </div>
                        </div>

                        <label for="">Nama Anggota</label>
                        <div class="form-group">
                            <div class="form-line">
                                <input type="text" name="nama" value="<?php echo htmlspecialchars($tampil['nama']); ?>" class="form-control" required />
                            </div>
                        </div>

                        <label for="">Tempat Lahir</label>
                        <div class="form-group">
                            <div class="form-line">
                                <input type="text" name="tempat_lahir" value="<?php echo htmlspecialchars($tampil['tempat_lahir']); ?>" class="form-control" required />
                            </div>
                        </div>

                        <label for="">Tanggal Lahir</label>
                        <div class="form-group">
                            <div class="form-line">
                                <input type="date" name="tanggal_lahir" value="<?php echo htmlspecialchars($tampil['tanggal_lahir']); ?>" class="form-control" required />
                            </div>
                        </div>

                        <div class="form-group">
                            <label>Jenis Kelamin</label>
                            <select class="form-control" name="jenis_kelamin">
                                <option value="Laki-laki" <?php echo ($jenis_kelamin == 'Laki-laki') ? "selected" : ""; ?>>Laki-laki</option>
                                <option value="Perempuan" <?php echo ($jenis_kelamin == 'Perempuan') ? "selected" : ""; ?>>Perempuan</option>
                            </select>
                        </div>

                        <label for="">Kelas</label>
                        <div class="form-group">
                            <div class="form-line">
                                <select name="kelas" class="form-control" required>
                                    <option value="">-- Pilih Kelas --</option>
                                    <option value="7" <?php echo ($kelas == '7') ? "selected" : ""; ?>>7</option>
                                    <option value="8" <?php echo ($kelas == '8') ? "selected" : ""; ?>>8</option>
                                    <option value="9" <?php echo ($kelas == '9') ? "selected" : ""; ?>>9</option>
                                </select>
                            </div>
                        </div>

                        <input type="submit" name="simpan" value="Simpan" class="btn btn-primary">
                    </form>

                    <?php
                    if (isset($_POST['simpan'])) {
                        $nis_baru = (int) ($raw_post['nis'] ?? $_POST['nis']);
                        $nama = trim($raw_post['nama'] ?? $_POST['nama']);
                        $tempat_lahir = trim($raw_post['tempat_lahir'] ?? $_POST['tempat_lahir']);
                        $tanggal_lahir = $raw_post['tanggal_lahir'] ?? $_POST['tanggal_lahir'];
                        $jenis_kelamin = ($raw_post['jenis_kelamin'] ?? $_POST['jenis_kelamin']) === 'Perempuan' ? 'Perempuan' : 'Laki-laki';
                        $kelas = trim($raw_post['kelas'] ?? $_POST['kelas']);

                        $stmt2 = $koneksi->prepare("UPDATE tb_anggota SET nis=?, nama=?, tempat_lahir=?, tanggal_lahir=?, jenis_kelamin=?, kelas=? WHERE nis=?");
                        $stmt2->bind_param("isssssi", $nis_baru, $nama, $tempat_lahir, $tanggal_lahir, $jenis_kelamin, $kelas, $nis_lama);
                        $sql2 = $stmt2->execute();
                        $stmt2->close();

                        if ($sql2) {
                            audit_log('UPDATE', 'Ubah anggota NIS ' . $nis_lama . ' -> ' . $nis_baru . ' (' . $nama . ')', 'SUCCESS', $koneksi);
                            echo '<script type="text/javascript">
                                    alert("Data Berhasil Diubah");
                                    window.location.href = "?page=anggota";
                                  </script>';
                        } else {
                            echo '<script type="text/javascript">
                                    alert("Gagal mengubah data: ' . $koneksi->error . '");
                                  </script>';
                        }
                    }
                    ?>
                </div>
            </div>
        </div>
    </div>
</div>