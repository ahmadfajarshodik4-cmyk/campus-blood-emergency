<?php
require 'includes/init.php';
require 'includes/layout.php';
$user = require_login();
$p = pendonor($user['id_user']);
if (!$p) redirect('profil.php');
$list = query('SELECT j.judul, j.lokasi, j.waktu_mulai, d.status FROM pendaftaran_donor d
    JOIN jadwal_donor j USING (id_jadwal) WHERE d.id_pendonor = ? ORDER BY j.waktu_mulai DESC', [$p['id_pendonor']])->fetchAll();
page_start('Riwayat'); ?>
<h1>Riwayat</h1>
<?php if (!$list): ?><p class="muted">Belum ada riwayat donor.</p><?php endif; ?>
<?php foreach ($list as $r): ?>
<div class="card"><b><?= e($r['judul']) ?></b><small><?= e(tanggal($r['waktu_mulai'])) ?> · <?= e($r['lokasi']) ?></small><em><?= e(ucfirst($r['status'])) ?></em></div>
<?php endforeach;
page_end('riwayat');
