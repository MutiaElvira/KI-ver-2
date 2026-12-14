<?php

	function terlambat ($tanggal_dateline, $tanggal_kembali){
		$selisih = (strtotime($tanggal_kembali) - strtotime($tanggal_dateline)) / 86400;
		return $selisih >= 1 ? floor($selisih) : 0;
	}

	function e($teks) {
		return htmlspecialchars((string) $teks, ENT_QUOTES, 'UTF-8');
	}

	function rupiah($angka) {
		return 'Rp ' . number_format((float) $angka, 0, ',', '.');
	}

	// Simpan foto upload ke img/ dengan nama acak. Hanya gambar asli yang diterima (cegah upload .php).
	function simpan_foto($file) {
		$ext = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/gif' => 'gif', 'image/webp' => 'webp'];
		if (empty($file['tmp_name']) || $file['error'] !== UPLOAD_ERR_OK || $file['size'] > 2 * 1024 * 1024) return false;
		$info = @getimagesize($file['tmp_name']);
		if (!$info || !isset($ext[$info['mime']])) return false;
		$nama = time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext[$info['mime']];
		return move_uploaded_file($file['tmp_name'], __DIR__ . '/img/' . $nama) ? $nama : false;
	}
