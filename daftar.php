<?php
require 'includes/init.php';
require 'includes/layout.php';

$errors = [];
$email = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = strtolower(post('email'));
    $pass = $_POST['password'] ?? '';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || !str_ends_with($email, '.ac.id') || strlen($email) > 100)
        $errors[] = 'Gunakan email kampus (berakhiran .ac.id).';
    if (strlen($pass) < 8) $errors[] = 'Password minimal 8 karakter.';
    if (!$errors && query('SELECT 1 FROM users WHERE email_kampus = ?', [$email])->fetch())
        $errors[] = 'Email sudah terdaftar.';
    if (!$errors) {
        query('INSERT INTO users (email_kampus, password) VALUES (?, ?)', [$email, password_hash($pass, PASSWORD_DEFAULT)]);
        session_regenerate_id(true);
        $_SESSION['user_id'] = $pdo->lastInsertId();
        redirect('profil.php');
    }
}
page_start('Daftar'); ?>
<header class="brand">Campus Blood Emergency</header>
<h2 class="center blue">Buat akun</h2>
<?php errors($errors); ?>
<form method="post">
  <?= csrf_field() ?>
  <label>Email kampus<input type="email" name="email" placeholder="nama@kampus.ac.id" value="<?= e($email) ?>" required></label>
  <label>Password<input type="password" name="password" minlength="8" placeholder="Minimal 8 karakter" required></label>
  <button class="btn">Daftar</button>
</form>
<p class="center"><a href="index.php">Sudah punya akun? Masuk</a></p>
<?php page_end();
