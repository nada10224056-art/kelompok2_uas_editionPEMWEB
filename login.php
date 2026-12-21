<?php
require 'api/middleware.php';
if (role()) { header('Location: index.php'); exit; }
kepala('Masuk'); ?>
<main class="grid two">
 <section class="card"><h2>Masuk</h2><?= form('login') ?>
  <label>Masuk sebagai<select name="role"><option value="pelanggan">Pelanggan</option><option value="barber">Barber</option><option value="admin">Admin</option></select></label>
<label>
 Email / No. HP
 <input name="email" type="text" placeholder="Masukkan email atau nomor HP" autocomplete="username" required>
</label>

<label>
 Password
 <input type="password" name="password" placeholder="Masukkan password" autocomplete="current-password" required>
</label><button class="btn">Masuk</button></form></section>
 <section class="card"><h2>Daftar pelanggan baru</h2><?= form('register') ?>
  <label>Nama lengkap<input name="nama" required maxlength="100"></label>
  <label>Email / No. HP<input name="email" required maxlength="100"></label>
  <label>Password (minimal 6 karakter)<input type="password" name="password" minlength="6" required></label><button class="btn ghost">Daftar</button></form></section>
</main>
<?php kaki();
