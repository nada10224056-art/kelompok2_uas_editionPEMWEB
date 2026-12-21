<?php
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
require __DIR__ . '/../backend/antrean.php';
echo date('c') . ' booking dihanguskan: ' . cekDanHanguskanAntrean() . PHP_EOL;
