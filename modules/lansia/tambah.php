<?php
/**
 * SISTEM INFORMASI POSYANDU DIGITAL
 * File: modules/lansia/tambah.php
 * Registrasi Peserta Posyandu Lansia Baru
 */
$pageTitle  = 'Registrasi Lansia Baru';
$activeMenu = 'lansia';

require_once __DIR__ . '/../../layouts/header.php';
require_once __DIR__ . '/../../layouts/sidebar.php';
require_once __DIR__ . '/../../layouts/navbar.php';

$db = get_db();
ensure_lansia_tables($db);

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $nik              = clean($_POST['nik'] ?? '');
    $nama_lansia      = clean($_POST['nama_lansia'] ?? '');
    $jenis_kelamin    = clean($_POST['jenis_kelamin'] ?? 'P');
    $tempat_lahir     = clean($_POST['tempat_lahir'] ?? '');
    $tanggal_lahir    = clean($_POST['tanggal_lahir'] ?? '');
    $nama_keluarga    = clean($_POST['nama_keluarga'] ?? '');
    $no_telp          = clean($_POST['no_telp'] ?? '');
    $golongan_darah   = clean($_POST['golongan_darah'] ?? '-');
    $riwayat_penyakit = clean($_POST['riwayat_penyakit'] ?? 'Tidak Ada');
    $alamat           = clean($_POST['alamat'] ?? '');
    $tanggal_daftar   = clean($_POST['tanggal_daftar'] ?? date('Y-m-d'));

    if (empty($nik) || empty($nama_lansia) || empty($tanggal_lahir) || empty($alamat)) {
        $error = 'NIK, Nama Lansia, Tanggal Lahir, dan Alamat wajib diisi.';
    } else {
        $stmtCheck = $db->prepare("SELECT id FROM lansia WHERE nik = :nik LIMIT 1");
        $stmtCheck->execute([':nik' => $nik]);
        if ($stmtCheck->fetch()) {
            $error = 'NIK tersebut sudah terdaftar pada data Posyandu Lansia.';
        } else {
            $stmt = $db->prepare("INSERT INTO lansia
                (nik, nama_lansia, jenis_kelamin, tempat_lahir, tanggal_lahir, alamat, no_telp, nama_keluarga, golongan_darah, riwayat_penyakit, status_aktif, tanggal_daftar)
                VALUES
                (:nik, :nama, :jk, :tmp, :tgl, :alamat, :telp, :kel, :gol, :riwayat, 1, :daftar)");
            $ok = $stmt->execute([
                ':nik'     => $nik,
                ':nama'    => $nama_lansia,
                ':jk'      => $jenis_kelamin,
                ':tmp'     => $tempat_lahir,
                ':tgl'     => $tanggal_lahir,
                ':alamat'  => $alamat,
                ':telp'    => $no_telp,
                ':kel'     => $nama_keluarga,
                ':gol'     => $golongan_darah,
                ':riwayat' => $riwayat_penyakit,
                ':daftar'  => $tanggal_daftar,
            ]);

            if ($ok) {
                set_flash('success', "Data lansia <strong>{$nama_lansia}</strong> berhasil didaftarkan!");
                header('Location: ' . base_url('modules/lansia/index.php'));
                exit;
            } else {
                $error = 'Gagal menyimpan data lansia.';
            }
        }
    }
}
?>

