<?php
/**
 * SISTEM INFORMASI POSYANDU DIGITAL
 * File: modules/pemeriksaan/tambah.php
 * Pencatatan Pemeriksaan Balita Baru dengan Kalkulator Status Gizi Realtime
 */
$pageTitle = 'Catat Pemeriksaan Balita';
$activeMenu = 'pemeriksaan';

require_once __DIR__ . '/../../layouts/header.php';
require_once __DIR__ . '/../../layouts/sidebar.php';
require_once __DIR__ . '/../../layouts/navbar.php';

$db = get_db();
$selected_balita_id = (int)($_GET['balita_id'] ?? 0);

// Ambil daftar balita aktif
$balitaList = $db->query("SELECT id, nik, nama_balita, jenis_kelamin, tanggal_lahir FROM balita WHERE status_aktif = 1 ORDER BY nama_balita ASC")->fetchAll();

// Ambil daftar kader
$kaderList = $db->query("SELECT id, nama_kader, jabatan FROM kader WHERE status_aktif = 1 ORDER BY nama_kader ASC")->fetchAll();

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $balita_id           = (int)($_POST['balita_id'] ?? 0);
    $kader_id            = !empty($_POST['kader_id']) ? (int)$_POST['kader_id'] : null;
    $tanggal_pemeriksaan = clean($_POST['tanggal_pemeriksaan'] ?? date('Y-m-d'));
    $usia_bulan          = (int)($_POST['usia_bulan'] ?? 0);
    $berat_badan         = (float)($_POST['berat_badan'] ?? 0);
    $tinggi_badan        = (float)($_POST['tinggi_badan'] ?? 0);
    $lingkar_kepala      = !empty($_POST['lingkar_kepala']) ? (float)$_POST['lingkar_kepala'] : null;
    $lingkar_lengan      = !empty($_POST['lingkar_lengan']) ? (float)$_POST['lingkar_lengan'] : null;
    $status_gizi         = clean($_POST['status_gizi'] ?? 'Gizi Baik (Normal)');
    $asi_eksklusif       = clean($_POST['asi_eksklusif'] ?? 'Ya');
    $vitamin_a           = clean($_POST['vitamin_a'] ?? 'Tidak');
    $obat_cacing         = clean($_POST['obat_cacing'] ?? 'Tidak');
    $keluhan             = clean($_POST['keluhan'] ?? '-');
    $catatan             = clean($_POST['catatan'] ?? '');

    if ($balita_id <= 0 || empty($tanggal_pemeriksaan) || $berat_badan <= 0 || $tinggi_badan <= 0) {
        $error = 'Pilih balita, tanggal pemeriksaan, serta masukkan berat dan tinggi badan yang valid.';
    } else {
        $sqlInsert = "INSERT INTO pemeriksaan_balita 
            (balita_id, kader_id, tanggal_pemeriksaan, usia_bulan, berat_badan, tinggi_badan, lingkar_kepala, lingkar_lengan, status_gizi, asi_eksklusif, vitamin_a, obat_cacing, keluhan, catatan) 
            VALUES 
            (:balita_id, :kader_id, :tanggal_pemeriksaan, :usia_bulan, :berat_badan, :tinggi_badan, :lingkar_kepala, :lingkar_lengan, :status_gizi, :asi_eksklusif, :vitamin_a, :obat_cacing, :keluhan, :catatan)";
        
        $stmt = $db->prepare($sqlInsert);
        $success = $stmt->execute([
            ':balita_id'           => $balita_id,
            ':kader_id'            => $kader_id,
            ':tanggal_pemeriksaan' => $tanggal_pemeriksaan,
            ':usia_bulan'          => $usia_bulan,
            ':berat_badan'         => $berat_badan,
            ':tinggi_badan'        => $tinggi_badan,
            ':lingkar_kepala'      => $lingkar_kepala,
            ':lingkar_lengan'      => $lingkar_lengan,
            ':status_gizi'         => $status_gizi,
            ':asi_eksklusif'       => $asi_eksklusif,
            ':vitamin_a'           => $vitamin_a,
            ':obat_cacing'         => $obat_cacing,
            ':keluhan'             => $keluhan,
            ':catatan'             => $catatan
        ]);

        if ($success) {
            set_flash('success', 'Hasil penimbangan dan pemeriksaan balita berhasil disimpan!');
            header('Location: ' . base_url('modules/balita/detail.php?id=' . $balita_id));
            exit;
        } else {
            $error = 'Gagal menyimpan hasil pemeriksaan balita.';
        }
    }
}
?>

