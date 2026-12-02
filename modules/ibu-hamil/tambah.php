<?php
/**
 * SISTEM INFORMASI POSYANDU DIGITAL
 * File: modules/ibu-hamil/tambah.php
 * Registrasi Data Ibu Hamil Baru
 */
$pageTitle = 'Tambah Data Ibu Hamil';
$activeMenu = 'ibu-hamil';

require_once __DIR__ . '/../../layouts/header.php';
require_once __DIR__ . '/../../layouts/sidebar.php';
require_once __DIR__ . '/../../layouts/navbar.php';

$db = get_db();
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $nik               = clean($_POST['nik'] ?? '');
    $nama_ibu          = clean($_POST['nama_ibu'] ?? '');
    $nama_suami        = clean($_POST['nama_suami'] ?? '');
    $tempat_lahir      = clean($_POST['tempat_lahir'] ?? '');
    $tanggal_lahir     = clean($_POST['tanggal_lahir'] ?? '');
    $usia_kehamilan    = (int)($_POST['usia_kehamilan'] ?? 0);
    $hpl               = clean($_POST['hpl'] ?? '');
    $alamat            = clean($_POST['alamat'] ?? '');
    $no_telp           = clean($_POST['no_telp'] ?? '');
    $golongan_darah    = clean($_POST['golongan_darah'] ?? '-');
    $tinggi_badan      = (float)($_POST['tinggi_badan'] ?? 155.0);
    $status_kehamilan  = clean($_POST['status_kehamilan'] ?? 'Normal');
    $catatan_kesehatan = clean($_POST['catatan_kesehatan'] ?? '');

    if (empty($nik) || empty($nama_ibu) || empty($tanggal_lahir) || empty($hpl) || empty($alamat) || empty($no_telp)) {
        $error = 'Harap lengkapi semua kolom yang bertanda bintang (*).';
    } else {
        // Cek duplikasi NIK
        $stmtCheck = $db->prepare("SELECT id FROM ibu_hamil WHERE nik = :nik LIMIT 1");
        $stmtCheck->execute([':nik' => $nik]);
        if ($stmtCheck->fetch()) {
            $error = "NIK <strong>{$nik}</strong> sudah terdaftar dalam data ibu hamil!";
        } else {
            $sqlInsert = "INSERT INTO ibu_hamil 
                (nik, nama_ibu, nama_suami, tempat_lahir, tanggal_lahir, usia_kehamilan, hpl, alamat, no_telp, golongan_darah, tinggi_badan, status_kehamilan, catatan_kesehatan) 
                VALUES 
                (:nik, :nama_ibu, :nama_suami, :tempat_lahir, :tanggal_lahir, :usia_kehamilan, :hpl, :alamat, :no_telp, :golongan_darah, :tinggi_badan, :status_kehamilan, :catatan_kesehatan)";
            
            $stmtInsert = $db->prepare($sqlInsert);
            $success = $stmtInsert->execute([
                ':nik'               => $nik,
                ':nama_ibu'          => $nama_ibu,
                ':nama_suami'        => $nama_suami,
                ':tempat_lahir'      => $tempat_lahir,
                ':tanggal_lahir'     => $tanggal_lahir,
                ':usia_kehamilan'    => $usia_kehamilan,
                ':hpl'               => $hpl,
                ':alamat'            => $alamat,
                ':no_telp'           => $no_telp,
                ':golongan_darah'    => $golongan_darah,
                ':tinggi_badan'      => $tinggi_badan,
                ':status_kehamilan'  => $status_kehamilan,
                ':catatan_kesehatan' => $catatan_kesehatan
            ]);

            if ($success) {
                set_flash('success', "Data ibu hamil <strong>{$nama_ibu}</strong> berhasil didaftarkan!");
                header('Location: ' . base_url('modules/ibu-hamil/index.php'));
                exit;
            } else {
                $error = 'Gagal menyimpan data ibu hamil.';
            }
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
                        <li class="breadcrumb-item"><a href="<?= base_url('modules/ibu-hamil/index.php') ?>" class="text-muted text-decoration-none">Ibu Hamil</a></li>
                        <li class="breadcrumb-item active text-success fw-semibold" aria-current="page">Registrasi Baru</li>
                    </ol>
                </nav>
                <h3 class="fw-bold text-dark mb-1 d-flex align-items-center gap-2">
                    <span class="d-inline-flex align-items-center justify-content-center rounded-circle bg-rose-subtle text-danger p-2" style="width:42px;height:42px;background:#ffe4e6;color:#e11d48;">
                        <i class="fa-solid fa-person-pregnant"></i>
                    </span>
                    Registrasi Ibu Hamil
                </h3>
                <p class="text-muted mb-0">Pendataan ibu hamil untuk pemantauan masa kehamilan, deteksi resti/KEK, dan persalinan selamat.</p>
            </div>
            <a href="<?= base_url('modules/ibu-hamil/index.php') ?>" class="btn btn-glass-dark">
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

                <!-- Section 1: Identitas Ibu Hamil -->
                <div class="form-section-header">
                    <div class="form-section-icon" style="background:#ffe4e6;color:#e11d48;">
                        <i class="fa-solid fa-id-card"></i>
                    </div>
                    <div>
                        <h5 class="form-section-title">Identitas Ibu Hamil & Suami</h5>
                        <p class="form-section-desc">Nomor NIK, nama lengkap ibu, data suami, dan kontak WhatsApp.</p>
                    </div>
                </div>

                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <div class="form-group-modern">
                            <label class="form-label">
                                <span class="form-label-title"><i class="fa-solid fa-address-card text-muted"></i> Nomor Induk Kependudukan (NIK)</span>
                                <span class="badge-required"><i class="bi bi-asterisk"></i> Wajib</span>
                            </label>
                            <div class="input-icon-group">
                                <i class="bi bi-person-badge field-icon"></i>
                                <input type="text" name="nik" class="form-control" placeholder="16 digit NIK ibu hamil" maxlength="16" required>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group-modern">
                            <label class="form-label">
                                <span class="form-label-title"><i class="fa-solid fa-person-dress text-muted"></i> Nama Lengkap Ibu Hamil</span>
                                <span class="badge-required"><i class="bi bi-asterisk"></i> Wajib</span>
                            </label>
                            <div class="input-icon-group">
                                <i class="fa-solid fa-user-nurse field-icon"></i>
                                <input type="text" name="nama_ibu" class="form-control" placeholder="Contoh: Dewi Anggraini" required>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group-modern">
                            <label class="form-label">
                                <span class="form-label-title"><i class="fa-solid fa-person text-muted"></i> Nama Suami / Kepala Keluarga</span>
                                <span class="badge-optional">Opsional</span>
                            </label>
                            <div class="input-icon-group">
                                <i class="fa-solid fa-user-tie field-icon"></i>
                                <input type="text" name="nama_suami" class="form-control" placeholder="Nama suami">
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="form-group-modern">
                            <label class="form-label">
                                <span class="form-label-title"><i class="fa-solid fa-city text-muted"></i> Tempat Lahir</span>
                                <span class="badge-optional">Opsional</span>
                            </label>
                            <div class="input-icon-group">
                                <i class="bi bi-geo-alt field-icon"></i>
                                <input type="text" name="tempat_lahir" class="form-control" placeholder="Kota lahir">
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="form-group-modern">
                            <label class="form-label">
                                <span class="form-label-title"><i class="fa-regular fa-calendar-check text-muted"></i> Tanggal Lahir</span>
                                <span class="badge-required"><i class="bi bi-asterisk"></i> Wajib</span>
                            </label>
                            <div class="input-icon-group">
                                <i class="bi bi-calendar-event field-icon"></i>
                                <input type="date" name="tanggal_lahir" class="form-control" required>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group-modern">
                            <label class="form-label">
                                <span class="form-label-title"><i class="fa-solid fa-droplet text-muted"></i> Golongan Darah</span>
                                <span class="badge-optional">Opsional</span>
                            </label>
                            <div class="input-icon-group">
                                <i class="bi bi-droplet field-icon"></i>
                                <select name="golongan_darah" class="form-select">
                                    <option value="-">- Tidak Tahu -</option>
                                    <option value="A">Golongan A</option>
                                    <option value="B">Golongan B</option>
                                    <option value="AB">Golongan AB</option>
                                    <option value="O">Golongan O</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group-modern">
                            <label class="form-label">
                                <span class="form-label-title"><i class="fa-solid fa-arrows-up-down text-muted"></i> Tinggi Badan Ibu</span>
                                <span class="badge-optional">Opsional</span>
                            </label>
                            <div class="input-group">
                                <input type="number" step="0.1" name="tinggi_badan" class="form-control" value="155.0">
                                <span class="input-group-text">cm</span>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group-modern">
                            <label class="form-label">
                                <span class="form-label-title"><i class="bi bi-whatsapp text-success"></i> No. Telp / WhatsApp</span>
                                <span class="badge-required"><i class="bi bi-asterisk"></i> Wajib</span>
                            </label>
                            <div class="input-icon-group">
                                <i class="bi bi-telephone field-icon"></i>
                                <input type="text" name="no_telp" class="form-control" placeholder="0812xxxxxxxx" required>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Section 2: Data Kehamilan & HPL -->
                <div class="form-section-header">
                    <div class="form-section-icon" style="background:#e0f2fe;color:#0284c7;">
                        <i class="fa-solid fa-baby-carriage"></i>
                    </div>
                    <div>
                        <h5 class="form-section-title">Data Kehamilan & Estimasi Kelahiran</h5>
                        <p class="form-section-desc">Usia kehamilan saat ini, taksiran tanggal persalinan (HPL), dan status risiko.</p>
                    </div>
                </div>

                <div class="row g-3 mb-4">
                    <div class="col-md-4">
                        <div class="form-group-modern">
                            <label class="form-label">
                                <span class="form-label-title"><i class="fa-solid fa-clock-rotate-left text-muted"></i> Usia Kehamilan Saat Ini</span>
                                <span class="badge-required"><i class="bi bi-asterisk"></i> Wajib</span>
                            </label>
                            <div class="input-group">
                                <input type="number" name="usia_kehamilan" id="usia_kehamilan" class="form-control" min="1" max="44" value="12" required>
                                <span class="input-group-text">Minggu</span>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group-modern">
                            <label class="form-label">
                                <span class="form-label-title"><i class="fa-regular fa-calendar-check text-muted"></i> Hari Perkiraan Lahir (HPL)</span>
                                <span class="badge-required"><i class="bi bi-asterisk"></i> Wajib</span>
                            </label>
                            <div class="input-icon-group">
                                <i class="bi bi-calendar-event field-icon"></i>
                                <input type="date" name="hpl" id="hpl" class="form-control" required>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group-modern">
                            <label class="form-label">
                                <span class="form-label-title"><i class="fa-solid fa-triangle-exclamation text-muted"></i> Status Kehamilan</span>
                                <span class="badge-required"><i class="bi bi-asterisk"></i> Wajib</span>
                            </label>
                            <div class="input-icon-group">
                                <i class="bi bi-heart-pulse field-icon"></i>
                                <select name="status_kehamilan" class="form-select fw-semibold" required>
                                    <option value="Normal">Normal (Kondisi Sehat)</option>
                                    <option value="Risiko Tinggi (Resti)">Risiko Tinggi (Resti)</option>
                                    <option value="Kekurangan Energi Kronis (KEK)">Kekurangan Energi Kronis (KEK)</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="col-12">
                        <div class="form-group-modern">
                            <label class="form-label">
                                <span class="form-label-title"><i class="bi bi-house-door text-muted"></i> Alamat Lengkap Domisili</span>
                                <span class="badge-required"><i class="bi bi-asterisk"></i> Wajib</span>
                            </label>
                            <div class="input-icon-group">
                                <i class="bi bi-geo-alt field-icon" style="top: 18px;"></i>
                                <textarea name="alamat" class="form-control" rows="2" placeholder="Nama jalan, RT/RW, Dusun/Kelurahan" required></textarea>
                            </div>
                        </div>
                    </div>

                    <div class="col-12">
                        <div class="form-group-modern mb-0">
                            <label class="form-label">
                                <span class="form-label-title"><i class="fa-regular fa-comment-dots text-muted"></i> Catatan Medis & Riwayat Penyakit</span>
                                <span class="badge-optional">Catatan</span>
                            </label>
                            <div class="input-icon-group">
                                <i class="bi bi-journal-medical field-icon" style="top: 18px;"></i>
                                <textarea name="catatan_kesehatan" class="form-control" rows="2" placeholder="Misal: riwayat anemia, konsumsi tablet tambah darah (TTD), hasil USG trimester 1..."></textarea>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Footer Action Buttons -->
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 pt-4 border-top mt-4">
                    <div class="text-muted small">
                        <i class="bi bi-shield-check text-success me-1"></i> Data ibu hamil tercatat pada buku KIA elektronik
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <a href="<?= base_url('modules/ibu-hamil/index.php') ?>" class="btn btn-glass-dark px-4">
                            <i class="bi bi-x-circle"></i> Batal
                        </a>
                        <button type="submit" class="btn btn-gradient-success btn-shine px-4 py-2">
                            <i class="bi bi-check2-circle fs-5"></i> Simpan Data Ibu Hamil
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    // Kalkulasi HPL otomatis dari usia kehamilan (minggu) jika belum diisi manual
    const usiaInput = document.getElementById('usia_kehamilan');
    const hplInput = document.getElementById('hpl');
    
    if (usiaInput && hplInput) {
        usiaInput.addEventListener('change', function () {
            if (!hplInput.value) {
                const minggu = parseInt(this.value) || 0;
                const sisaMinggu = 40 - minggu;
                const target = new Date();
                target.setDate(target.getDate() + (sisaMinggu * 7));
                hplInput.value = target.toISOString().split('T')[0];
            }
        });
    }
</script>

<?php require_once __DIR__ . '/../../layouts/footer.php'; ?>
