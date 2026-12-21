-- Untuk database LAMA (tabel users/layanan/booking versi awal). Aman dijalankan berulang. Backup dulu!
DROP PROCEDURE IF EXISTS uno_add_col;
DELIMITER $$
CREATE PROCEDURE uno_add_col(IN t VARCHAR(64), IN c VARCHAR(64), IN d VARCHAR(255))
BEGIN
 IF NOT EXISTS (SELECT 1 FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME=t AND COLUMN_NAME=c) THEN
  SET @s = CONCAT('ALTER TABLE `', t, '` ADD COLUMN `', c, '` ', d); PREPARE x FROM @s; EXECUTE x; DEALLOCATE PREPARE x;
 END IF;
END$$
DELIMITER ;
CALL uno_add_col('layanan','durasi_menit','INT NOT NULL DEFAULT 30');
CALL uno_add_col('layanan','deskripsi','TEXT NULL');
CALL uno_add_col('layanan','gambar','VARCHAR(255) NULL');
CALL uno_add_col('booking','batas_hangus','DATETIME NULL');
CALL uno_add_col('booking','waktu_hangus','DATETIME NULL');
DROP PROCEDURE uno_add_col;
ALTER TABLE booking MODIFY status ENUM('Menunggu Antrean','Sedang Dilayani','Selesai','Hangus','Dibatalkan') NOT NULL DEFAULT 'Menunggu Antrean';
UPDATE booking SET batas_hangus = TIMESTAMP(tanggal_booking,waktu_booking) + INTERVAL 15 MINUTE WHERE batas_hangus IS NULL;
-- Setelah ini jalankan schema.sql (membuat tabel baru + data awal bila masih kosong).
