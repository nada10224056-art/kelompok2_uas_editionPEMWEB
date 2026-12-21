-- HANYA untuk uji coba. Jangan dipakai di produksi (password publik). Gunakan: php cli/buat_akun.php
INSERT IGNORE INTO users (nama,email,password,role) VALUES
('Administrator','admin@uno.com','$2y$10$fo2/RGZBvgcW6TVzNZOKFe9FyjL/wfxSI3fEKAejJDl3qph9QutWC','admin'),
('Rizky Kapster','barber1@uno.com','$2y$10$5WVDKLWF4REaxEuQrHIiI.hGWYtbYoW7LylubjgO4ave6hNm4Gvxi','barber'),
('Dimas Kapster','barber2@uno.com','$2y$10$5WVDKLWF4REaxEuQrHIiI.hGWYtbYoW7LylubjgO4ave6hNm4Gvxi','barber'),
('Budi Pelanggan','pelanggan@uno.com','$2y$10$rVt/bBAWy./Jche9iqaP5O59JCKxSXZoZUVV6RYn6a2htKCt2gpKa','pelanggan');