<div class="row justify-content-center">
    <div class="col-lg-10 col-xl-9">
        <!-- Page Header -->
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
            <div>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-1 fs-sm">
                        <li class="breadcrumb-item"><a href="<?= base_url('modules/dashboard/index.php') ?>" class="text-muted text-decoration-none">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="<?= base_url('modules/pemeriksaan/index.php') ?>" class="text-muted text-decoration-none">Pemeriksaan Balita</a></li>
                        <li class="breadcrumb-item active text-success fw-semibold" aria-current="page">Catat Pemeriksaan</li>
                    </ol>
                </nav>
                <h3 class="fw-bold text-dark mb-1 d-flex align-items-center gap-2">
                    <span class="d-inline-flex align-items-center justify-content-center rounded-circle bg-emerald-subtle text-success p-2" style="width:42px;height:42px;">
                        <i class="fa-solid fa-weight-scale"></i>
                    </span>
                    Catat Pemeriksaan & Penimbangan
                </h3>
                <p class="text-muted mb-0">Input pengukuran antropometri balita dengan kalkulasi status gizi otomatis standar Kemenkes/WHO.</p>
            </div>
            <a href="<?= base_url('modules/pemeriksaan/index.php') ?>" class="btn btn-glass-dark">
                <i class="bi bi-arrow-left"></i> Kembali ke Daftar
            </a>
        </div>

        <?php if (!empty($error)): ?>
            <div class="alert alert-danger d-flex align-items-center rounded-4 shadow-sm mb-4 border-0 p-3" role="alert">
                <div class="rounded-circle bg-danger text-white p-2 me-3 d-flex align-items-center justify-content-center" style="width:36px;height:36px;">
                    <i class="bi bi-exclamation-triangle-fill"></i>
                </div>
                <div>
                    <h6 class="fw-bold mb-0">Terjadi Kesalahan</h6>
                    <small><?= $error ?></small>
                </div>
            </div>
        <?php endif; ?>

        <!-- Modern Card Form Wrapper -->
        <div class="card-form-wrapper">
            <form method="POST" action="">
                <?= csrf_field() ?>
                <input type="hidden" id="jenis_kelamin" value="L">

                <!-- Section 1: Balita & Waktu -->
                <div class="form-section-header">
                    <div class="form-section-icon">
                        <i class="fa-solid fa-baby"></i>
                    </div>
                    <div>
                        <h5 class="form-section-title">Sasaran Balita & Waktu Pemeriksaan</h5>
                        <p class="form-section-desc">Pilih balita yang hadir serta tanggal kunjungan posyandu.</p>
                    </div>
                </div>

                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <div class="form-group-modern">
                            <label class="form-label">
                                <span class="form-label-title"><i class="fa-solid fa-user-tag text-muted"></i> Nama Balita</span>
                                <span class="badge-required"><i class="bi bi-asterisk"></i> Wajib</span>
                            </label>
                            <div class="input-icon-group">
                                <i class="fa-solid fa-child-reaching field-icon"></i>
                                <select name="balita_id" id="balita_id" class="form-select" required onchange="handleBalitaChange(this)">
                                    <option value="">-- Pilih Nama Balita / NIK --</option>
                                    <?php foreach ($balitaList as $b): ?>
                                        <option value="<?= $b['id'] ?>" 
                                            data-dob="<?= $b['tanggal_lahir'] ?>" 
                                            data-jk="<?= $b['jenis_kelamin'] ?>"
                                            <?= ($selected_balita_id == $b['id']) ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($b['nama_balita']) ?> (NIK: <?= htmlspecialchars(mask_nik($b['nik'])) ?>) - <?= ($b['jenis_kelamin'] === 'L') ? 'Laki-laki' : 'Perempuan' ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="form-group-modern">
                            <label class="form-label">
                                <span class="form-label-title"><i class="fa-regular fa-calendar-check text-muted"></i> Tanggal Periksa</span>
                                <span class="badge-required"><i class="bi bi-asterisk"></i> Wajib</span>
                            </label>
                            <div class="input-icon-group">
                                <i class="bi bi-calendar-date field-icon"></i>
                                <input type="date" name="tanggal_pemeriksaan" id="tanggal_pemeriksaan" class="form-control" value="<?= date('Y-m-d') ?>" required onchange="updateUsiaBulan()">
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="form-group-modern">
                            <label class="form-label">
                                <span class="form-label-title"><i class="fa-solid fa-clock-rotate-left text-muted"></i> Usia Balita</span>
                                <span class="badge-required"><i class="bi bi-asterisk"></i> Wajib</span>
                            </label>
                            <div class="input-group">
                                <input type="number" name="usia_bulan" id="usia_bulan" class="form-control" value="0" min="0" max="60" required>
                                <span class="input-group-text">Bulan</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Section 2: Pengukuran Antropometri -->
                <div class="form-section-header">
                    <div class="form-section-icon">
                        <i class="fa-solid fa-ruler-combined"></i>
                    </div>
                    <div>
                        <h5 class="form-section-title">Pengukuran Fisik / Antropometri</h5>
                        <p class="form-section-desc">Masukkan hasil penimbangan dan pengukuran pita ukur standar.</p>
                    </div>
                </div>

                <div class="row g-3 mb-4">
                    <div class="col-md-3 col-sm-6">
                        <div class="form-group-modern">
                            <label class="form-label">
                                <span class="form-label-title"><i class="fa-solid fa-weight-scale text-muted"></i> Berat Badan</span>
                                <span class="badge-required"><i class="bi bi-asterisk"></i> Wajib</span>
                            </label>
                            <div class="input-group">
                                <input type="number" step="0.01" name="berat_badan" id="berat_badan" class="form-control" placeholder="0.00" required>
                                <span class="input-group-text">kg</span>
                            </div>
                            <div class="form-hint"><i class="bi bi-info-circle"></i> Timbangan digital bayi</div>
                        </div>
                    </div>

                    <div class="col-md-3 col-sm-6">
                        <div class="form-group-modern">
                            <label class="form-label">
                                <span class="form-label-title"><i class="fa-solid fa-arrows-up-down text-muted"></i> Tinggi Badan</span>
                                <span class="badge-required"><i class="bi bi-asterisk"></i> Wajib</span>
                            </label>
                            <div class="input-group">
                                <input type="number" step="0.1" name="tinggi_badan" id="tinggi_badan" class="form-control" placeholder="0.0" required>
                                <span class="input-group-text">cm</span>
                            </div>
                            <div class="form-hint"><i class="bi bi-info-circle"></i> Papan ukur / infantometer</div>
                        </div>
                    </div>

                    <div class="col-md-3 col-sm-6">
                        <div class="form-group-modern">
                            <label class="form-label">
                                <span class="form-label-title"><i class="fa-solid fa-circle-notch text-muted"></i> Lingkar Kepala</span>
                                <span class="badge-optional">Opsional</span>
                            </label>
                            <div class="input-group">
                                <input type="number" step="0.1" name="lingkar_kepala" id="lingkar_kepala" class="form-control" placeholder="0.0">
                                <span class="input-group-text">cm</span>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3 col-sm-6">
                        <div class="form-group-modern">
                            <label class="form-label">
                                <span class="form-label-title"><i class="fa-solid fa-hand-holding-heart text-muted"></i> Lingkar Lengan (LiLA)</span>
                                <span class="badge-optional">Opsional</span>
                            </label>
                            <div class="input-group">
                                <input type="number" step="0.1" name="lingkar_lengan" id="lingkar_lengan" class="form-control" placeholder="0.0">
                                <span class="input-group-text">cm</span>
                            </div>
                        </div>
                    </div>

                    <!-- Kotak Preview Kalkulasi Cerdas -->
                    <div class="col-12">
                        <div id="statusGiziPreview">
                            <div class="alert alert-light border d-flex align-items-center gap-3 p-3 rounded-4 text-muted small mb-0 shadow-sm">
                                <div class="rounded-circle bg-primary-subtle text-primary p-2 d-flex align-items-center justify-content-center" style="width:36px;height:36px;">
                                    <i class="bi bi-cpu fs-5"></i>
                                </div>
                                <div>
                                    <strong class="text-dark">Kalkulator Gizi Pintar Siap:</strong> Masukkan berat badan & tinggi badan di atas, sistem akan menganalisis status Z-score stunting secara otomatis.
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6 mt-3">
                        <div class="form-group-modern">
                            <label class="form-label">
                                <span class="form-label-title"><i class="fa-solid fa-heart-pulse text-muted"></i> Status Gizi Ditentukan</span>
                                <span class="badge-required"><i class="bi bi-asterisk"></i> Wajib</span>
                            </label>
                            <div class="input-icon-group">
                                <i class="bi bi-shield-check field-icon"></i>
                                <select name="status_gizi" id="status_gizi" class="form-select fw-semibold" required>
                                    <option value="Gizi Baik (Normal)">Gizi Baik (Normal)</option>
                                    <option value="Berisiko Stunting">Berisiko Stunting</option>
                                    <option value="Gizi Kurang">Gizi Kurang</option>
                                    <option value="Gizi Buruk">Gizi Buruk</option>
                                    <option value="Gizi Lebih">Gizi Lebih</option>
                                    <option value="Obesitas">Obesitas</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6 mt-3">
                        <div class="form-group-modern">
                            <label class="form-label">
                                <span class="form-label-title"><i class="fa-solid fa-user-nurse text-muted"></i> Kader / Petugas Pemeriksa</span>
                                <span class="badge-optional">Petugas</span>
                            </label>
                            <div class="input-icon-group">
                                <i class="fa-solid fa-user-check field-icon"></i>
                                <select name="kader_id" class="form-select">
                                    <option value="">-- Pilih Kader Pemeriksa --</option>
                                    <?php foreach ($kaderList as $k): ?>
                                        <option value="<?= $k['id'] ?>" <?= ($user['kader_id'] == $k['id']) ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($k['nama_kader']) ?> (<?= htmlspecialchars($k['jabatan']) ?>)
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Section 3: Intervensi & Catatan -->
                <div class="form-section-header">
                    <div class="form-section-icon">
                        <i class="fa-solid fa-pills"></i>
                    </div>
                    <div>
                        <h5 class="form-section-title">Intervensi Suplemen & Catatan Medis</h5>
                        <p class="form-section-desc">Pencatatan vitamin A, obat cacing, ASI eksklusif, dan anjuran PMT.</p>
                    </div>
                </div>

                <div class="row g-3 mb-4">
                    <div class="col-md-4">
                        <div class="form-group-modern">
                            <label class="form-label">
                                <span class="form-label-title"><i class="fa-solid fa-baby-carriage text-muted"></i> ASI Eksklusif (0-6 Bln)</span>
                                <span class="badge-optional">Gizi</span>
                            </label>
                            <div class="input-icon-group">
                                <i class="bi bi-droplet-half field-icon"></i>
                                <select name="asi_eksklusif" class="form-select">
                                    <option value="Ya">Ya (ASI Saja)</option>
                                    <option value="Tidak">Tidak / Sudah MPASI</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group-modern">
                            <label class="form-label">
                                <span class="form-label-title"><i class="fa-solid fa-capsules text-muted"></i> Kapsul Vitamin A</span>
                                <span class="badge-optional">Suplemen</span>
                            </label>
                            <div class="input-icon-group">
                                <i class="bi bi-capsule field-icon"></i>
                                <select name="vitamin_a" class="form-select">
                                    <option value="Tidak">Tidak Diberikan</option>
                                    <option value="Ya">Ya (Diberikan Hari Ini)</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group-modern">
                            <label class="form-label">
                                <span class="form-label-title"><i class="fa-solid fa-tablets text-muted"></i> Obat Cacing</span>
                                <span class="badge-optional">Suplemen</span>
                            </label>
                            <div class="input-icon-group">
                                <i class="bi bi-prescription field-icon"></i>
                                <select name="obat_cacing" class="form-select">
                                    <option value="Tidak">Tidak Diberikan</option>
                                    <option value="Ya">Ya (Diberikan Hari Ini)</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group-modern">
                            <label class="form-label">
                                <span class="form-label-title"><i class="fa-solid fa-virus text-muted"></i> Keluhan Balita</span>
                                <span class="badge-optional">Keluhan</span>
                            </label>
                            <div class="input-icon-group">
                                <i class="bi bi-heart-pulse field-icon"></i>
                                <input type="text" name="keluhan" class="form-control" placeholder="Batuk pilek, diare, nafsu makan turun, atau tidak ada" value="-">
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group-modern">
                            <label class="form-label">
                                <span class="form-label-title"><i class="fa-regular fa-comment-dots text-muted"></i> Catatan & Saran Kader</span>
                                <span class="badge-optional">Saran</span>
                            </label>
                            <div class="input-icon-group">
                                <i class="bi bi-chat-square-quote field-icon"></i>
                                <input type="text" name="catatan" class="form-control" placeholder="Anjuran PMT gizi seimbang, edukasi ibu, dsb.">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Footer Action Buttons -->
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 pt-4 border-top mt-4">
                    <div class="text-muted small">
                        <i class="bi bi-shield-check text-success me-1"></i> Data pemeriksaan langsung direkap ke grafik tumbuh kembang
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <a href="<?= base_url('modules/pemeriksaan/index.php') ?>" class="btn btn-glass-dark px-4">
                            <i class="bi bi-x-circle"></i> Batal
                        </a>
                        <button type="submit" class="btn btn-gradient-success btn-shine px-4 py-2">
                            <i class="bi bi-check2-circle fs-5"></i> Simpan Hasil Pemeriksaan
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function handleBalitaChange(select) {
        const option = select.options[select.selectedIndex];
        if (option && option.dataset.dob) {
            const dob = option.dataset.dob;
            const jk = option.dataset.jk || 'L';
            document.getElementById('jenis_kelamin').value = jk;

            const tglPeriksaVal = document.getElementById('tanggal_pemeriksaan').value;
            const tglPeriksa = tglPeriksaVal ? new Date(tglPeriksaVal) : new Date();
            const birthDate = new Date(dob);

            let months = (tglPeriksa.getFullYear() - birthDate.getFullYear()) * 12;
            months -= birthDate.getMonth();
            months += tglPeriksa.getMonth();
            if (months < 0) months = 0;

            document.getElementById('usia_bulan').value = months;
            hitungStatusGiziOtomatis();
        }
    }

    function updateUsiaBulan() {
        const select = document.getElementById('balita_id');
        handleBalitaChange(select);
    }

    // Jalankan awal jika balita sudah terpilih dari query param
    document.addEventListener('DOMContentLoaded', function () {
        const select = document.getElementById('balita_id');
        if (select && select.value) {
            handleBalitaChange(select);
        }
    });
</script>

<?php require_once __DIR__ . '/../../layouts/footer.php'; ?>
