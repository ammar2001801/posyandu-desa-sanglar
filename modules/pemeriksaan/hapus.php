<?php
/**
 * SISTEM INFORMASI POSYANDU DIGITAL
 * File: modules/pemeriksaan/hapus.php
 * Hapus Data Pemeriksaan Balita
 */
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/functions.php';

require_login();

$db = get_db();
$id = (int)($_GET['id'] ?? 0);

if ($id > 0) {
    $stmtCheck = $db->prepare("SELECT balita_id FROM pemeriksaan_balita WHERE id = :id LIMIT 1");
    $stmtCheck->execute([':id' => $id]);
    $periksa = $stmtCheck->fetch();

    if ($periksa) {
        $stmtDelete = $db->prepare("DELETE FROM pemeriksaan_balita WHERE id = :id");
        $stmtDelete->execute([':id' => $id]);
        set_flash('success', 'Catatan pemeriksaan balita berhasil dihapus.');
        header('Location: ' . base_url('modules/balita/detail.php?id=' . $periksa['balita_id']));
        exit;
    }
}

set_flash('danger', 'Data pemeriksaan tidak ditemukan.');
header('Location: ' . base_url('modules/pemeriksaan/index.php'));
exit;
