<?php
require 'includes/init.php';
require 'includes/layout.php';
if (!empty($_SESSION['user_id'])) redirect('beranda.php');

$errors = [];
$email = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = strtolower(post('email'));
    $u = query('SELECT * FROM users WHERE email_kampus = ?', [$email])->fetch();
    if ($u && password_verify($_POST['password'] ?? '', $u['password'])) {
        session_regenerate_id(true);
        $_SESSION['user_id'] = $u['id_user'];
        redirect(pendonor($u['id_user']) ? 'beranda.php' : 'profil.php');
    }
    $errors[] = 'Email atau password salah.';
}
page_start('Masuk'); ?>
<header class="brand">Campus Blood Emergency</header>
<h2 class="center blue">Masuk dengan Email kampus</h2>
<?php errors($errors); ?>
<form method="post">
  <?= csrf_field() ?>
  <label>Email kampus<input type="email" name="email" placeholder="nama@kampus.ac.id" value="<?= e($email) ?>" required></label>
  <label>Password<input type="password" name="password" placeholder="Password" required></label>
  <button class="btn">Masuk</button>
</form>
<p class="center">Belum punya akun? <a href="daftar.php">Daftar</a></p>
<?php page_end();
