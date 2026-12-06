<?php
/**
 * SISTEM INFORMASI POSYANDU DIGITAL
 * File: modules/pengaturan/backup.php
 * Backup Database 1-Klik ke Format .SQL (Kompatibel MySQL & SQLite, Khusus Admin)
 */
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/functions.php';

require_admin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . base_url('modules/pengaturan/index.php'));
    exit;
}
verify_csrf();

$db = get_db();
ensure_settings_table($db);
ensure_lansia_tables($db);

$tables = [
    'pengaturan_posyandu',
    'kader',
    'users',
    'balita',
    'ibu_hamil',
    'lansia',
    'pemeriksaan_balita',
    'pemeriksaan_ibu_hamil',
    'pemeriksaan_lansia',
    'imunisasi',
    'kegiatan_posyandu',
];

$filename = 'Backup_Posyandu_' . date('Ymd_His') . '.sql';

// Bersihkan output buffer sebelum kirim file unduhan
while (ob_get_level() > 0) {
    ob_end_clean();
}

header('Content-Type: application/sql; charset=utf-8');
header('Content-Disposition: attachment; filename="' . $filename . '"');
header('Pragma: no-cache');
header('Expires: 0');

echo "-- ==========================================================\n";
echo "-- BACKUP DATABASE SISTEM INFORMASI POSYANDU DIGITAL\n";
echo "-- Posyandu : " . get_setting('nama_posyandu', 'Posyandu Desa Sanglar') . "\n";
echo "-- Tanggal  : " . date('Y-m-d H:i:s') . "\n";
echo "-- ==========================================================\n\n";
echo "SET FOREIGN_KEY_CHECKS = 0;\n\n";

foreach ($tables as $table) {
    try {
        $rows = $db->query("SELECT * FROM `{$table}`")->fetchAll(PDO::FETCH_ASSOC);
    } catch (Throwable $e) {
        continue;
    }

    echo "-- ----------------------------------------------------------\n";
    echo "-- Data Tabel: `{$table}` (" . count($rows) . " baris)\n";
    echo "-- ----------------------------------------------------------\n";

    if (empty($rows)) {
        echo "-- (Kosong)\n\n";
        continue;
    }

    echo "DELETE FROM `{$table}`;\n";
    $columns = array_keys($rows[0]);
    $colList = '`' . implode('`, `', $columns) . '`';

    foreach ($rows as $row) {
        $vals = [];
        foreach ($columns as $col) {
            $v = $row[$col];
            if ($v === null) {
                $vals[] = 'NULL';
            } elseif (is_int($v) || is_float($v)) {
                $vals[] = (string)$v;
            } else {
                $escaped = str_replace(
                    ["\\", "'", "\r", "\n"],
                    ["\\\\", "\\'", "\\r", "\\n"],
                    (string)$v
                );
                $vals[] = "'" . $escaped . "'";
            }
        }
        echo "INSERT INTO `{$table}` ({$colList}) VALUES (" . implode(', ', $vals) . ");\n";
    }
    echo "\n";
}

echo "SET FOREIGN_KEY_CHECKS = 1;\n";
exit;
