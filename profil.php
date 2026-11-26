<?php
require 'includes/init.php';
require 'includes/layout.php';
$user = require_login();
$p = pendonor($user['id_user']);
$golongan = ['A','B','AB','O','Belum Tahu'];
$rhesus = ['+','-','Belum Tahu'];
$fields = [
    'nama_lengkap' => ['Nama Lengkap', 100],
    'nim_id_civitas' => ['NIM / ID Civitas', 30],
    'no_telepon' => ['Nomor Telepon', 20],
    'fakultas_unit' => ['Fakultas / Unit', 100],
];
$errors = [];
$data = $p ?: [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($fields as $key => [$label, $max]) {
        $data[$key] = post($key);
        if ($data[$key] === '' || mb_strlen($data[$key]) > $max) $errors[] = "$label wajib diisi (maksimal $max karakter).";
    }
    $data['golongan_darah'] = post('golongan_darah');
    $data['rhesus'] = post('rhesus');
    $data['bersedia_donor'] = isset($_POST['bersedia_donor']) ? 1 : 0;
    if (!preg_match('/^\+?[0-9]{8,15}$/', $data['no_telepon'])) $errors[] = 'Nomor telepon harus 8-15 digit.';
    if (!in_array($data['golongan_darah'], $golongan, true)) $errors[] = 'Pilih golongan darah.';
    if (!in_array($data['rhesus'], $rhesus, true)) $errors[] = 'Pilih rhesus.';
    if (query('SELECT 1 FROM pendonor WHERE nim_id_civitas = ? AND user_id <> ?', [$data['nim_id_civitas'], $user['id_user']])->fetch())
        $errors[] = 'NIM / ID Civitas sudah dipakai akun lain.';

    if (!$errors) {
        $cols = ['nama_lengkap','nim_id_civitas','no_telepon','fakultas_unit','golongan_darah','rhesus','bersedia_donor'];
        $values = array_map(fn($c) => $data[$c], $cols);
        if ($p) {
            query('UPDATE pendonor SET ' . implode(' = ?, ', $cols) . ' = ? WHERE user_id = ?', [...$values, $user['id_user']]);
        } else {
            query('INSERT INTO pendonor (' . implode(',', $cols) . ', user_id) VALUES (?,?,?,?,?,?,?,?)', [...$values, $user['id_user']]);
        }
        flash('Profil pendonor berhasil disimpan');
        redirect('beranda.php');
    }
}

function pilihan($name, $options, $selected) {
    echo '<div class="chips">';
    foreach ($options as $o) {
        echo '<label><input type="radio" name="' . $name . '" value="' . e($o) . '" required' . ($selected === $o ? ' checked' : '') . '><span>' . e($o) . '</span></label>';
    }
    echo '</div>';
}
page_start('Profil'); ?>
<h1 class="center">Lengkapi Profil Pendonor</h1>
<?php errors($errors); ?>
<form method="post">
  <?= csrf_field() ?>
  <h3>Identitas</h3>
  <?php foreach ($fields as $key => [$label, $max]): ?>
    <label><?= $label ?><input type="<?= $key === 'no_telepon' ? 'tel' : 'text' ?>" name="<?= $key ?>" maxlength="<?= $max ?>" value="<?= e($data[$key] ?? '') ?>" required></label>
  <?php endforeach; ?>
  <h3>Golongan Darah</h3>
  <?php pilihan('golongan_darah', $golongan, $data['golongan_darah'] ?? null); ?>
  <h3>Rhesus</h3>
  <?php pilihan('rhesus', $rhesus, $data['rhesus'] ?? null); ?>
  <label class="switch"><input type="checkbox" name="bersedia_donor" <?= !empty($data['bersedia_donor']) ? 'checked' : '' ?>> Saya bersedia menjadi pendonor darah</label>
  <button class="btn">Simpan Profil Pendonor</button>
</form>
<?php if ($p): ?>
<form method="post" action="logout.php"><?= csrf_field() ?><button class="btn outline">Keluar</button></form>
<?php endif;
page_end($p ? 'profil' : null);
