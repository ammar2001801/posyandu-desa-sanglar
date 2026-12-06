<?php
/**
 * SISTEM INFORMASI POSYANDU DIGITAL
 * File: modules/imunisasi/tambah.php
 * Catat Imunisasi Balita dengan Rekomendasi Jadwal Otomatis
 */
$pageTitle = 'Catat Imunisasi Balita';
$activeMenu = 'imunisasi';

require_once __DIR__ . '/../../layouts/header.php';
require_once __DIR__ . '/../../layouts/sidebar.php';
require_once __DIR__ . '/../../layouts/navbar.php';

$db = get_db();
$selected_balita_id = (int)($_GET['balita_id'] ?? 0);

// Ambil daftar balita
$balitaList = $db->query("SELECT id, nik, nama_balita, jenis_kelamin, tanggal_lahir FROM balita WHERE status_aktif = 1 ORDER BY nama_balita ASC")->fetchAll();

// Ambil daftar kader
$kaderList = $db->query("SELECT id, nama_kader, jabatan FROM kader WHERE status_aktif = 1 ORDER BY nama_kader ASC")->fetchAll();

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $balita_id          = (int)($_POST['balita_id'] ?? 0);
    $kader_id           = !empty($_POST['kader_id']) ? (int)$_POST['kader_id'] : null;
    $jenis_imunisasi    = clean($_POST['jenis_imunisasi'] ?? '');
    $tanggal_pemberian  = clean($_POST['tanggal_pemberian'] ?? date('Y-m-d'));
    $dosis              = clean($_POST['dosis'] ?? '0.5 ml');
    $nama_petugas       = clean($_POST['nama_petugas'] ?? $user['nama_lengkap']);
    $jadwal_berikutnya  = !empty($_POST['jadwal_berikutnya']) ? clean($_POST['jadwal_berikutnya']) : null;
    $status_imunisasi   = clean($_POST['status_imunisasi'] ?? 'Selesai');
    $keterangan         = clean($_POST['keterangan'] ?? '');

    if ($balita_id <= 0 || empty($jenis_imunisasi) || empty($tanggal_pemberian)) {
        $error = 'Harap pilih balita, jenis vaksin, dan tanggal pemberian.';
    } else {
        $sqlInsert = "INSERT INTO imunisasi 
            (balita_id, kader_id, jenis_imunisasi, tanggal_pemberian, dosis, nama_petugas, jadwal_berikutnya, status_imunisasi, keterangan) 
            VALUES 
            (:balita_id, :kader_id, :jenis_imunisasi, :tanggal_pemberian, :dosis, :nama_petugas, :jadwal_berikutnya, :status_imunisasi, :keterangan)";
        
        $stmt = $db->prepare($sqlInsert);
        $success = $stmt->execute([
            ':balita_id'         => $balita_id,
            ':kader_id'          => $kader_id,
            ':jenis_imunisasi'   => $jenis_imunisasi,
            ':tanggal_pemberian' => $tanggal_pemberian,
            ':dosis'             => $dosis,
            ':nama_petugas'      => $nama_petugas,
            ':jadwal_berikutnya' => $jadwal_berikutnya,
            ':status_imunisasi'  => $status_imunisasi,
            ':keterangan'        => $keterangan
        ]);

        if ($success) {
            set_flash('success', "Catatan imunisasi <strong>{$jenis_imunisasi}</strong> berhasil disimpan!");
            header('Location: ' . base_url('modules/balita/detail.php?id=' . $balita_id));
            exit;
        } else {
            $error = 'Gagal menyimpan data imunisasi.';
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
                        <li class="breadcrumb-item"><a href="<?= base_url('modules/imunisasi/index.php') ?>" class="text-muted text-decoration-none">Data Imunisasi</a></li>
                        <li class="breadcrumb-item active text-success fw-semibold" aria-current="page">Catat Vaksinasi</li>
                    </ol>
                </nav>
                <h3 class="fw-bold text-dark mb-1 d-flex align-items-center gap-2">
                    <span class="d-inline-flex align-items-center justify-content-center rounded-circle bg-emerald-subtle text-success p-2" style="width:42px;height:42px;">
                        <i class="fa-solid fa-syringe"></i>
                    </span>
                    Pencatatan Imunisasi Balita
                </h3>
                <p class="text-muted mb-0">Catat pemberian vaksin balita dan tentukan rekomendasi jadwal imunisasi berikutnya.</p>
            </div>
            <a href="<?= base_url('modules/imunisasi/index.php') ?>" class="btn btn-glass-dark">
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

                <!-- Section 1: Informasi Sasaran & Vaksin -->
                <div class="form-section-header">
                    <div class="form-section-icon">
                        <i class="fa-solid fa-shield-virus"></i>
                    </div>
                    <div>
                        <h5 class="form-section-title">Sasaran Balita & Jenis Vaksin</h5>
                        <p class="form-section-desc">Pilih balita yang terdaftar dan jenis vaksin yang diberikan hari ini.</p>
                    </div>
                </div>

                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <div class="form-group-modern">
                            <label class="form-label">
                                <span class="form-label-title"><i class="fa-solid fa-baby text-muted"></i> Nama Balita</span>
                                <span class="badge-required"><i class="bi bi-asterisk"></i> Wajib</span>
                            </label>
                            <div class="input-icon-group">
                                <i class="fa-solid fa-user-tag field-icon"></i>
                                <select name="balita_id" class="form-select" required>
                                    <option value="">-- Pilih Balita Terdaftar --</option>
                                    <?php foreach ($balitaList as $b): ?>
                                        <option value="<?= $b['id'] ?>" <?= ($selected_balita_id == $b['id']) ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($b['nama_balita']) ?> (NIK: <?= htmlspecialchars(mask_nik($b['nik'])) ?> - <?= $b['jenis_kelamin'] ?>)
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="form-hint"><i class="bi bi-info-circle"></i> Balita harus sudah terdaftar pada master Data Balita.</div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group-modern">
                            <label class="form-label">
                                <span class="form-label-title"><i class="fa-solid fa-syringe text-muted"></i> Jenis Imunisasi / Vaksin</span>
                                <span class="badge-required"><i class="bi bi-asterisk"></i> Wajib</span>
                            </label>
                            <div class="input-icon-group">
                                <i class="fa-solid fa-vial-virus field-icon"></i>
                                <select name="jenis_imunisasi" id="jenis_imunisasi" class="form-select" required onchange="autoRekomendasiJadwal()">
                                    <option value="">-- Pilih Vaksinasi --</option>
                                    <option value="Hepatitis B0 (HB0)">Hepatitis B0 (HB0) - Bayi Baru Lahir < 24 jam</option>
                                    <option value="BCG & Polio 1">BCG & Polio 1 - Usia 1 Bulan</option>
                                    <option value="DPT-HB-Hib 1 & Polio 2">DPT-HB-Hib 1 & Polio 2 - Usia 2 Bulan</option>
                                    <option value="PCV 1">PCV 1 - Usia 2 Bulan</option>
                                    <option value="Rotavirus 1">Rotavirus 1 - Usia 2 Bulan</option>
                                    <option value="DPT-HB-Hib 2 & Polio 3">DPT-HB-Hib 2 & Polio 3 - Usia 3 Bulan</option>
                                    <option value="PCV 2">PCV 2 - Usia 3 Bulan</option>
                                    <option value="Rotavirus 2">Rotavirus 2 - Usia 3 Bulan</option>
                                    <option value="DPT-HB-Hib 3 & Polio 4">DPT-HB-Hib 3 & Polio 4 - Usia 4 Bulan</option>
                                    <option value="IPV (Polio Suntik)">IPV (Polio Suntik) - Usia 4 Bulan</option>
                                    <option value="Campak / MR">Campak / MR (Measles-Rubella) - Usia 9 Bulan</option>
                                    <option value="PCV 3">PCV 3 (Lanjutan) - Usia 12 Bulan</option>
                                    <option value="Booster DPT-HB-Hib">Booster DPT-HB-Hib - Usia 18 Bulan</option>
                                    <option value="Booster Campak / MR">Booster Campak / MR - Usia 18 Bulan</option>
                                </select>
                            </div>
                            <div class="form-hint"><i class="bi bi-magic"></i> Jadwal & dosis akan direkomendasikan otomatis.</div>
                        </div>
                    </div>
                </div>

                <!-- Section 2: Detail Tindakan & Pelaksanaan -->
                <div class="form-section-header">
                    <div class="form-section-icon">
                        <i class="fa-solid fa-stethoscope"></i>
                    </div>
                    <div>
                        <h5 class="form-section-title">Detail Tindakan & Petugas</h5>
                        <p class="form-section-desc">Masukkan tanggal pelaksanaan, dosis, status pemberian, dan petugas posyandu.</p>
                    </div>
                </div>

                <div class="row g-3 mb-4">
                    <div class="col-md-4">
                        <div class="form-group-modern">
                            <label class="form-label">
                                <span class="form-label-title"><i class="fa-regular fa-calendar-check text-muted"></i> Tanggal Pemberian</span>
                                <span class="badge-required"><i class="bi bi-asterisk"></i> Wajib</span>
                            </label>
                            <div class="input-icon-group">
                                <i class="bi bi-calendar-event field-icon"></i>
                                <input type="date" name="tanggal_pemberian" id="tanggal_pemberian" class="form-control" value="<?= date('Y-m-d') ?>" required onchange="autoRekomendasiJadwal()">
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group-modern">
                            <label class="form-label">
                                <span class="form-label-title"><i class="fa-solid fa-flask-vial text-muted"></i> Dosis Vaksin</span>
                                <span class="badge-required"><i class="bi bi-asterisk"></i> Wajib</span>
                            </label>
                            <div class="input-icon-group">
                                <i class="bi bi-droplet-half field-icon"></i>
                                <input type="text" name="dosis" id="dosis" class="form-control" value="0.5 ml" required placeholder="Contoh: 0.5 ml / 2 tetes">
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group-modern">
                            <label class="form-label">
                                <span class="form-label-title"><i class="fa-solid fa-clipboard-check text-muted"></i> Status Imunisasi</span>
                                <span class="badge-optional">Status</span>
                            </label>
                            <div class="input-icon-group">
                                <i class="bi bi-check2-circle field-icon"></i>
                                <select name="status_imunisasi" class="form-select">
                                    <option value="Selesai">Selesai (Sudah Disuntik/Diteteskan)</option>
                                    <option value="Terjadwal">Terjadwal (Akan Datang)</option>
                                    <option value="Tertunda">Tertunda (Anak Sedang Sakit/Demam)</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group-modern">
                            <label class="form-label">
                                <span class="form-label-title"><i class="fa-solid fa-user-nurse text-muted"></i> Bidan / Petugas Pelaksana</span>
                                <span class="badge-required"><i class="bi bi-asterisk"></i> Wajib</span>
                            </label>
                            <div class="input-icon-group">
                                <i class="fa-solid fa-user-doctor field-icon"></i>
                                <input type="text" name="nama_petugas" class="form-control" value="<?= htmlspecialchars($user['nama_lengkap']) ?>" required placeholder="Nama Bidan / Petugas Medis">
                            </div>
                            <div class="form-hint"><i class="bi bi-person-badge"></i> Nama kader/petugas yang menginput tindakan.</div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group-modern">
                            <label class="form-label">
                                <span class="form-label-title"><i class="fa-regular fa-calendar-plus text-muted"></i> Rekomendasi Jadwal Berikutnya</span>
                                <span class="badge-optional">Rekomendasi</span>
                            </label>
                            <div class="input-icon-group">
                                <i class="bi bi-calendar-plus field-icon"></i>
                                <input type="date" name="jadwal_berikutnya" id="jadwal_berikutnya" class="form-control">
                            </div>
                            <div class="form-hint text-primary fw-medium" id="jadwalText">
                                <i class="bi bi-info-circle-fill"></i> Tanggal saran untuk vaksin dosis selanjutnya.
                            </div>
                        </div>
                    </div>

                    <div class="col-12">
                        <div class="form-group-modern mb-0">
                            <label class="form-label">
                                <span class="form-label-title"><i class="fa-regular fa-comment-dots text-muted"></i> Catatan Medis & Reaksi Pasca Imunisasi (KIPI)</span>
                                <span class="badge-optional">Catatan</span>
                            </label>
                            <div class="input-icon-group">
                                <i class="bi bi-chat-square-text field-icon" style="top: 18px;"></i>
                                <textarea name="keterangan" class="form-control" rows="3" placeholder="Contoh: Kondisi fisik balita sehat dan aktif. Bidan memberikan edukasi paracetamol jika timbul demam ringan pasca imunisasi."></textarea>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Footer Action Buttons -->
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 pt-4 border-top mt-4">
                    <div class="text-muted small">
                        <i class="bi bi-shield-check text-success me-1"></i> Data disimpan aman ke database Posyandu Digital
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <a href="<?= base_url('modules/imunisasi/index.php') ?>" class="btn btn-glass-dark px-4">
                            <i class="bi bi-x-circle"></i> Batal
                        </a>
                        <button type="submit" class="btn btn-gradient-success btn-shine px-4 py-2">
                            <i class="bi bi-check2-circle fs-5"></i> Simpan Catatan Imunisasi
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function autoRekomendasiJadwal() {
        const jenis = document.getElementById('jenis_imunisasi').value;
        const tglVal = document.getElementById('tanggal_pemberian').value;
        const nextInput = document.getElementById('jadwal_berikutnya');
        const dosisInput = document.getElementById('dosis');
        const textInfo = document.getElementById('jadwalText');

        if (!tglVal) return;
        const d = new Date(tglVal);

        if (jenis.indexOf('BCG') !== -1) {
            dosisInput.value = '0.05 ml / 2 tetes';
            d.setMonth(d.getMonth() + 1);
            nextInput.value = d.toISOString().split('T')[0];
            textInfo.innerHTML = 'Disarankan untuk <strong>DPT-HB-Hib 1 & Polio 2</strong> (+1 bulan).';
        } else if (jenis.indexOf('DPT-HB-Hib 1') !== -1) {
            dosisInput.value = '0.5 ml / 2 tetes';
            d.setMonth(d.getMonth() + 1);
            nextInput.value = d.toISOString().split('T')[0];
            textInfo.innerHTML = 'Disarankan untuk <strong>DPT-HB-Hib 2 & Polio 3</strong> (+1 bulan).';
        } else if (jenis.indexOf('DPT-HB-Hib 2') !== -1) {
            dosisInput.value = '0.5 ml / 2 tetes';
            d.setMonth(d.getMonth() + 1);
            nextInput.value = d.toISOString().split('T')[0];
            textInfo.innerHTML = 'Disarankan untuk <strong>DPT-HB-Hib 3 & Polio 4</strong> (+1 bulan).';
        } else if (jenis.indexOf('DPT-HB-Hib 3') !== -1) {
            dosisInput.value = '0.5 ml / 2 tetes';
            d.setMonth(d.getMonth() + 5);
            nextInput.value = d.toISOString().split('T')[0];
            textInfo.innerHTML = 'Disarankan untuk <strong>Campak / MR</strong> (pada usia 9 bulan).';
        } else if (jenis.indexOf('Campak') !== -1) {
            dosisInput.value = '0.5 ml';
            d.setMonth(d.getMonth() + 9);
            nextInput.value = d.toISOString().split('T')[0];
            textInfo.innerHTML = 'Disarankan untuk <strong>Booster DPT / MR</strong> (pada usia 18 bulan).';
        }
    }
</script>

<?php require_once __DIR__ . '/../../layouts/footer.php'; ?>
