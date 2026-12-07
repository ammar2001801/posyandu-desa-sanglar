<?php
/**
 * SISTEM INFORMASI POSYANDU DIGITAL
 * File: modules/ibu-hamil/detail.php
 * Detail Ibu Hamil & Riwayat Pemeriksaan Antenatal Care (ANC)
 */
$pageTitle = 'Detail & Riwayat ANC Ibu Hamil';
$activeMenu = 'ibu-hamil';

require_once __DIR__ . '/../../layouts/header.php';
require_once __DIR__ . '/../../layouts/sidebar.php';
require_once __DIR__ . '/../../layouts/navbar.php';

$db = get_db();
$id = (int)($_GET['id'] ?? 0);

// Ambil data ibu hamil
$stmt = $db->prepare("SELECT * FROM ibu_hamil WHERE id = :id LIMIT 1");
$stmt->execute([':id' => $id]);
$bumil = $stmt->fetch();

if (!$bumil) {
    set_flash('danger', 'Data ibu hamil tidak ditemukan!');
    header('Location: ' . base_url('modules/ibu-hamil/index.php'));
    exit;
}

// Proses Tambah Pemeriksaan ANC Baru (Jika disubmit)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action_periksa_bumil'])) {
    verify_csrf();

    $tgl_periksa   = clean($_POST['tanggal_pemeriksaan'] ?? date('Y-m-d'));
    $usia_mgg      = (int)($_POST['usia_kehamilan_minggu'] ?? $bumil['usia_kehamilan']);
    $bb            = (float)($_POST['berat_badan'] ?? 50.0);
    $td            = clean($_POST['tekanan_darah'] ?? '120/80');
    $tfu           = (float)($_POST['tinggi_fundus'] ?? 0);
    $djj           = (int)($_POST['djj'] ?? 140);
    $lila          = (float)($_POST['lila'] ?? 24.0);
    $status_kes    = clean($_POST['status_kesehatan'] ?? 'Sehat');
    $keluhan       = clean($_POST['keluhan'] ?? '-');
    $saran         = clean($_POST['saran'] ?? '');
    $nama_petugas  = clean($_POST['nama_pemeriksa'] ?? $user['nama_lengkap']);

    $stmtAddAnc = $db->prepare("INSERT INTO pemeriksaan_ibu_hamil 
        (ibu_hamil_id, kader_id, tanggal_pemeriksaan, usia_kehamilan_minggu, berat_badan, tekanan_darah, tinggi_fundus, djj, lila, status_kesehatan, keluhan, saran, nama_pemeriksa)
        VALUES 
        (:bumil_id, :kader_id, :tgl, :usia, :bb, :td, :tfu, :djj, :lila, :status_kes, :keluhan, :saran, :petugas)");
    
    $stmtAddAnc->execute([
        ':bumil_id' => $id,
        ':kader_id' => $user['kader_id'],
        ':tgl'      => $tgl_periksa,
        ':usia'     => $usia_mgg,
        ':bb'       => $bb,
        ':td'       => $td,
        ':tfu'      => $tfu,
        ':djj'      => $djj,
        ':lila'     => $lila,
        ':status_kes' => $status_kes,
        ':keluhan'  => $keluhan,
        ':saran'    => $saran,
        ':petugas'  => $nama_petugas
    ]);

    // Update usia kehamilan di tabel utama
    $db->prepare("UPDATE ibu_hamil SET usia_kehamilan = :usia WHERE id = :id")->execute([':usia' => $usia_mgg, ':id' => $id]);

    set_flash('success', 'Catatan pemeriksaan kehamilan (ANC) berhasil disimpan!');
    header('Location: ' . base_url('modules/ibu-hamil/detail.php?id=' . $id));
    exit;
}

// Ambil riwayat pemeriksaan ANC
$stmtANC = $db->prepare("SELECT * FROM pemeriksaan_ibu_hamil WHERE ibu_hamil_id = :id ORDER BY tanggal_pemeriksaan DESC");
$stmtANC->execute([':id' => $id]);
$riwayatANC = $stmtANC->fetchAll();
?>

