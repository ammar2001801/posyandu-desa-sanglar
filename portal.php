<?php
/**
 * SISTEM INFORMASI POSYANDU DIGITAL (SIPOSYANDU)
 * File: portal.php
 * Halaman Beranda Publik & Portal Warga (Inspired by Modern Village Portals like Sialangrampai.id)
 */
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/functions.php';

$db = get_db();
ensure_lansia_tables($db);

// Ambil statistik ringkas untuk publik
$totalBalita = (int)$db->query("SELECT COUNT(*) FROM balita WHERE status_aktif = 1")->fetchColumn();
$totalBumil  = (int)$db->query("SELECT COUNT(*) FROM ibu_hamil WHERE status_kehamilan != 'Selesai'")->fetchColumn();
$totalLansia = (int)$db->query("SELECT COUNT(*) FROM lansia WHERE status_aktif = 1")->fetchColumn();
$totalKader  = (int)$db->query("SELECT COUNT(*) FROM kader WHERE status_aktif = 1")->fetchColumn();
$totalVaksin = (int)$db->query("SELECT COUNT(*) FROM imunisasi WHERE status_imunisasi = 'Selesai'")->fetchColumn();

// Jadwal kegiatan mendatang
$stmtKeg = $db->prepare("SELECT * FROM kegiatan_posyandu WHERE tanggal_kegiatan >= :today ORDER BY tanggal_kegiatan ASC LIMIT 3");
$stmtKeg->execute([':today' => date('Y-m-d')]);
$kegiatanList = $stmtKeg->fetchAll();
if (empty($kegiatanList)) {
    $kegiatanList = $db->query("SELECT * FROM kegiatan_posyandu ORDER BY tanggal_kegiatan DESC LIMIT 3")->fetchAll();
}
$cfgNamaPosyandu = get_setting('nama_posyandu', 'Posyandu Desa Sanglar');
$cfgNamaDesa     = get_setting('nama_desa', 'Desa Sanglar');
$cfgAlamat       = get_setting('alamat', 'Balai Posyandu Desa Sanglar');
$cfgNoWa         = get_setting('no_wa', '0812-8912-3456');
$cfgJadwalRutin  = get_setting('jadwal_rutin', 'Setiap Hari Rabu Minggu ke-2 & ke-3');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal <?= htmlspecialchars($cfgNamaPosyandu) ?> - Pelayanan Terpadu Balita, Ibu Hamil & Lansia</title>

    <!-- Google Fonts: Poppins -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap 5.3.3 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <!-- AOS Animate On Scroll -->
    <link rel="stylesheet" href="https://unpkg.com/aos@2.3.4/dist/aos.css">
    <!-- Custom Application CSS -->
    <link rel="stylesheet" href="<?= base_url('assets/css/style.css?v=6.0') ?>">

    <style>
        html {
            scroll-behavior: smooth;
        }
        .portal-nav {
            background: rgba(255, 255, 255, 0.94);
            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px);
            border-bottom: 1px solid rgba(251, 207, 232, 0.85);
            transition: all 0.3s ease;
        }
        .portal-hero {
            background: linear-gradient(135deg, #be185d 0%, #ec4899 48%, #a855f7 100%);
            position: relative;
            padding: 5.5rem 0 6.75rem;
            color: #ffffff;
            overflow: hidden;
        }
        .portal-hero::before {
            content: '';
            position: absolute;
            top: -20%;
            right: -10%;
            width: 560px;
            height: 560px;
            background: radial-gradient(circle, rgba(255, 255, 255, 0.24) 0%, rgba(255, 255, 255, 0) 70%);
            border-radius: 50%;
            pointer-events: none;
        }
        .portal-hero::after {
            content: '';
            position: absolute;
            bottom: -30%;
            left: 5%;
            width: 520px;
            height: 520px;
            background: radial-gradient(circle, rgba(244, 114, 182, 0.34) 0%, rgba(255, 255, 255, 0) 70%);
            border-radius: 50%;
            pointer-events: none;
        }
        .floating-stat-card {
            background: #ffffff;
            border-radius: 26px;
            box-shadow: 0 22px 44px -12px rgba(236, 72, 153, 0.16);
            border: 1px solid #fce7f3;
            margin-top: -3.5rem;
            position: relative;
            z-index: 10;
        }
        .feature-box {
            background: #ffffff;
            border-radius: 22px;
            padding: 2rem 1.75rem;
            border: 1px solid #fce7f3;
            box-shadow: 0 6px 22px -4px rgba(236, 72, 153, 0.06);
            transition: all 0.35s cubic-bezier(0.4, 0, 0.2, 1);
            height: 100%;
        }
        .feature-box:hover {
            transform: translateY(-8px);
            box-shadow: 0 22px 38px -8px rgba(236, 72, 153, 0.2);
            border-color: #f9a8d4;
        }
        .feature-icon-wrapper {
            width: 64px;
            height: 64px;
            border-radius: 18px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.85rem;
            margin-bottom: 1.25rem;
            box-shadow: 0 8px 18px rgba(0, 0, 0, 0.06);
        }
        .calc-card {
            background: #ffffff;
            border-radius: 26px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 25px 50px -12px rgba(16, 185, 129, 0.15);
        }

        /* Responsive Portal: Tablet (<= 991.98px) */
        @media (max-width: 991.98px) {
            .portal-nav .navbar-collapse {
                background: #ffffff;
                border: 1px solid #e2e8f0;
                border-radius: 18px;
                padding: 1rem;
                margin-top: 0.75rem;
                box-shadow: 0 18px 36px -10px rgba(15, 23, 42, 0.12);
            }
            .portal-nav .navbar-nav .nav-link {
                padding: 0.65rem 0.9rem !important;
                border-radius: 12px;
            }
            .portal-nav .navbar-nav .nav-link:hover {
                background: #fdf2f8;
                color: #db2777 !important;
            }
            .portal-nav .d-flex.align-items-center.gap-2 {
                margin-top: 0.75rem;
                padding-top: 0.75rem;
                border-top: 1px solid #f1f5f9;
            }
            .portal-nav .d-flex.align-items-center.gap-2 .btn {
                width: 100%;
                justify-content: center;
            }
            .portal-hero {
                padding: 3.75rem 0 5.5rem;
            }
            .portal-hero h1.display-5 {
                font-size: 2.1rem;
            }
        }

        /* Responsive Portal: HP (<= 767.98px) */
        @media (max-width: 767.98px) {
            .portal-nav {
                padding-top: 0.65rem !important;
                padding-bottom: 0.65rem !important;
            }
            .portal-nav .brand-icon-wrapper {
                width: 38px;
                height: 38px;
                border-radius: 12px;
            }
            .portal-nav .brand-title {
                font-size: 0.96rem;
            }
            .portal-nav .brand-subtitle {
                font-size: 0.66rem;
            }
            .portal-hero {
                padding: 2.5rem 0 4.75rem;
            }
            .portal-hero h1.display-5 {
                font-size: 1.65rem;
                line-height: 1.28 !important;
            }
            .portal-hero p.lead {
                font-size: 0.92rem !important;
                margin-bottom: 1.5rem !important;
            }
            .portal-hero .d-flex.flex-wrap.gap-3 .btn {
                width: 100%;
                padding: 0.78rem 1.15rem !important;
                font-size: 0.9rem !important;
            }
            .floating-stat-card {
                margin-top: -2.75rem;
                border-radius: 20px;
                padding: 1.35rem 1rem !important;
            }
            .floating-stat-card .fs-1 {
                font-size: 1.75rem !important;
            }
            .floating-stat-card .small {
                font-size: 0.75rem;
                line-height: 1.3;
            }
            .feature-box {
                padding: 1.35rem 1.2rem;
                border-radius: 16px;
            }
            .feature-icon-wrapper {
                width: 52px;
                height: 52px;
                font-size: 1.45rem;
                margin-bottom: 0.9rem;
                border-radius: 14px;
            }
            #skrining h2, #layanan h2, #jadwal h2, #edukasi h2 {
                font-size: 1.4rem;
            }
            #skrining .btn-gradient-success {
                width: 100%;
                padding: 0.85rem 1.25rem !important;
            }
        }
    </style>
