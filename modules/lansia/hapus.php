<?php
/**
 * SISTEM INFORMASI POSYANDU DIGITAL
 * File: modules/lansia/hapus.php
 * Hapus Data Posyandu Lansia (POST + CSRF)
 */
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/functions.php';

require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    set_flash('danger', 'Permintaan hapus harus melalui tombol hapus yang sah.');
    header('Location: ' . base_url('modules/lansia/index.php'));
    exit;
}
verify_csrf();

$db = get_db();
ensure_lansia_tables($db);
$id = (int)($_POST['id'] ?? 0);

if ($id > 0) {
    $stmtCheck = $db->prepare("SELECT nama_lansia FROM lansia WHERE id = :id LIMIT 1");
    $stmtCheck->execute([':id' => $id]);
    $lansia = $stmtCheck->fetch();

    if ($lansia) {
        $db->prepare("DELETE FROM lansia WHERE id = :id")->execute([':id' => $id]);
        set_flash('success', "Data lansia <strong>{$lansia['nama_lansia']}</strong> berhasil dihapus.");
    } else {
        set_flash('danger', 'Data lansia tidak ditemukan.');
    }
}

header('Location: ' . base_url('modules/lansia/index.php'));
exit;