<!-- Header Section -->
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
    <div>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-1">
                <li class="breadcrumb-item"><a href="<?= base_url('modules/ibu-hamil/index.php') ?>">Data Ibu Hamil</a></li>
                <li class="breadcrumb-item active"><?= htmlspecialchars($bumil['nama_ibu']) ?></li>
            </ol>
        </nav>
        <h3 class="fw-bold text-dark mb-0">Kartu Pemeriksaan Ibu Hamil (ANC)</h3>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <?php
            $waMsgBumil = "Assalamu'alaikum Ibu {$bumil['nama_ibu']}, kami dari " . get_setting('nama_posyandu', 'Posyandu Desa Sanglar') . " mengingatkan jadwal pemeriksaan kehamilan (ANC) rutin (Usia kehamilan {$bumil['usia_kehamilan']} minggu, HPL " . tgl_indo($bumil['hpl']) . "). Mohon membawa Buku KIA ya Ibu. Terima kasih.";
            $waUrlBumil = !empty($bumil['no_telp']) ? wa_link($bumil['no_telp'], $waMsgBumil) : '';
        ?>
        <?php if (!empty($waUrlBumil)): ?>
            <a href="<?= htmlspecialchars($waUrlBumil) ?>" target="_blank" class="btn btn-success text-white rounded-3 shadow-sm">
                <i class="bi bi-whatsapp me-1"></i> Pengingat WA
            </a>
        <?php endif; ?>
        <button type="button" class="btn btn-primary-custom shadow-sm" data-bs-toggle="modal" data-bs-target="#modalPeriksaANC">
            <i class="bi bi-plus-lg me-1"></i> Catat Periksa ANC
        </button>
        <a href="<?= base_url('modules/ibu-hamil/edit.php?id=' . $bumil['id']) ?>" class="btn btn-outline-primary rounded-3">
            <i class="bi bi-pencil-square me-1"></i> Edit Data
        </a>
        <button onclick="window.print()" class="btn btn-light border rounded-3">
            <i class="bi bi-printer me-1"></i> Cetak Kartu
        </button>
    </div>
</div>