</head>
<body style="background-color: #fff9fb;">

    <!-- Navbar Publik -->
    <nav class="navbar navbar-expand-lg portal-nav sticky-top py-3">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-3" href="<?= base_url('portal.php') ?>">
                <div class="brand-icon-wrapper">
                    <i class="fa-solid fa-heart-pulse fs-5"></i>
                </div>
                <div>
                    <div class="brand-title"><?= htmlspecialchars(strtoupper($cfgNamaPosyandu)) ?></div>
                    <div class="brand-subtitle"><?= htmlspecialchars($cfgNamaDesa) ?></div>
                </div>
            </a>
            
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarPortal">
                <i class="bi bi-list fs-2 text-dark"></i>
            </button>

            <div class="collapse navbar-collapse" id="navbarPortal">
                <ul class="navbar-nav mx-auto mb-2 mb-lg-0 fw-medium">
                    <li class="nav-item"><a class="nav-link px-3 text-dark hover-primary" href="#beranda">Beranda</a></li>
                    <li class="nav-item"><a class="nav-link px-3 text-dark hover-primary" href="#skrining"><i class="fa-solid fa-calculator text-pink me-1"></i> Cek Stunting</a></li>
                    <li class="nav-item"><a class="nav-link px-3 text-dark hover-primary" href="#layanan">Layanan</a></li>
                    <li class="nav-item"><a class="nav-link px-3 text-dark hover-primary" href="#jadwal">Jadwal Posyandu</a></li>
                    <li class="nav-item"><a class="nav-link px-3 text-dark hover-primary" href="#edukasi">Edukasi Gizi</a></li>
                </ul>

                <div class="d-flex align-items-center gap-2">
                    <?php if (is_logged_in()): ?>
                        <a href="<?= base_url('modules/dashboard/index.php') ?>" class="btn btn-gradient-success btn-shine px-4 py-2">
                            <i class="bi bi-speedometer2 me-1"></i> Masuk Dashboard
                        </a>
                    <?php else: ?>
                        <a href="<?= base_url('auth/login.php') ?>" class="btn btn-gradient-success btn-shine px-4 py-2">
                            <i class="bi bi-box-arrow-in-right me-1"></i> Login Petugas / Kader
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section Sialangrampai Style -->
    <header class="portal-hero text-center text-lg-start" id="beranda">
        <div class="container position-relative" style="z-index: 5;">
            <div class="row align-items-center g-5">
                <div class="col-lg-7">
                    <div class="badge-glass mb-3">
                        <span class="pulse-dot"></span>
                        <span class="text-white">SISTEM INFORMASI POSYANDU DIGITAL</span>
                    </div>
                    <h1 class="display-5 fw-bold text-white mb-3" style="line-height: 1.2;">
                        Pelayanan Posyandu Modern, Cepat & Terpadu untuk Masa Depan Anak
                    </h1>
                    <p class="lead text-white text-opacity-90 mb-4" style="font-size: 1.1rem; max-width: 600px;">
                        Mewujudkan keluarga sehat bebas stunting melalui pemantauan tumbuh kembang balita digital, antenatal care ibu hamil, pelayanan kesehatan lansia, dan cakupan imunisasi lengkap.
                    </p>
                    <div class="d-flex flex-wrap gap-3 justify-content-center justify-content-lg-start">
                        <a href="#skrining" class="btn btn-glass btn-shine px-4 py-3 fw-bold fs-6">
                            <i class="fa-solid fa-child-reaching me-2"></i> Skrining Stunting Mandiri
                        </a>
                        <a href="#jadwal" class="btn btn-light text-pink px-4 py-3 fw-bold fs-6 shadow-sm">
                            <i class="bi bi-calendar-check me-2"></i> Jadwal Bulan Ini
                        </a>
                    </div>
                </div>

                <div class="col-lg-5">
                    <div class="hero-showcase-box">
                        <!-- Item 1: Imunisasi -->
                        <div class="hero-showcase-item mb-3">
                            <div class="hero-showcase-icon icon-emerald">
                                <i class="fa-solid fa-shield-virus"></i>
                            </div>
                            <div>
                                <h6 class="hero-showcase-title">Imunisasi Lengkap</h6>
                                <p class="hero-showcase-desc">Perlindungan dari 14 penyakit berbahaya untuk balita</p>
                            </div>
                        </div>

                        <!-- Item 2: Deteksi Stunting -->
                        <div class="hero-showcase-item mb-3">
                            <div class="hero-showcase-icon icon-blue">
                                <i class="fa-solid fa-weight-scale"></i>
                            </div>
                            <div>
                                <h6 class="hero-showcase-title">Deteksi Dini Stunting</h6>
                                <p class="hero-showcase-desc">Standar baku antropometri Z-score WHO & Kemenkes RI</p>
                            </div>
                        </div>

                        <!-- Item 3: Ibu Hamil & Lansia -->
                        <div class="hero-showcase-item">
                            <div class="hero-showcase-icon icon-rose">
                                <i class="fa-solid fa-person-cane"></i>
                            </div>
                            <div>
                                <h6 class="hero-showcase-title">Ibu Hamil & Posyandu Lansia</h6>
                                <p class="hero-showcase-desc">Pantau kesehatan ibu hamil, tensi darah, gula & kolesterol lansia</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Floating Statistics Card -->
    <div class="container">
        <div class="floating-stat-card p-4 p-md-5">
            <div class="row g-4 text-center justify-content-center">
                <div class="col-6 col-md-3">
                    <div class="fs-1 fw-bold text-pink mb-1"><?= $totalBalita ?></div>
                    <div class="text-muted fw-medium small">Balita Terpantau</div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="fs-1 fw-bold text-danger mb-1"><?= $totalBumil ?></div>
                    <div class="text-muted fw-medium small">Ibu Hamil Terlayani</div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="fs-1 fw-bold mb-1" style="color:#9333ea;"><?= $totalLansia ?></div>
                    <div class="text-muted fw-medium small">Lansia Terdaftar</div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="fs-1 fw-bold text-primary mb-1"><?= $totalVaksin ?></div>
                    <div class="text-muted fw-medium small">Dosis Imunisasi</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Interactive Section: Kalkulator Cek Stunting Mandiri Warga -->
    <section class="py-5 mt-4" id="skrining">
        <div class="container">
            <div class="text-center mb-5">
                <span class="badge bg-pink-subtle text-pink border border-pink-subtle px-3 py-1.5 rounded-pill fw-semibold mb-2">
                    <i class="bi bi-calculator me-1"></i> Fitur Interaktif Warga
                </span>
                <h2 class="fw-bold text-dark mb-2">Skrining Mandiri Pertumbuhan & Stunting Anak</h2>
                <p class="text-muted mx-auto" style="max-width: 620px;">
                    Ayah dan Ibu dapat memeriksa status gizi anak secara mandiri berdasarkan usia, berat badan, dan tinggi badan sesuai standar resmi Kemenkes RI.
                </p>
            </div>

            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="card-form-wrapper">
                        <div class="form-section-header mb-4">
                            <div class="form-section-icon">
                                <i class="fa-solid fa-child-reaching"></i>
                            </div>
                            <div>
                                <h5 class="form-section-title">Input Data Antropometri Balita</h5>
                                <p class="form-section-desc">Masukkan data pengukuran terbaru sesuai Buku KIA untuk estimasi cepat Z-Score.</p>
                            </div>
                        </div>

                        <div class="row g-3">
                            <div class="col-md-3 col-sm-6">
                                <label class="form-label">
                                    <span class="form-label-title"><i class="fa-solid fa-venus-mars text-muted"></i> Jenis Kelamin</span>
                                </label>
                                <div class="input-icon-group">
                                    <i class="bi bi-gender-ambiguous field-icon"></i>
                                    <select id="calc_jk" class="form-select">
                                        <option value="L">Laki-laki</option>
                                        <option value="P">Perempuan</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3 col-sm-6">
                                <label class="form-label">
                                    <span class="form-label-title"><i class="fa-solid fa-clock-rotate-left text-muted"></i> Usia Anak</span>
                                    <span class="badge-required">Wajib</span>
                                </label>
                                <div class="input-group">
                                    <input type="number" id="calc_usia" class="form-control" placeholder="0 - 60" min="0" max="60">
                                    <span class="input-group-text">Bln</span>
                                </div>
                            </div>
                            <div class="col-md-3 col-sm-6">
                                <label class="form-label">
                                    <span class="form-label-title"><i class="fa-solid fa-weight-scale text-muted"></i> Berat Badan</span>
                                    <span class="badge-required">Wajib</span>
                                </label>
                                <div class="input-group">
                                    <input type="number" step="0.1" id="calc_bb" class="form-control" placeholder="Contoh: 9.8" min="0.5" max="40">
                                    <span class="input-group-text">kg</span>
                                </div>
                            </div>
                            <div class="col-md-3 col-sm-6">
                                <label class="form-label">
                                    <span class="form-label-title"><i class="fa-solid fa-arrows-up-down text-muted"></i> Tinggi Badan</span>
                                    <span class="badge-required">Wajib</span>
                                </label>
                                <div class="input-group">
                                    <input type="number" step="0.1" id="calc_tb" class="form-control" placeholder="Contoh: 78.5" min="30" max="130">
                                    <span class="input-group-text">cm</span>
                                </div>
                            </div>
                            <div class="col-12 text-center mt-4">
                                <button type="button" class="btn btn-gradient-success btn-shine px-5 py-3 fs-6" onclick="hitungKalkulatorPublik()">
                                    <i class="bi bi-heart-pulse-fill me-2"></i> Analisis Status Gizi Sekarang
                                </button>
                            </div>
                        </div>

                        <!-- Hasil Skrining Publik -->
                        <div id="hasilKalkulatorPublik" class="mt-4" style="display: none;"></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Layanan Utama Posyandu -->
    <section class="py-5 bg-white" id="layanan">
        <div class="container">
            <div class="text-center mb-5">
                <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-3 py-1.5 rounded-pill fw-semibold mb-2">
                    <i class="bi bi-grid-fill me-1"></i> Layanan Kami
                </span>
                <h2 class="fw-bold text-dark mb-2">Layanan <?= htmlspecialchars($cfgNamaPosyandu) ?></h2>
                <p class="text-muted">Pelayanan kesehatan preventif dan promotif terbaik bagi seluruh keluarga.</p>
            </div>

            <div class="row g-4">
                <div class="col-md-6 col-lg-4">
                    <div class="feature-box">
                        <div class="feature-icon-wrapper" style="background: #ecfdf5; color: #10b981;">
                            <i class="fa-solid fa-baby"></i>
                        </div>
                        <h5 class="fw-bold text-dark mb-2">Penimbangan & Antropometri</h5>
                        <p class="text-muted small mb-0">Pengukuran berkala berat badan, tinggi badan, lingkar kepala, dan lingkar lengan untuk memantau grafik KMS anak.</p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4">
                    <div class="feature-box">
                        <div class="feature-icon-wrapper" style="background: #f0f9ff; color: #0284c7;">
                            <i class="fa-solid fa-syringe"></i>
                        </div>
                        <h5 class="fw-bold text-dark mb-2">Imunisasi Lengkap</h5>
                        <p class="text-muted small mb-0">Pemberian vaksin dasar lengkap (BCG, Polio, DPT-HB-Hib, PCV, Rotavirus, Campak/MR) serta vaksin lanjutan booster.</p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4">
                    <div class="feature-box">
                        <div class="feature-icon-wrapper" style="background: #fff1f2; color: #f43f5e;">
                            <i class="fa-solid fa-person-pregnant"></i>
                        </div>
                        <h5 class="fw-bold text-dark mb-2">Pemeriksaan Ibu Hamil (ANC)</h5>
                        <p class="text-muted small mb-0">Skrining kehamilan resiko tinggi, pemeriksaan tekanan darah, tinggi fundus, DJJ, dan pencegahan anemia dengan tablet Fe.</p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4">
                    <div class="feature-box">
                        <div class="feature-icon-wrapper" style="background: #fffbeb; color: #f59e0b;">
                            <i class="fa-solid fa-capsules"></i>
                        </div>
                        <h5 class="fw-bold text-dark mb-2">Vitamin A & Obat Cacing</h5>
                        <p class="text-muted small mb-0">Pemberian rutin Kapsul Vitamin A setiap bulan Februari & Agustus, serta obat cacing gratis untuk daya tahan tubuh anak.</p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4">
                    <div class="feature-box">
                        <div class="feature-icon-wrapper" style="background: #f5f3ff; color: #8b5cf6;">
                            <i class="fa-solid fa-bowl-food"></i>
                        </div>
                        <h5 class="fw-bold text-dark mb-2">Pemberian PMT Pemulihan</h5>
                        <p class="text-muted small mb-0">Penyaluran Makanan Tambahan padat gizi kaya protein hewani (telur, ikan lokal, susu) bagi balita berisiko stunting.</p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4">
                    <div class="feature-box">
                        <div class="feature-icon-wrapper" style="background: #fdf2f8; color: #db2777;">
                            <i class="fa-solid fa-person-cane"></i>
                        </div>
                        <h5 class="fw-bold text-dark mb-2">Posyandu Lansia Terpadu</h5>
                        <p class="text-muted small mb-0">Pemeriksaan tekanan darah, gula darah, kolesterol, asam urat, serta konseling kebugaran bagi warga lanjut usia.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Jadwal Posyandu Bulan Ini -->
    <section class="py-5" id="jadwal" style="background-color: #fff5f9;">
        <div class="container">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-5">
                <div>
                    <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle px-3 py-1.5 rounded-pill fw-semibold mb-2">
                        <i class="bi bi-calendar3 me-1"></i> Agenda Warga
                    </span>
                    <h2 class="fw-bold text-dark mb-0">Jadwal Pelayanan Posyandu Terdekat</h2>
                </div>
                <div class="text-muted small">
                    <i class="bi bi-info-circle me-1 text-primary"></i> Harap membawa Buku KIA saat berkunjung.
                </div>
            </div>

            <div class="row g-4">
                <?php if (empty($kegiatanList)): ?>
                    <div class="col-12">
                        <div class="card-modern p-5 text-center">
                            <div class="d-inline-flex align-items-center justify-content-center rounded-circle mb-3" style="width:64px;height:64px;background:#fdf2f8;color:#db2777;font-size:1.75rem;">
                                <i class="bi bi-calendar-event"></i>
                            </div>
                            <h5 class="fw-bold text-dark mb-1">Belum Ada Jadwal Kegiatan Posyandu</h5>
                            <p class="text-muted small mb-0">Jadwal pelayanan posyandu terbaru akan segera diumumkan oleh Kader <?= htmlspecialchars($cfgNamaPosyandu) ?>.</p>
                        </div>
                    </div>
                <?php else: ?>
                <?php foreach ($kegiatanList as $keg): ?>
                    <div class="col-md-4">
                        <div class="card-modern h-100 p-4 border-top border-4 border-success">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <span class="badge bg-success-subtle text-success px-2.5 py-1 rounded-pill fw-bold">
                                    <i class="bi bi-clock me-1"></i> <?= substr($keg['waktu_mulai'], 0, 5) ?> - <?= substr($keg['waktu_selesai'], 0, 5) ?> WIB
                                </span>
                                <?= badge_status_kegiatan($keg['status_kegiatan']) ?>
                            </div>
                            <h5 class="fw-bold text-dark mt-2 mb-2"><?= htmlspecialchars($keg['nama_kegiatan']) ?></h5>
                            <div class="small text-muted mb-3"><i class="bi bi-geo-alt-fill text-danger me-1"></i> <?= htmlspecialchars($keg['lokasi']) ?></div>
                            <div class="p-3 bg-light rounded-3 small text-secondary mb-3">
                                <?= htmlspecialchars($keg['keterangan'] ?: 'Pelayanan rutin bagi balita dan ibu hamil.') ?>
                            </div>
                            <div class="border-top pt-3 small text-muted d-flex justify-content-between align-items-center">
                                <span><i class="bi bi-calendar-event me-1 text-success"></i> <strong><?= tgl_indo($keg['tanggal_kegiatan']) ?></strong></span>
                                <span class="fw-medium text-dark"><i class="bi bi-person-badge me-1"></i> <?= htmlspecialchars($keg['nama_petugas']) ?></span>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- Edukasi Kesehatan & Tips Gizi -->
    <section class="py-5 bg-white" id="edukasi">
        <div class="container">
            <div class="text-center mb-5">
                <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-3 py-1.5 rounded-pill fw-semibold mb-2">
                    <i class="fa-solid fa-heart me-1"></i> Edukasi Keluarga
                </span>
                <h2 class="fw-bold text-dark mb-2">Informasi & Tips Gizi Cegah Stunting</h2>
                <p class="text-muted">Pedoman penting bagi orang tua demi tumbuh kembang optimal anak.</p>
            </div>

            <div class="row g-4">
                <div class="col-md-4">
                    <div class="card-modern h-100 p-4">
                        <span class="badge bg-primary-subtle text-primary px-3 py-1 rounded-pill mb-3" style="width: fit-content;">1000 HPK</span>
                        <h5 class="fw-bold text-dark mb-2">Pentingnya 1000 Hari Pertama Kehidupan</h5>
                        <p class="text-muted small">Periode emas sejak janin dalam kandungan hingga anak berusia 2 tahun merupakan penentu 80% perkembangan otak dan ketahanan fisik seumur hidup.</p>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card-modern h-100 p-4">
                        <span class="badge bg-success-subtle text-success px-3 py-1 rounded-pill mb-3" style="width: fit-content;">MPASI Seimbang</span>
                        <h5 class="fw-bold text-dark mb-2">Protein Hewani Setiap Hari</h5>
                        <p class="text-muted small">Berikan minimal satu jenis protein hewani (telur, hati ayam, ikan kembung, daging) pada setiap porsi makan anak untuk mempercepat kenaikan tinggi badan.</p>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card-modern h-100 p-4">
                        <span class="badge bg-warning-subtle text-warning-emphasis px-3 py-1 rounded-pill mb-3" style="width: fit-content;">Sanitasi & Air Bersih</span>
                        <h5 class="fw-bold text-dark mb-2">Kebersihan Lingkungan & Cuci Tangan</h5>
                        <p class="text-muted small">Infeksi berulang seperti diare dan cacingan dapat menghambat penyerapan nutrisi makanan. Selalu cuci tangan pakai sabun sebelum menyiapkan makanan anak.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer Modern -->
    <footer class="bg-dark text-white pt-5 pb-4">
        <div class="container">
            <div class="row g-4 mb-4">
                <div class="col-lg-5">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="brand-icon-wrapper" style="width: 42px; height: 42px;">
                            <i class="fa-solid fa-heart-pulse"></i>
                        </div>
                        <h5 class="fw-bold text-white mb-0"><?= htmlspecialchars(strtoupper($cfgNamaPosyandu)) ?></h5>
                    </div>
                    <p class="text-secondary small" style="max-width: 420px;">
                        Pelayanan kesehatan berbasis masyarakat terintegrasi digital untuk mempermudah pencatatan, pemantauan stunting balita, dan layanan ibu hamil secara transparan dan akuntabel.
                    </p>
                </div>
                <div class="col-lg-3 col-md-6">
                    <h6 class="fw-bold text-white mb-3">Tautan Cepat</h6>
                    <ul class="list-unstyled small text-secondary d-flex flex-column gap-2">
                        <li><a href="#beranda" class="text-secondary text-decoration-none hover-white">Beranda Utama</a></li>
                        <li><a href="#skrining" class="text-secondary text-decoration-none hover-white">Skrining Stunting Mandiri</a></li>
                        <li><a href="#layanan" class="text-secondary text-decoration-none hover-white">Daftar Pelayanan</a></li>
                        <li><a href="#jadwal" class="text-secondary text-decoration-none hover-white">Jadwal Posyandu</a></li>
                        <li><a href="<?= base_url('auth/login.php') ?>" class="text-pink text-decoration-none fw-bold">Login Sistem Kader</a></li>
                    </ul>
                </div>
                <div class="col-lg-4 col-md-6">
                    <h6 class="fw-bold text-white mb-3">Hubungi Posyandu</h6>
                    <div class="small text-secondary mb-2"><i class="bi bi-geo-alt-fill text-pink me-2"></i> <?= htmlspecialchars($cfgAlamat) ?></div>
                    <div class="small text-secondary mb-2"><i class="bi bi-whatsapp text-pink me-2"></i> WhatsApp Bidan: <?= htmlspecialchars($cfgNoWa) ?></div>
                    <div class="small text-secondary"><i class="bi bi-clock-fill text-pink me-2"></i> Pelayanan: <?= htmlspecialchars($cfgJadwalRutin) ?></div>
                </div>
            </div>

            <div class="border-top border-secondary pt-3 text-center small text-secondary">
                &copy; <?= date('Y') ?> <strong><?= htmlspecialchars($cfgNamaPosyandu) ?></strong>. Sistem Informasi Posyandu Digital.
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <!-- AOS Animate On Scroll -->
    <script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
    <!-- Ultra-Modern 2026 Glass Toast & Dialog Plugin -->
    <script src="<?= base_url('assets/js/modern-ui.js?v=6.0') ?>"></script>

    <!-- Script Kalkulator Cek Stunting Mandiri -->
    <script>
        if (typeof AOS !== 'undefined') {
            AOS.init({ duration: 650, once: true, easing: 'ease-out-cubic' });
        }

        // Auto-tutup menu navbar HP/Tablet saat salah satu link diklik
        document.querySelectorAll('#navbarPortal .nav-link').forEach(function (link) {
            link.addEventListener('click', function () {
                const navCollapse = document.getElementById('navbarPortal');
                if (navCollapse && navCollapse.classList.contains('show')) {
                    const bsCollapse = bootstrap.Collapse.getOrCreateInstance(navCollapse);
                    bsCollapse.hide();
                }
            });
        });

        // Hapus highlight error saat user mulai mengetik
        ['calc_usia', 'calc_bb', 'calc_tb'].forEach(function (id) {
            const el = document.getElementById(id);
            if (el) {
                el.addEventListener('input', function () {
                    this.classList.remove('input-invalid-glow');
                });
            }
        });

        function hitungKalkulatorPublik() {
            const jk = document.getElementById('calc_jk').value;
            const usiaEl = document.getElementById('calc_usia');
            const bbEl = document.getElementById('calc_bb');
            const tbEl = document.getElementById('calc_tb');

            const usiaRaw = usiaEl.value.trim();
            const bbRaw = bbEl.value.trim();
            const tbRaw = tbEl.value.trim();
            const usia = parseFloat(usiaRaw);
            const bb = parseFloat(bbRaw);
            const tb = parseFloat(tbRaw);
            const resultBox = document.getElementById('hasilKalkulatorPublik');

            // Cek kolom yang belum valid & beri animasi shake + glow modern
            const invalidFields = [];
            [usiaEl, bbEl, tbEl].forEach(el => el.classList.remove('input-invalid-glow'));

            if (usiaRaw === '' || isNaN(usia) || usia < 0 || usia > 60) invalidFields.push({ el: usiaEl, label: 'Usia (0–60 bulan)' });
            if (bbRaw === '' || isNaN(bb) || bb <= 0) invalidFields.push({ el: bbEl, label: 'Berat Badan (kg)' });
            if (tbRaw === '' || isNaN(tb) || tb <= 0) invalidFields.push({ el: tbEl, label: 'Tinggi Badan (cm)' });

            if (invalidFields.length > 0) {
                invalidFields.forEach(item => {
                    void item.el.offsetWidth; // trigger reflow agar animasi shake selalu main
                    item.el.classList.add('input-invalid-glow');
                });
                invalidFields[0].el.focus();

                const listText = invalidFields.map(i => `<strong>${i.label}</strong>`).join(', ');
                ModernUI.toast({
                    type: 'warning',
                    title: 'Data Belum Lengkap',
                    message: `Harap lengkapi ${listText} terlebih dahulu untuk menganalisis status gizi.`,
                    duration: 4200
                });
                return;
            }

            // Standar WHO / Kemenkes RI
            let tbStandar, bbStandar;
            if (usia <= 6) {
                tbStandar = 50 + (usia * 2.8);
                bbStandar = 3.3 + (usia * 0.75);
            } else if (usia <= 12) {
                tbStandar = 67 + ((usia - 6) * 1.5);
                bbStandar = 7.8 + ((usia - 6) * 0.3);
            } else if (usia <= 24) {
                tbStandar = 76 + ((usia - 12) * 1.0);
                bbStandar = 9.6 + ((usia - 12) * 0.22);
            } else {
                tbStandar = 88 + ((usia - 24) * 0.65);
                bbStandar = 12.2 + ((usia - 24) * 0.17);
            }

            if (jk === 'P') {
                tbStandar -= 1.0;
                bbStandar -= 0.5;
            }

            const sdTb = (usia <= 12) ? 3.0 : 4.0;
            const sdBb = (usia <= 12) ? 1.0 : 1.5;

            const deviasiTb = (tb - tbStandar) / sdTb;
            const deviasiBb = (bb - bbStandar) / sdBb;

            let status = 'Gizi Baik (Normal)';
            let accentBg = '#ecfdf5';
            let accentBorder = '#a7f3d0';
            let accentText = '#059669';
            let icon = 'bi-shield-check';
            let toastType = 'success';
            let penjelasan = 'Selamat! Tinggi dan berat badan ananda sesuai dengan rentang kurva pertumbuhan normal standar Kemenkes RI. Lanjutkan pola makan gizi seimbang dan imunisasi.';

            if (deviasiTb < -2.0) {
                status = 'Perhatian: Berisiko Stunting';
                accentBg = '#fff1f2';
                accentBorder = '#fecdd3';
                accentText = '#e11d48';
                icon = 'bi-exclamation-triangle-fill';
                toastType = 'danger';
                penjelasan = `Tinggi badan ananda (${tb} cm) berada di bawah ambang batas median normal untuk usia ${usia} bulan. Disarankan untuk segera berkonsultasi ke Posyandu Desa Sanglar atau Puskesmas guna mendapatkan pendampingan PMT tinggi protein hewani (telur, susu, ikan).`;
            } else if (deviasiBb < -2.0) {
                status = 'Perhatian: Gizi Kurang';
                accentBg = '#fffbeb';
                accentBorder = '#fde68a';
                accentText = '#d97706';
                icon = 'bi-exclamation-circle-fill';
                toastType = 'warning';
                penjelasan = `Berat badan ananda (${bb} kg) berada di bawah garis standar normal. Disarankan meningkatkan asupan kalori dan variasi makanan harian anak.`;
            } else if (deviasiBb > 2.0) {
                status = 'Gizi Lebih / Berat Berlebih';
                accentBg = '#f0f9ff';
                accentBorder = '#bae6fd';
                accentText = '#0284c7';
                icon = 'bi-arrow-up-circle-fill';
                toastType = 'info';
                penjelasan = 'Berat badan ananda berada di atas kurva median. Seimbangkan asupan nutrisi dan kurangi makanan berpemanis buatan.';
            }

            resultBox.style.display = 'block';
            resultBox.innerHTML = `
                <div class="p-4 rounded-4 shadow-sm" style="background:${accentBg}; border:1.5px solid ${accentBorder};">
                    <div class="d-flex align-items-start gap-3">
                        <div class="rounded-4 d-inline-flex align-items-center justify-content-center flex-shrink-0" style="width:52px;height:52px;background:#ffffff;color:${accentText};font-size:1.5rem;box-shadow:0 6px 14px rgba(0,0,0,0.06);">
                            <i class="bi ${icon}"></i>
                        </div>
                        <div class="flex-grow-1">
                            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-1">
                                <h5 class="fw-bold mb-0" style="color:${accentText};">${status}</h5>
                                <span class="badge rounded-pill px-3 py-1" style="background:#ffffff;color:${accentText};border:1px solid ${accentBorder};">Usia ${usia} Bulan</span>
                            </div>
                            <p class="mb-3 text-dark small" style="line-height:1.6;">${penjelasan}</p>
                            <div class="d-flex flex-wrap gap-2">
                                <span class="badge bg-white text-dark border px-3 py-2 rounded-3 fw-medium">
                                    <i class="fa-solid fa-arrows-up-down text-primary me-1"></i> Tinggi Ideal: <strong>~${tbStandar.toFixed(1)} cm</strong>
                                </span>
                                <span class="badge bg-white text-dark border px-3 py-2 rounded-3 fw-medium">
                                    <i class="fa-solid fa-weight-scale text-success me-1"></i> Berat Ideal: <strong>~${bbStandar.toFixed(1)} kg</strong>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            `;

            resultBox.scrollIntoView({ behavior: 'smooth', block: 'nearest' });

            ModernUI.toast({
                type: toastType,
                title: 'Analisis Selesai',
                message: `Status gizi balita: <strong>${status}</strong>`,
                duration: 3600
            });
        }
    </script>
</body>
</html>
