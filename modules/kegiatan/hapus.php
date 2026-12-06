<?php
/**
 * SISTEM INFORMASI POSYANDU DIGITAL
 * File: modules/kegiatan/hapus.php
 * Hapus Jadwal Kegiatan
 */
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/functions.php';

require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    set_flash('danger', 'Permintaan hapus harus melalui tombol hapus yang sah.');
    header('Location: ' . base_url('modules/kegiatan/index.php'));
    exit;
}
verify_csrf();

$db = get_db();
$id = (int)($_POST['id'] ?? 0);

if ($id > 0) {
    $stmtCheck = $db->prepare("SELECT nama_kegiatan FROM kegiatan_posyandu WHERE id = :id LIMIT 1");
    $stmtCheck->execute([':id' => $id]);
    $keg = $stmtCheck->fetch();

    if ($keg) {
        $stmtDelete = $db->prepare("DELETE FROM kegiatan_posyandu WHERE id = :id");
        $stmtDelete->execute([':id' => $id]);
        set_flash('success', "Kegiatan <strong>{$keg['nama_kegiatan']}</strong> berhasil dihapus.");
    } else {
        set_flash('danger', 'Kegiatan tidak ditemukan.');
    }
}

header('Location: ' . base_url('modules/kegiatan/index.php'));
exit;