<div class="row g-4">
    <!-- Profil Ibu Hamil Card -->
    <div class="col-lg-4">
        <div class="card-modern p-4">
            <div class="text-center mb-3">
                <div class="user-avatar-circle mx-auto mb-2" style="width: 75px; height: 75px; font-size: 2rem; background: #ffe4e6; color: #e11d48;">
                    <i class="fa-solid fa-person-pregnant"></i>
                </div>
                <h4 class="fw-bold text-dark mb-0"><?= htmlspecialchars($bumil['nama_ibu']) ?></h4>
                <div class="small text-muted mb-2">NIK: <?= render_nik($bumil['nik'], true) ?></div>
                <div><?= badge_status_hamil($bumil['status_kehamilan']) ?></div>
            </div>

            <div class="border-top pt-3 small">
                <div class="d-flex justify-content-between py-1.5 border-bottom">
                    <span class="text-muted">Usia Kehamilan:</span>
                    <span class="fw-bold text-primary"><?= $bumil['usia_kehamilan'] ?> Minggu</span>
                </div>
                <div class="d-flex justify-content-between py-1.5 border-bottom">
                    <span class="text-muted">Hari Perkiraan Lahir:</span>
                    <span class="fw-bold text-danger"><?= tgl_indo($bumil['hpl']) ?></span>
                </div>
                <div class="d-flex justify-content-between py-1.5 border-bottom">
                    <span class="text-muted">Hitung Mundur HPL:</span>
                    <?php
                    $diff = (new DateTime())->diff(new DateTime($bumil['hpl']));
                    if ($diff->invert) {
                        echo '<span class="fw-bold text-muted">Lewat HPL</span>';
                    } else {
                        echo '<span class="fw-bold text-success">' . $diff->days . ' Hari Lagi</span>';
                    }
                    ?>
                </div>
                <div class="d-flex justify-content-between py-1.5 border-bottom">
                    <span class="text-muted">Suami:</span>
                    <span class="fw-medium text-dark"><?= htmlspecialchars($bumil['nama_suami'] ?: '-') ?></span>
                </div>
                <div class="d-flex justify-content-between py-1.5 border-bottom">
                    <span class="text-muted">Golongan Darah / TB:</span>
                    <span class="fw-medium text-dark"><?= $bumil['golongan_darah'] ?> / <?= $bumil['tinggi_badan'] ?> cm</span>
                </div>
                <div class="d-flex justify-content-between py-1.5 border-bottom">
                    <span class="text-muted">No. Telepon:</span>
                    <a href="https://wa.me/<?= preg_replace('/^0/', '62', preg_replace('/[^0-9]/', '', $bumil['no_telp'])) ?>" target="_blank" class="text-success fw-medium">
                        <i class="bi bi-whatsapp me-1"></i> <?= htmlspecialchars($bumil['no_telp']) ?>
                    </a>
                </div>
                <div class="py-2 border-bottom">
                    <span class="text-muted d-block mb-1">Alamat Domisili:</span>
                    <span class="text-dark"><?= htmlspecialchars($bumil['alamat']) ?></span>
                </div>
                <?php if (!empty($bumil['catatan_kesehatan'])): ?>
                    <div class="py-2">
                        <span class="text-muted d-block mb-1">Catatan Khusus:</span>
                        <div class="p-2 bg-light rounded text-secondary"><?= nl2br(htmlspecialchars($bumil['catatan_kesehatan'])) ?></div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Riwayat Pemeriksaan ANC -->
    <div class="col-lg-8">
        <div class="card-modern">
            <div class="card-header-modern">
                <div class="d-flex align-items-center gap-2">
                    <i class="fa-solid fa-notes-medical text-primary fs-5"></i>
                    <h5 class="card-title-modern">Riwayat Pemeriksaan Antenatal Care (ANC)</h5>
                </div>
                <span class="badge bg-light text-dark border"><?= count($riwayatANC) ?> Kali Periksa</span>
            </div>
            <div class="table-responsive">
                <table class="table-modern">
                    <thead>
                        <tr>
                            <th>Tgl Periksa</th>
                            <th>Usia</th>
                            <th>BB</th>
                            <th>Tekanan Darah</th>
                            <th>TFU</th>
                            <th>DJJ</th>
                            <th>LiLA</th>
                            <th>Status & Saran</th>
                            <th>Pemeriksa</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($riwayatANC)): ?>
                            <tr>
                                <td colspan="9" class="text-center py-5 text-muted">
                                    <i class="bi bi-journal-medical fs-2 d-block mb-2 text-secondary"></i>
                                    Belum ada catatan pemeriksaan ANC. Klik tombol <strong>Catat Periksa ANC</strong> untuk memulai.
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($riwayatANC as $anc): ?>
                                <tr>
                                    <td class="fw-semibold text-dark"><?= tgl_indo($anc['tanggal_pemeriksaan']) ?></td>
                                    <td><span class="badge bg-light text-dark"><?= $anc['usia_kehamilan_minggu'] ?> Mgg</span></td>
                                    <td><strong><?= $anc['berat_badan'] ?> kg</strong></td>
                                    <td><span class="badge bg-secondary-subtle text-dark"><?= htmlspecialchars($anc['tekanan_darah']) ?></span></td>
                                    <td><?= $anc['tinggi_fundus'] ? $anc['tinggi_fundus'] . ' cm' : '-' ?></td>
                                    <td><?= $anc['djj'] ? $anc['djj'] . ' bpm' : '-' ?></td>
                                    <td>
                                        <span class="<?= ($anc['lila'] && $anc['lila'] < 23.5) ? 'text-danger fw-bold' : '' ?>">
                                            <?= $anc['lila'] ? $anc['lila'] . ' cm' : '-' ?>
                                        </span>
                                    </td>
                                    <td>
                                        <div class="fw-semibold"><?= htmlspecialchars($anc['status_kesehatan']) ?></div>
                                        <div class="small text-muted"><?= htmlspecialchars($anc['saran'] ?: '-') ?></div>
                                    </td>
                                    <td class="small"><?= htmlspecialchars($anc['nama_pemeriksa']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal Catat Pemeriksaan ANC Baru -->
<div class="modal fade" id="modalPeriksaANC" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content rounded-4 border-0 shadow-lg overflow-hidden">
            <div style="height: 4px; background: linear-gradient(90deg, #ec4899 0%, #f472b6 50%, #a855f7 100%);"></div>
            <div class="modal-header border-bottom px-4 py-3">
                <div class="d-flex align-items-center gap-2">
                    <div class="form-section-icon" style="width:36px;height:36px;">
                        <i class="fa-solid fa-stethoscope"></i>
                    </div>
                    <div>
                        <h5 class="modal-title fw-bold text-dark mb-0">Form Pemeriksaan Kehamilan (ANC)</h5>
                        <small class="text-muted">Catat perkembangan ibu hamil & denyut jantung janin</small>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST" action="">
                <?= csrf_field() ?>
                <input type="hidden" name="action_periksa_bumil" value="1">

                <div class="modal-body px-4 py-4">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">
                                <span class="form-label-title"><i class="bi bi-calendar-event text-muted"></i> Tanggal Pemeriksaan</span>
                                <span class="badge-required">Wajib</span>
                            </label>
                            <div class="input-icon-group">
                                <i class="bi bi-calendar-date field-icon"></i>
                                <input type="date" name="tanggal_pemeriksaan" class="form-control" value="<?= date('Y-m-d') ?>" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">
                                <span class="form-label-title"><i class="fa-solid fa-clock-rotate-left text-muted"></i> Usia Kehamilan</span>
                                <span class="badge-required">Wajib</span>
                            </label>
                            <div class="input-group">
                                <input type="number" name="usia_kehamilan_minggu" class="form-control" value="<?= $bumil['usia_kehamilan'] ?>" required>
                                <span class="input-group-text">Minggu</span>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">
                                <span class="form-label-title"><i class="fa-solid fa-weight-scale text-muted"></i> Berat Badan Ibu</span>
                                <span class="badge-required">Wajib</span>
                            </label>
                            <div class="input-group">
                                <input type="number" step="0.1" name="berat_badan" class="form-control" placeholder="60.0" required>
                                <span class="input-group-text">kg</span>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">
                                <span class="form-label-title"><i class="fa-solid fa-heart-pulse text-muted"></i> Tekanan Darah</span>
                                <span class="badge-required">Wajib</span>
                            </label>
                            <div class="input-group">
                                <input type="text" name="tekanan_darah" class="form-control" placeholder="120/80" value="120/80" required>
                                <span class="input-group-text">mmHg</span>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">
                                <span class="form-label-title"><i class="fa-solid fa-ruler text-muted"></i> LiLA Ibu</span>
                                <span class="badge-optional">Opsional</span>
                            </label>
                            <div class="input-group">
                                <input type="number" step="0.1" name="lila" class="form-control" placeholder=">= 23.5" value="25.0">
                                <span class="input-group-text">cm</span>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">
                                <span class="form-label-title"><i class="fa-solid fa-arrows-up-down text-muted"></i> Tinggi Fundus (TFU)</span>
                                <span class="badge-optional">Opsional</span>
                            </label>
                            <div class="input-group">
                                <input type="number" step="0.1" name="tinggi_fundus" class="form-control" placeholder="0.0">
                                <span class="input-group-text">cm</span>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">
                                <span class="form-label-title"><i class="fa-solid fa-wave-square text-muted"></i> Denyut Janin (DJJ)</span>
                                <span class="badge-optional">Opsional</span>
                            </label>
                            <div class="input-group">
                                <input type="number" name="djj" class="form-control" placeholder="120-160" value="140">
                                <span class="input-group-text">bpm</span>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">
                                <span class="form-label-title"><i class="bi bi-shield-check text-muted"></i> Kondisi Kesehatan</span>
                                <span class="badge-optional">Status</span>
                            </label>
                            <div class="input-icon-group">
                                <i class="bi bi-check2-circle field-icon"></i>
                                <select name="status_kesehatan" class="form-select">
                                    <option value="Sehat">Sehat & Normal</option>
                                    <option value="Kurang Gizi / KEK">Kurang Gizi / KEK</option>
                                    <option value="Risiko Tinggi (Hipertensi)">Risiko Tinggi (Hipertensi)</option>
                                    <option value="Anemia">Anemia</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">
                                <span class="form-label-title"><i class="bi bi-activity text-muted"></i> Keluhan Ibu</span>
                                <span class="badge-optional">Catatan</span>
                            </label>
                            <div class="input-icon-group">
                                <i class="bi bi-heart-pulse field-icon"></i>
                                <input type="text" name="keluhan" class="form-control" placeholder="Mual, pusing, atau tidak ada keluhan" value="-">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">
                                <span class="form-label-title"><i class="fa-solid fa-user-nurse text-muted"></i> Pemeriksa / Bidan</span>
                                <span class="badge-required">Wajib</span>
                            </label>
                            <div class="input-icon-group">
                                <i class="fa-solid fa-user-doctor field-icon"></i>
                                <input type="text" name="nama_pemeriksa" class="form-control" value="<?= htmlspecialchars($user['nama_lengkap']) ?>" required>
                            </div>
                        </div>
                        <div class="col-12">
                            <label class="form-label">
                                <span class="form-label-title"><i class="bi bi-chat-square-text text-muted"></i> Tindakan & Saran Medis</span>
                                <span class="badge-optional">Saran</span>
                            </label>
                            <div class="input-icon-group">
                                <i class="bi bi-journal-medical field-icon" style="top: 18px;"></i>
                                <textarea name="saran" class="form-control" rows="2" placeholder="Pemberian suplemen Fe (tablet tambah darah), anjuran istirahat, dsb."></textarea>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="modal-footer px-4 pb-4 border-top pt-3">
                    <button type="button" class="btn btn-glass-dark px-4" data-bs-dismiss="modal"><i class="bi bi-x-circle"></i> Tutup</button>
                    <button type="submit" class="btn btn-gradient-success btn-shine px-4">
                        <i class="bi bi-check2-circle"></i> Simpan Hasil Pemeriksaan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../../layouts/footer.php'; ?>
