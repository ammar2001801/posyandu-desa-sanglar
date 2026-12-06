<?php
/**
 * SISTEM INFORMASI POSYANDU DIGITAL
 * File: modules/balita/hapus.php
 * Hapus Data Balita
 */
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/functions.php';

require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    set_flash('danger', 'Permintaan hapus harus melalui tombol hapus yang sah.');
    header('Location: ' . base_url('modules/balita/index.php'));
    exit;
}
verify_csrf();

$db = get_db();
$id = (int)($_POST['id'] ?? 0);

if ($id > 0) {
    $stmtCheck = $db->prepare("SELECT nama_balita FROM balita WHERE id = :id LIMIT 1");
    $stmtCheck->execute([':id' => $id]);
    $balita = $stmtCheck->fetch();

    if ($balita) {
        $stmtDelete = $db->prepare("DELETE FROM balita WHERE id = :id");
        $stmtDelete->execute([':id' => $id]);
        set_flash('success', "Data balita <strong>{$balita['nama_balita']}</strong> berhasil dihapus.");
    } else {
        set_flash('danger', 'Data balita tidak ditemukan.');
    }
}

header('Location: ' . base_url('modules/balita/index.php'));
exit;
