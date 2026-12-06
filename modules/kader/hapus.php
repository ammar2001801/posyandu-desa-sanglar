<?php
/**
 * SISTEM INFORMASI POSYANDU DIGITAL
 * File: modules/kader/hapus.php
 * Hapus Data Kader & Akun
 */
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/functions.php';

require_admin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    set_flash('danger', 'Permintaan hapus harus melalui tombol hapus yang sah.');
    header('Location: ' . base_url('modules/kader/index.php'));
    exit;
}
verify_csrf();

$db = get_db();
$id = (int)($_POST['id'] ?? 0);
$currentUser = current_user();

if ($id > 0) {
    // Ambil info kader
    $stmt = $db->prepare("SELECT k.*, u.id as user_id FROM kader k LEFT JOIN users u ON u.kader_id = k.id WHERE k.id = :id LIMIT 1");
    $stmt->execute([':id' => $id]);
    $kader = $stmt->fetch();

    if ($kader) {
        // Cek apakah akun ini adalah akun yang sedang aktif login
        if ($kader['user_id'] && $kader['user_id'] == $currentUser['id']) {
            set_flash('danger', 'Anda tidak dapat menghapus akun kader Anda sendiri yang sedang aktif digunakan.');
            header('Location: ' . base_url('modules/kader/index.php'));
            exit;
        }

        try {
            $db->beginTransaction();

            // Hapus user yang terkait
            if ($kader['user_id']) {
                $db->prepare("DELETE FROM users WHERE id = :uid")->execute([':uid' => $kader['user_id']]);
            }

            // Hapus kader
            $db->prepare("DELETE FROM kader WHERE id = :id")->execute([':id' => $id]);

            $db->commit();
            set_flash('success', "Kader <strong>{$kader['nama_kader']}</strong> dan akunnya berhasil dihapus.");

        } catch (Exception $e) {
            $db->rollBack();
            set_flash('danger', 'Gagal menghapus kader: ' . $e->getMessage());
        }
    } else {
        set_flash('danger', 'Data kader tidak ditemukan.');
    }
}

header('Location: ' . base_url('modules/kader/index.php'));
exit;