<div class="row justify-content-center">
    <div class="col-lg-10 col-xl-9">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
            <div>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-1 fs-sm">
                        <li class="breadcrumb-item"><a href="<?= base_url('modules/dashboard/index.php') ?>" class="text-muted text-decoration-none">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="<?= base_url('modules/lansia/index.php') ?>" class="text-muted text-decoration-none">Data Lansia</a></li>
                        <li class="breadcrumb-item active text-primary fw-semibold" aria-current="page">Registrasi Baru</li>
                    </ol>
                </nav>
                <h3 class="fw-bold text-dark mb-1 d-flex align-items-center gap-2">
                    <span class="form-section-icon" style="width:42px;height:42px;border-radius:50%;">
                        <i class="fa-solid fa-person-cane"></i>
                    </span>
                    Registrasi Peserta Posyandu Lansia
                </h3>
                <p class="text-muted mb-0">Daftarkan warga lanjut usia untuk pemantauan kesehatan rutin & deteksi dini PTM.</p>
            </div>
            <a href="<?= base_url('modules/lansia/index.php') ?>" class="btn btn-glass-dark">
                <i class="bi bi-arrow-left"></i> Kembali ke Daftar
            </a>
        </div>

        <?php if (!empty($error)): ?>
            <div class="alert alert-danger d-flex align-items-center rounded-4 shadow-sm mb-4 border-0 p-3" role="alert">
                <i class="bi bi-exclamation-triangle-fill fs-5 me-2"></i>
                <div><?= htmlspecialchars($error) ?></div>
            </div>
        <?php endif; ?>

        <div class="card-form-wrapper">
            <form method="POST" action="">
                <?= csrf_field() ?>

                <div class="form-section-header">
                    <div class="form-section-icon">
                        <i class="fa-solid fa-id-card"></i>
                    </div>
                    <div>
                        <h5 class="form-section-title">Identitas Warga Lansia</h5>
                        <p class="form-section-desc">NIK (otomatis disamarkan di tampilan tabel), nama lengkap, dan tanggal lahir.</p>
                    </div>
                </div>

                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <div class="form-group-modern">
                            <label class="form-label">
                                <span class="form-label-title"><i class="bi bi-person-badge text-muted"></i> NIK Lansia</span>
                                <span class="badge-required">Wajib</span>
                            </label>
                            <div class="input-icon-group">
                                <i class="bi bi-credit-card-2-front field-icon"></i>
                                <input type="text" name="nik" class="form-control" maxlength="16" placeholder="16 digit NIK sesuai KTP" required>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group-modern">
                            <label class="form-label">
                                <span class="form-label-title"><i class="bi bi-person text-muted"></i> Nama Lengkap Lansia</span>
                                <span class="badge-required">Wajib</span>
                            </label>
                            <div class="input-icon-group">
                                <i class="fa-solid fa-person-cane field-icon"></i>
                                <input type="text" name="nama_lansia" class="form-control" placeholder="Nama lengkap sesuai KTP" required>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group-modern">
                            <label class="form-label">
                                <span class="form-label-title"><i class="bi bi-gender-ambiguous text-muted"></i> Jenis Kelamin</span>
                                <span class="badge-required">Wajib</span>
                            </label>
                            <div class="input-icon-group">
                                <i class="bi bi-gender-ambiguous field-icon"></i>
                                <select name="jenis_kelamin" class="form-select" required>
                                    <option value="P">Perempuan (P)</option>
                                    <option value="L">Laki-laki (L)</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group-modern">
                            <label class="form-label">
                                <span class="form-label-title"><i class="bi bi-geo-alt text-muted"></i> Tempat Lahir</span>
                                <span class="badge-optional">Opsional</span>
                            </label>
                            <div class="input-icon-group">
                                <i class="bi bi-building field-icon"></i>
                                <input type="text" name="tempat_lahir" class="form-control" placeholder="Kota / Desa lahir">
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group-modern">
                            <label class="form-label">
                                <span class="form-label-title"><i class="bi bi-calendar-event text-muted"></i> Tanggal Lahir</span>
                                <span class="badge-required">Wajib</span>
                            </label>
                            <div class="input-icon-group">
                                <i class="bi bi-calendar-date field-icon"></i>
                                <input type="date" name="tanggal_lahir" class="form-control" required>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group-modern">
                            <label class="form-label">
                                <span class="form-label-title"><i class="bi bi-droplet text-muted"></i> Golongan Darah</span>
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
                                <span class="form-label-title"><i class="bi bi-heart-pulse text-muted"></i> Riwayat Penyakit</span>
                                <span class="badge-optional">Medis</span>
                            </label>
                            <div class="input-icon-group">
                                <i class="bi bi-clipboard2-pulse field-icon"></i>
                                <input type="text" name="riwayat_penyakit" class="form-control" value="Tidak Ada" placeholder="Hipertensi, Diabetes, Asam Urat, dsb.">
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group-modern">
                            <label class="form-label">
                                <span class="form-label-title"><i class="bi bi-calendar-plus text-muted"></i> Tanggal Daftar</span>
                                <span class="badge-required">Wajib</span>
                            </label>
                            <div class="input-icon-group">
                                <i class="bi bi-calendar-check field-icon"></i>
                                <input type="date" name="tanggal_daftar" class="form-control" value="<?= date('Y-m-d') ?>" required>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="form-section-header">
                    <div class="form-section-icon">
                        <i class="fa-solid fa-house-user"></i>
                    </div>
                    <div>
                        <h5 class="form-section-title">Kontak Keluarga Pendamping & Alamat</h5>
                        <p class="form-section-desc">Nama anak/keluarga pendamping, nomor WhatsApp, dan alamat domisili.</p>
                    </div>
                </div>

                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <div class="form-group-modern">
                            <label class="form-label">
                                <span class="form-label-title"><i class="bi bi-people text-muted"></i> Nama Keluarga / Pendamping</span>
                                <span class="badge-optional">Opsional</span>
                            </label>
                            <div class="input-icon-group">
                                <i class="bi bi-person-hearts field-icon"></i>
                                <input type="text" name="nama_keluarga" class="form-control" placeholder="Nama anak / cucu pendamping">
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group-modern">
                            <label class="form-label">
                                <span class="form-label-title"><i class="bi bi-whatsapp text-success"></i> No. Telp / WhatsApp</span>
                                <span class="badge-optional">Pengingat WA</span>
                            </label>
                            <div class="input-icon-group">
                                <i class="bi bi-telephone field-icon"></i>
                                <input type="text" name="no_telp" class="form-control" placeholder="0812xxxxxxxx">
                            </div>
                        </div>
                    </div>

                    <div class="col-12">
                        <div class="form-group-modern mb-0">
                            <label class="form-label">
                                <span class="form-label-title"><i class="bi bi-geo-alt text-muted"></i> Alamat Lengkap Domisili</span>
                                <span class="badge-required">Wajib</span>
                            </label>
                            <div class="input-icon-group">
                                <i class="bi bi-house-door field-icon" style="top: 18px;"></i>
                                <textarea name="alamat" class="form-control" rows="2" placeholder="Nama jalan, RT/RW, Dusun, Desa Sanglar..." required></textarea>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 pt-4 border-top mt-4">
                    <div class="text-muted small">
                        <i class="bi bi-shield-check text-primary me-1"></i> NIK otomatis disamarkan demi privasi warga
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <a href="<?= base_url('modules/lansia/index.php') ?>" class="btn btn-glass-dark px-4">
                            <i class="bi bi-x-circle"></i> Batal
                        </a>
                        <button type="submit" class="btn btn-gradient-success btn-shine px-4 py-2">
                            <i class="bi bi-check2-circle fs-5"></i> Simpan Data Lansia
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../../layouts/footer.php'; ?>
