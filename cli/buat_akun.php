<?php
// php cli/buat_akun.php email@contoh.com "Nama" admin|barber   (password dibaca dari input; dipakai juga untuk ganti password)
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
require __DIR__ . '/../backend/koneksi.php';
[$_, $email, $nama, $role] = $argv + [null, null, null, 'admin'];
if (!$email || !$nama || !in_array($role, ['admin', 'barber', 'pelanggan'], true)) exit("Pemakaian: php cli/buat_akun.php email \"Nama\" admin|barber\n");
echo 'Password (min. 8 karakter): '; $pw = trim((string)fgets(STDIN));
if (strlen($pw) < 8) exit("Password terlalu pendek\n");
q("INSERT INTO users (nama,email,password,role) VALUES (?,?,?,?) ON DUPLICATE KEY UPDATE nama=VALUES(nama), password=VALUES(password), role=VALUES(role)", $nama, $email, password_hash($pw, PASSWORD_DEFAULT), $role);
echo "Akun $email ($role) tersimpan.\n";
