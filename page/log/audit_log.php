<?php
if (!defined('EPUSTAKA_APP') || empty($is_admin)) {
    http_response_code(403);
    die('Akses langsung tidak diizinkan!');
}

$logs = $koneksi->query("SELECT * FROM tb_audit_log ORDER BY id DESC LIMIT 500")->fetch_all(MYSQLI_ASSOC);

$log_file_path = __DIR__ . '/../../log.txt';
$log_lines = [];
$total_lines = 0;
if (is_file($log_file_path)) {
    $all_lines = @file($log_file_path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) ?: [];
    $total_lines = count($all_lines);
    $log_lines = array_reverse(array_slice($all_lines, -100));
}
?>

<div class="panel panel-default">
    <div class="panel-heading">
        <h4>1. Log Perubahan &amp; Aktivitas Database (<code>tb_audit_log</code>)</h4>
        <small class="text-muted">Menampilkan hingga 500 aktivitas terbaru (Login, Logout, Lock Screen, CRUD, &amp; Pelanggaran Akses).</small>
    </div>
    <div class="panel-body">
        <div class="table-responsive">
            <table class="table table-bordered table-striped" id="datatables">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Waktu</th>
                        <th>User ID &amp; Level</th>
                        <th>Aksi</th>
                        <th>Status</th>
                        <th>Deskripsi</th>
                        <th>IP &amp; URL</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; foreach ($logs as $row):
                        $badge = $row['status'] === 'SUCCESS' ? 'label-success' : ($row['status'] === 'DENIED' ? 'label-danger' : 'label-warning');
                    ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td style="white-space:nowrap;"><?= e($row['created_at']) ?></td>
                        <td>ID: <?= (int) $row['user_id'] ?> (<?= e($row['user_level']) ?>)</td>
                        <td><strong><?= e($row['action']) ?></strong></td>
                        <td><span class="label <?= $badge ?>"><?= e($row['status']) ?></span></td>
                        <td><?= e($row['description']) ?></td>
                        <td><code><?= e($row['ip_address']) ?></code><br><small class="text-muted"><?= e($row['url']) ?></small></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="panel panel-default">
    <div class="panel-heading">
        <h4>2. Log Kegiatan Penuh Request HTTP (<code>log.txt</code>)</h4>
        <small class="text-muted">Mencatat User ID, Waktu, IP Address, Referrer, URL, dan Browser (menampilkan <?= count($log_lines) ?> dari <?= $total_lines ?> baris terbaru).</small>
    </div>
    <div class="panel-body">
        <?php if (!$log_lines): ?>
            <p class="text-muted">Belum ada catatan di <code>log.txt</code>.</p>
        <?php else: ?>
            <pre style="max-height:320px;overflow:auto;background:#1f2a2e;color:#e9ecef;padding:14px;border-radius:8px;font-size:12px;line-height:1.6;"><?= e(implode("\n", $log_lines)) ?></pre>
        <?php endif; ?>
    </div>
</div>
