<?php
/**
 * SISTEM INFORMASI POSYANDU DIGITAL
 * File: modules/ibu-hamil/hapus.php
 * Hapus Data Ibu Hamil
 */
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/functions.php';

require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    set_flash('danger', 'Permintaan hapus harus melalui tombol hapus yang sah.');
    header('Location: ' . base_url('modules/ibu-hamil/index.php'));
    exit;
}
verify_csrf();

$db = get_db();
$id = (int)($_POST['id'] ?? 0);

if ($id > 0) {
    $stmtCheck = $db->prepare("SELECT nama_ibu FROM ibu_hamil WHERE id = :id LIMIT 1");
    $stmtCheck->execute([':id' => $id]);
    $bumil = $stmtCheck->fetch();

    if ($bumil) {
        $stmtDelete = $db->prepare("DELETE FROM ibu_hamil WHERE id = :id");
        $stmtDelete->execute([':id' => $id]);
        set_flash('success', "Data ibu hamil <strong>{$bumil['nama_ibu']}</strong> berhasil dihapus.");
    } else {
        set_flash('danger', 'Data ibu hamil tidak ditemukan.');
    }
}

header('Location: ' . base_url('modules/ibu-hamil/index.php'));
exit;
