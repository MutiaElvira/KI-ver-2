<?php
require_once "function.php";
start_secure_session();
http_response_code(403);
?>
<!doctype html>
<html lang="id"><head><meta charset="utf-8"><title>403 - Akses Ditolak</title></head>
<body><h1>403 - Akses Ditolak</h1><p>Anda tidak memiliki hak akses untuk membuka halaman ini.</p><a href="index.php">Kembali ke Dashboard Petugas</a></body></html>
