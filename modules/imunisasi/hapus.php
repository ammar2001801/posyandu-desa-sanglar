<?php
/**
 * SISTEM INFORMASI POSYANDU DIGITAL
 * File: modules/imunisasi/hapus.php
 * Hapus Data Imunisasi Balita
 */
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/functions.php';

require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    set_flash('danger', 'Permintaan hapus harus melalui tombol hapus yang sah.');
    header('Location: ' . base_url('modules/imunisasi/index.php'));
    exit;
}
verify_csrf();

$db = get_db();
$id = (int)($_POST['id'] ?? 0);

if ($id > 0) {
    $stmtCheck = $db->prepare("SELECT balita_id, jenis_imunisasi FROM imunisasi WHERE id = :id LIMIT 1");
    $stmtCheck->execute([':id' => $id]);
    $imun = $stmtCheck->fetch();

    if ($imun) {
        $stmtDelete = $db->prepare("DELETE FROM imunisasi WHERE id = :id");
        $stmtDelete->execute([':id' => $id]);
        set_flash('success', "Catatan imunisasi <strong>{$imun['jenis_imunisasi']}</strong> berhasil dihapus.");
        header('Location: ' . base_url('modules/balita/detail.php?id=' . $imun['balita_id']));
        exit;
    }
}

set_flash('danger', 'Data imunisasi tidak ditemukan.');
header('Location: ' . base_url('modules/imunisasi/index.php'));
exit;
