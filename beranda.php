<?php
require 'includes/init.php';
require 'includes/layout.php';
$user = require_login();
$p = pendonor($user['id_user']);
if (!$p) redirect('profil.php');

$next = query("SELECT j.* FROM pendaftaran_donor d JOIN jadwal_donor j USING (id_jadwal)
    WHERE d.id_pendonor = ? AND d.status = 'terdaftar' AND j.waktu_selesai >= ? ORDER BY j.waktu_mulai LIMIT 1",
    [$p['id_pendonor'], date('Y-m-d H:i:s')])->fetch();
$darurat = query("SELECT COUNT(*) FROM permintaan_darurat WHERE status = 'aktif'")->fetchColumn();
page_start('Beranda'); ?>
<h1>Halo, <?= e(explode(' ', $p['nama_lengkap'])[0]) ?>!</h1>
<p class="muted">Terima kasih sudah siap berbagi kehidupan.</p>
<section class="hero">
  <h2>Setetes darah,<br>besar artinya.</h2>
  <p class="muted">Temukan jadwal donor dan mulai langkah pertamamu.</p>
  <a class="btn" href="jadwal.php">Cari Jadwal Donor →</a>
</section>
<a class="card urgent" href="darurat.php"><b>🚨 Permintaan darah darurat</b><small><?= (int) $darurat ?> permintaan aktif</small></a>
<h3>Profil pendonor</h3>
<a class="card" href="profil.php"><b>✓ Profil sudah lengkap</b><small>Golongan darah: <?= e($p['golongan_darah']) ?>, rhesus: <?= e($p['rhesus']) ?></small><em>Lihat profil</em></a>
<h3>Jadwal donormu</h3>
<a class="card" href="jadwal.php">
<?php if ($next): ?>
  <b><?= e($next['judul']) ?></b><small><?= e(tanggal($next['waktu_mulai'])) ?> · <?= e($next['lokasi']) ?></small>
<?php else: ?>
  <b>Belum ada jadwal donor</b><small>Jadwal yang kamu pilih akan tampil di sini.</small><em>Temukan jadwal</em>
<?php endif; ?>
</a>
<a class="card" href="panduan.php"><b>♡ Pertama kali donor?</b><small>Baca panduan persiapan donor</small></a>
<?php if ($user['role'] === 'admin'): ?><a class="card" href="admin.php"><b>⚙ Kelola jadwal (admin)</b></a><?php endif;
page_end('beranda');
