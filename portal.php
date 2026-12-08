<?php
/**
 * SISTEM INFORMASI POSYANDU DIGITAL (SIPOSYANDU)
 * File: portal.php
 * Next-Gen 2026 Organic Rose-Pink Aurora & Bento Public Portal
 */
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/functions.php';

if (!headers_sent()) {
    header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
    header('Pragma: no-cache');
}

$db = get_db();
ensure_lansia_tables($db);

$totalBalita = (int)$db->query("SELECT COUNT(*) FROM balita WHERE status_aktif = 1")->fetchColumn();
$totalBumil  = (int)$db->query("SELECT COUNT(*) FROM ibu_hamil WHERE status_kehamilan != 'Selesai'")->fetchColumn();
$totalLansia = (int)$db->query("SELECT COUNT(*) FROM lansia WHERE status_aktif = 1")->fetchColumn();
$totalKader  = (int)$db->query("SELECT COUNT(*) FROM kader WHERE status_aktif = 1")->fetchColumn();
$totalVaksin = (int)$db->query("SELECT COUNT(*) FROM imunisasi WHERE status_imunisasi = 'Selesai'")->fetchColumn();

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
    <title>Portal <?= htmlspecialchars($cfgNamaPosyandu) ?> - Pelayanan Terpadu Balita, Ibu Hamil &amp; Lansia</title>

    <!-- Google Fonts: Plus Jakarta Sans & Poppins -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap 5.3.3 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <!-- AOS Animate On Scroll -->
    <link rel="stylesheet" href="https://unpkg.com/aos@2.3.4/dist/aos.css">
    <!-- Custom Application CSS -->
    <link rel="stylesheet" href="<?= base_url('assets/css/style.css?v=7.2') ?>">

    <style>
        html { scroll-behavior: smooth; }
        body { background: #fff7fb; }

        /* Detached Floating Glass Pill Navbar */
        .portal-nav-wrap {
            position: fixed;
            top: 14px;
            left: 0;
            right: 0;
            z-index: 1030;
            padding: 0 14px;
            pointer-events: none;
        }
        .portal-pill-nav {
            pointer-events: auto;
            max-width: 1180px;
            margin: 0 auto;
            background: rgba(255, 255, 255, 0.86);
            backdrop-filter: blur(22px);
            -webkit-backdrop-filter: blur(22px);
            border: 1px solid rgba(255, 255, 255, 0.95);
            border-radius: 999px;
            padding: 0.55rem 1.25rem;
            box-shadow: 0 16px 38px -10px rgba(219, 39, 119, 0.18), 0 4px 12px rgba(30, 27, 46, 0.05);
        }

        /* Organic Multi-Stop Aurora Wave Hero */
        .portal-hero {
            background: linear-gradient(135deg, #831843 0%, #be185d 26%, #ec4899 64%, #a855f7 100%);
            position: relative;
            padding: 8.2rem 0 8.5rem;
            color: #ffffff;
            overflow: hidden;
        }
        .portal-hero::before {
            content: '';
            position: absolute;
            top: -15%;
            right: -8%;
            width: 580px;
            height: 580px;
            background: radial-gradient(circle, rgba(255, 255, 255, 0.25) 0%, rgba(255, 255, 255, 0) 68%);
            border-radius: 50%;
            pointer-events: none;
        }
        .portal-hero::after {
            content: '';
            position: absolute;
            bottom: -20%;
            left: 4%;
            width: 520px;
            height: 520px;
            background: radial-gradient(circle, rgba(249, 168, 212, 0.36) 0%, rgba(255, 255, 255, 0) 70%);
            border-radius: 50%;
            pointer-events: none;
        }
        .hero-bottom-wave {
            position: absolute;
            bottom: -1px;
            left: 0;
            width: 100%;
            height: 85px;
            display: block;
            z-index: 3;
        }

        /* Tilted Halo Backdrop behind Showcase Card */
        .showcase-halo-wrap {
            position: relative;
        }
        .showcase-halo-wrap::before {
            content: '';
            position: absolute;
            inset: -10px;
            border-radius: 34px;
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.35), rgba(249, 168, 212, 0.2));
            transform: rotate(-3deg);
            z-index: 1;
            pointer-events: none;
        }

        /* Floating Sculptural Stats Strip */
        .floating-stat-strip {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(22px);
            border-radius: 32px;
            box-shadow: 0 24px 48px -12px rgba(219, 39, 119, 0.18);
            border: 1px solid rgba(255, 255, 255, 0.96);
            margin-top: -3.2rem;
            position: relative;
            z-index: 10;
            padding: 1.75rem 2rem;
        }
        .stat-pill-orb {
            width: 48px;
            height: 48px;
            border-radius: 16px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
            margin-bottom: 0.6rem;
        }

        /* Creative Asymmetric Bento Service Cards */
        .bento-service-featured {
            background: linear-gradient(135deg, #db2777 0%, #ec4899 54%, #a855f7 100%);
            color: #ffffff;
            border-radius: 30px;
            padding: 2.25rem;
            position: relative;
            overflow: hidden;
            height: 100%;
            box-shadow: 0 22px 44px -12px rgba(219, 39, 119, 0.38);
            transition: transform 0.32s ease;
        }
        .bento-service-featured:hover { transform: translateY(-6px); }
        .bento-service-featured::after {
            content: '';
            position: absolute;
            width: 240px;
            height: 240px;
            right: -60px;
            bottom: -70px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(255,255,255,0.22) 0%, transparent 70%);
        }

        .bento-service-soft {
            background: rgba(255, 255, 255, 0.88);
            backdrop-filter: blur(16px);
            border: 1px solid #fce7f3;
            border-radius: 28px;
            padding: 1.85rem;
            height: 100%;
            position: relative;
            overflow: hidden;
            box-shadow: 0 10px 28px -8px rgba(236, 72, 153, 0.1);
            transition: all 0.32s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .bento-service-soft:hover {
            transform: translateY(-6px);
            border-color: #f472b6;
            box-shadow: 0 22px 40px -10px rgba(236, 72, 153, 0.22);
        }
        .bento-service-lavender {
            background: linear-gradient(145deg, #faf5ff 0%, #fdf2f8 100%);
            border: 1px solid #e9d5ff;
        }

        .service-orb {
            width: 58px;
            height: 58px;
            border-radius: 20px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.55rem;
            margin-bottom: 1.15rem;
        }

        /* Plum-Rose Organic Wave Footer */
        .portal-footer {
            background: linear-gradient(145deg, #2a1030 0%, #44123c 55%, #230f2c 100%);
            color: #f8e7f2;
            position: relative;
            margin-top: 3rem;
        }
        .footer-top-wave {
            display: block;
            width: 100%;
            height: 60px;
            margin-top: -1px;
        }

        /* Responsive Portal Pill Nav */
        @media (max-width: 991.98px) {
            .portal-pill-nav { border-radius: 24px; padding: 0.65rem 1rem; }
            .portal-pill-nav .navbar-collapse {
                margin-top: 0.75rem;
                padding-top: 0.75rem;
                border-top: 1px solid #fce7f3;
            }
            .portal-pill-nav .nav-link { padding: 0.65rem 0.9rem !important; border-radius: 14px; }
            .portal-pill-nav .nav-link:hover { background: #fdf2f8; color: #db2777 !important; }
            .portal-pill-nav .btn { width: 100%; justify-content: center; margin-top: 0.5rem; }
            .portal-hero { padding: 6.75rem 0 6.5rem; }
            .portal-hero h1.display-5 { font-size: 2rem; }
        }
        @media (max-width: 767.98px) {
            .portal-hero { padding: 6.2rem 0 5.5rem; }
            .portal-hero h1.display-5 { font-size: 1.62rem; line-height: 1.28 !important; }
            .portal-hero p.lead { font-size: 0.92rem !important; }
            .portal-hero .d-flex.flex-wrap.gap-3 .btn { width: 100%; padding: 0.78rem 1rem !important; }
            .floating-stat-strip { margin-top: -2.2rem; border-radius: 24px; padding: 1.25rem 1rem; }
            .bento-service-featured, .bento-service-soft { padding: 1.45rem; border-radius: 22px; }
            #skrining .btn-gradient-pink { width: 100%; }
        }
    </style>
</head>
<body>

    <!-- Detached Floating Glass Pill Navbar -->
    <div class="portal-nav-wrap">
        <nav class="navbar navbar-expand-lg portal-pill-nav">
            <div class="container-fluid px-1">
                <a class="navbar-brand d-flex align-items-center gap-2.5 m-0" href="<?= base_url('') ?>">
                    <div class="brand-icon-wrapper" style="width:40px;height:40px;border-radius:14px;">
                        <i class="fa-solid fa-heart-pulse"></i>
                    </div>
                    <div>
                        <div class="brand-title" style="font-size:0.95rem;"><?= htmlspecialchars(strtoupper($cfgNamaPosyandu)) ?></div>
                        <div class="brand-subtitle" style="font-size:0.64rem;"><?= htmlspecialchars($cfgNamaDesa) ?></div>
                    </div>
                </a>

                <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#navbarPortal">
                    <i class="bi bi-list fs-2 text-pink"></i>
                </button>

                <div class="collapse navbar-collapse" id="navbarPortal">
                    <ul class="navbar-nav mx-auto mb-2 mb-lg-0 fw-semibold small">
                        <li class="nav-item"><a class="nav-link px-3 text-dark" href="#beranda">Beranda</a></li>
                        <li class="nav-item"><a class="nav-link px-3 text-dark" href="#skrining"><i class="fa-solid fa-calculator text-pink me-1"></i> Cek Stunting</a></li>
                        <li class="nav-item"><a class="nav-link px-3 text-dark" href="#layanan">Layanan</a></li>
                        <li class="nav-item"><a class="nav-link px-3 text-dark" href="#jadwal">Jadwal</a></li>
                        <li class="nav-item"><a class="nav-link px-3 text-dark" href="#edukasi">Edukasi</a></li>
                    </ul>

                    <div class="d-flex align-items-center gap-2">
                        <?php if (is_logged_in()): ?>
                            <a href="<?= base_url('modules/dashboard/index.php') ?>" class="btn btn-gradient-pink btn-shine rounded-pill px-3.5 py-2">
                                <i class="bi bi-speedometer2 me-1"></i> Dashboard
                            </a>
                            <a href="<?= base_url('auth/logout.php') ?>" class="btn btn-glass-dark rounded-pill px-3 py-2" title="Keluar dari Sesi Petugas">
                                <i class="bi bi-box-arrow-right text-danger"></i> <span class="d-lg-none">Keluar</span>
                            </a>
                        <?php else: ?>
                            <a href="<?= base_url('auth/login.php') ?>" class="btn btn-gradient-pink btn-shine rounded-pill px-4 py-2">
                                <i class="bi bi-shield-lock-fill me-1"></i> Login Petugas
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </nav>
    </div>

    <!-- Organic Aurora Wave Hero -->
    <header class="portal-hero text-center text-lg-start" id="beranda">
        <div class="container position-relative" style="z-index: 5;">
            <div class="row align-items-center g-5">
                <div class="col-lg-7" data-aos="fade-up">
                    <div class="badge-glass mb-3">
                        <span class="pulse-dot"></span>
                        <span>POSYANDU DIGITAL TERPADU &bull; <?= htmlspecialchars(strtoupper($cfgNamaDesa)) ?></span>
                    </div>
                    <h1 class="display-5 fw-extrabold text-white mb-3" style="line-height: 1.18; letter-spacing: -0.03em;">
                        Kesehatan Balita, Ibu Hamil &amp; Lansia dalam Satu Genggaman Modern
                    </h1>
                    <p class="lead text-white text-opacity-90 mb-4" style="font-size: 1.05rem; max-width: 580px;">
                        Pantau tumbuh kembang anak bebas stunting, antenatal care ibu hamil, serta pemeriksaan tensi &amp; gula darah lansia secara transparan dan ramah keluarga.
                    </p>
                    <div class="d-flex flex-wrap gap-3 justify-content-center justify-content-lg-start">
                        <a href="#skrining" class="btn btn-glass btn-shine px-4 py-3 fw-bold">
                            <i class="fa-solid fa-child-reaching me-1"></i> Cek Stunting Mandiri
                        </a>
                        <a href="#jadwal" class="btn btn-light text-pink rounded-pill px-4 py-3 fw-bold shadow-sm">
                            <i class="bi bi-calendar-heart me-1"></i> Jadwal Bulan Ini
                        </a>
                    </div>
                </div>

                <div class="col-lg-5" data-aos="fade-left">
                    <div class="showcase-halo-wrap">
                        <div class="hero-showcase-box">
                            <div class="hero-showcase-item mb-3">
                                <div class="hero-showcase-icon icon-emerald"><i class="fa-solid fa-shield-virus"></i></div>
                                <div>
                                    <h6 class="hero-showcase-title">Imunisasi &amp; Vitamin A</h6>
                                    <p class="hero-showcase-desc">Jadwal vaksin dasar lengkap &amp; pengingat rutin warga</p>
                                </div>
                            </div>
                            <div class="hero-showcase-item mb-3">
                                <div class="hero-showcase-icon icon-blue"><i class="fa-solid fa-weight-scale"></i></div>
                                <div>
                                    <h6 class="hero-showcase-title">Radar Deteksi Stunting</h6>
                                    <p class="hero-showcase-desc">Antropometri Z-Score otomatis standar WHO &amp; Kemenkes RI</p>
                                </div>
                            </div>
                            <div class="hero-showcase-item">
                                <div class="hero-showcase-icon icon-rose"><i class="fa-solid fa-person-cane"></i></div>
                                <div>
                                    <h6 class="hero-showcase-title">Ibu Hamil &amp; Posyandu Lansia</h6>
                                    <p class="hero-showcase-desc">Pantau kehamilan ANC, tensi, gula darah &amp; kolesterol</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Smooth Organic Bottom Wave -->
        <svg class="hero-bottom-wave" viewBox="0 0 1440 90" preserveAspectRatio="none">
            <path d="M0,45 C240,95 480,0 740,42 C1000,84 1240,18 1440,52 L1440,90 L0,90 Z" fill="#fff7fb"/>
        </svg>
    </header>

    <!-- Sculptural Floating Stats Strip -->
    <div class="container">
        <div class="floating-stat-strip" data-aos="fade-up">
            <div class="row g-3 text-center justify-content-center">
                <div class="col-6 col-md-3">
                    <div class="stat-pill-orb" style="background:#fdf2f8;color:#db2777;"><i class="fa-solid fa-baby"></i></div>
                    <div class="fs-2 fw-extrabold text-dark lh-1 mb-1"><?= $totalBalita ?></div>
                    <div class="text-muted fw-semibold small">Balita Terpantau</div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="stat-pill-orb" style="background:#fff1f2;color:#e11d48;"><i class="fa-solid fa-person-pregnant"></i></div>
                    <div class="fs-2 fw-extrabold text-dark lh-1 mb-1"><?= $totalBumil ?></div>
                    <div class="text-muted fw-semibold small">Ibu Hamil Aktif</div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="stat-pill-orb" style="background:#faf5ff;color:#9333ea;"><i class="fa-solid fa-person-cane"></i></div>
                    <div class="fs-2 fw-extrabold text-dark lh-1 mb-1"><?= $totalLansia ?></div>
                    <div class="text-muted fw-semibold small">Lansia Terdaftar</div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="stat-pill-orb" style="background:#f0f9ff;color:#0284c7;"><i class="fa-solid fa-syringe"></i></div>
                    <div class="fs-2 fw-extrabold text-dark lh-1 mb-1"><?= $totalVaksin ?></div>
                    <div class="text-muted fw-semibold small">Dosis Imunisasi</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Interactive Kalkulator Stunting Mandiri -->
    <section class="py-5 mt-4" id="skrining">
        <div class="container">
            <div class="text-center mb-4" data-aos="fade-up">
                <span class="badge bg-pink-subtle text-pink border border-pink-subtle px-3.5 py-2 rounded-pill fw-bold mb-2">
                    <i class="bi bi-sparkles me-1"></i> Fitur Interaktif Warga
                </span>
                <h2 class="fw-extrabold text-dark mb-2">Skrining Mandiri Pertumbuhan &amp; Stunting</h2>
                <p class="text-muted mx-auto" style="max-width: 600px;">
                    Periksa status gizi anak secara instan berdasarkan usia, berat badan, dan tinggi badan sesuai standar baku Kemenkes RI.
                </p>
            </div>

            <div class="row justify-content-center" data-aos="fade-up">
                <div class="col-lg-10">
                    <div class="card-form-wrapper">
                        <div class="form-section-header mb-4">
                            <div class="form-section-icon"><i class="fa-solid fa-child-reaching"></i></div>
                            <div>
                                <h5 class="form-section-title">Kalkulator Antropometri Balita</h5>
                                <p class="form-section-desc">Masukkan data pengukuran terbaru sesuai Buku KIA untuk analisis cepat.</p>
                            </div>
                        </div>

                        <div class="row g-3">
                            <div class="col-md-3 col-sm-6">
                                <label class="form-label"><span class="form-label-title"><i class="fa-solid fa-venus-mars text-pink"></i> Jenis Kelamin</span></label>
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
                                    <span class="form-label-title"><i class="fa-solid fa-clock-rotate-left text-pink"></i> Usia Anak</span>
                                    <span class="badge-required">Wajib</span>
                                </label>
                                <div class="input-group">
                                    <input type="number" id="calc_usia" class="form-control" placeholder="0 - 60" min="0" max="60">
                                    <span class="input-group-text">Bln</span>
                                </div>
                            </div>
                            <div class="col-md-3 col-sm-6">
                                <label class="form-label">
                                    <span class="form-label-title"><i class="fa-solid fa-weight-scale text-pink"></i> Berat Badan</span>
                                    <span class="badge-required">Wajib</span>
                                </label>
                                <div class="input-group">
                                    <input type="number" step="0.1" id="calc_bb" class="form-control" placeholder="Contoh: 9.8" min="0.5" max="40">
                                    <span class="input-group-text">kg</span>
                                </div>
                            </div>
                            <div class="col-md-3 col-sm-6">
                                <label class="form-label">
                                    <span class="form-label-title"><i class="fa-solid fa-arrows-up-down text-pink"></i> Tinggi Badan</span>
                                    <span class="badge-required">Wajib</span>
                                </label>
                                <div class="input-group">
                                    <input type="number" step="0.1" id="calc_tb" class="form-control" placeholder="Contoh: 78.5" min="30" max="130">
                                    <span class="input-group-text">cm</span>
                                </div>
                            </div>
                            <div class="col-12 text-center mt-4">
                                <button type="button" class="btn btn-gradient-pink btn-shine rounded-pill px-5 py-3 fs-6" onclick="hitungKalkulatorPublik()">
                                    <i class="bi bi-heart-pulse-fill me-1"></i> Analisis Status Gizi Sekarang
                                </button>
                            </div>
                        </div>

                        <div id="hasilKalkulatorPublik" class="mt-4" style="display: none;"></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ASYMMETRIC BENTO-GRID LAYANAN POSYANDU -->
    <section class="py-5" id="layanan">
        <div class="container">
            <div class="text-center mb-5" data-aos="fade-up">
                <span class="badge bg-pink-subtle text-pink border border-pink-subtle px-3.5 py-2 rounded-pill fw-bold mb-2">
                    <i class="bi bi-grid-1x2-fill me-1"></i> Layanan Terpadu
                </span>
                <h2 class="fw-extrabold text-dark mb-2">Layanan <?= htmlspecialchars($cfgNamaPosyandu) ?></h2>
                <p class="text-muted">Pelayanan kesehatan preventif lintas generasi dari bayi hingga lansia.</p>
            </div>

            <div class="row g-4">
                <!-- Featured Wide Bento Card -->
                <div class="col-lg-7" data-aos="fade-up">
                    <div class="bento-service-featured d-flex flex-column justify-content-between">
                        <div class="position-relative" style="z-index:2;">
                            <div class="service-orb" style="background:rgba(255,255,255,0.2);color:#ffffff;">
                                <i class="fa-solid fa-baby"></i>
                            </div>
                            <span class="badge bg-white bg-opacity-20 text-white rounded-pill px-3 py-1 mb-2 small">LAYANAN UNGGULAN</span>
                            <h4 class="fw-extrabold text-white mb-2">Penimbangan, Antropometri &amp; Radar Stunting</h4>
                            <p class="text-white text-opacity-90 mb-0" style="max-width:500px;">
                                Pengukuran berkala berat badan, tinggi badan, lingkar kepala, dan LiLA dengan deteksi dini stunting otomatis serta grafik KMS digital terintegrasi.
                            </p>
                        </div>
                        <div class="d-flex flex-wrap gap-2 mt-4 position-relative" style="z-index:2;">
                            <span class="badge bg-white bg-opacity-20 text-white rounded-pill px-3 py-1.5">Standar WHO</span>
                            <span class="badge bg-white bg-opacity-20 text-white rounded-pill px-3 py-1.5">KMS Digital</span>
                            <span class="badge bg-white bg-opacity-20 text-white rounded-pill px-3 py-1.5">PMT Pemulihan</span>
                        </div>
                    </div>
                </div>

                <!-- Lavender Bento Card: Posyandu Lansia -->
                <div class="col-lg-5" data-aos="fade-up" data-aos-delay="80">
                    <div class="bento-service-soft bento-service-lavender d-flex flex-column justify-content-between">
                        <div>
                            <div class="service-orb" style="background:#f3e8ff;color:#9333ea;">
                                <i class="fa-solid fa-person-cane"></i>
                            </div>
                            <h5 class="fw-extrabold text-dark mb-2">Posyandu Lansia Terpadu</h5>
                            <p class="text-muted small mb-0">
                                Pemeriksaan tekanan darah (hipertensi), gula darah sewaktu, kolesterol, asam urat, indeks massa tubuh, serta konseling kebugaran khusus warga lanjut usia.
                            </p>
                        </div>
                        <div class="mt-3 pt-3 border-top border-pink-subtle small fw-bold" style="color:#9333ea;">
                            <i class="bi bi-shield-lock me-1"></i> Dilengkapi Privasi NIK Transparan
                        </div>
                    </div>
                </div>

                <!-- Bottom 3 Sleek Bento Cards -->
                <div class="col-md-6 col-lg-4" data-aos="fade-up">
                    <div class="bento-service-soft">
                        <div class="service-orb" style="background:#fff1f2;color:#e11d48;"><i class="fa-solid fa-person-pregnant"></i></div>
                        <h5 class="fw-bold text-dark mb-2">Antenatal Care (ANC)</h5>
                        <p class="text-muted small mb-0">Skrining kehamilan risiko tinggi, pemeriksaan tekanan darah, tinggi fundus, DJJ, dan suplementasi tablet tambah darah (Fe).</p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="60">
                    <div class="bento-service-soft">
                        <div class="service-orb" style="background:#f0f9ff;color:#0284c7;"><i class="fa-solid fa-syringe"></i></div>
                        <h5 class="fw-bold text-dark mb-2">Imunisasi Dasar Lengkap</h5>
                        <p class="text-muted small mb-0">Pemberian vaksin BCG, Polio, DPT-HB-Hib, PCV, Rotavirus, Campak/MR beserta jadwal pengingat dosis lanjutan.</p>
                    </div>
                </div>

                <div class="col-md-12 col-lg-4" data-aos="fade-up" data-aos-delay="120">
                    <div class="bento-service-soft">
                        <div class="service-orb" style="background:#fffbeb;color:#d97706;"><i class="fa-solid fa-bowl-food"></i></div>
                        <h5 class="fw-bold text-dark mb-2">Vitamin A, PMT &amp; Konseling</h5>
                        <p class="text-muted small mb-0">Pemberian Vitamin A rutin, obat cacing, makanan tambahan padat protein hewani, serta kelas konseling gizi bersama Bidan Desa.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Jadwal Posyandu -->
    <section class="py-5" id="jadwal">
        <div class="container">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
                <div>
                    <span class="badge bg-pink-subtle text-pink border border-pink-subtle px-3 py-1.5 rounded-pill fw-bold mb-2">
                        <i class="bi bi-calendar-heart me-1"></i> Agenda Warga
                    </span>
                    <h2 class="fw-extrabold text-dark mb-0">Jadwal Pelayanan Terdekat</h2>
                </div>
                <div class="badge bg-white text-muted border border-pink-subtle rounded-pill px-3.5 py-2 shadow-sm">
                    <i class="bi bi-info-circle me-1 text-pink"></i> Harap membawa Buku KIA / KTP saat berkunjung
                </div>
            </div>

            <div class="row g-4">
                <?php if (empty($kegiatanList)): ?>
                    <div class="col-12">
                        <div class="card-modern p-5 text-center">
                            <div class="d-inline-flex align-items-center justify-content-center rounded-circle mb-3" style="width:66px;height:66px;background:#fdf2f8;color:#db2777;font-size:1.75rem;">
                                <i class="bi bi-calendar-heart"></i>
                            </div>
                            <h5 class="fw-bold text-dark mb-1">Belum Ada Jadwal Kegiatan Posyandu</h5>
                            <p class="text-muted small mb-0">Jadwal pelayanan terbaru akan segera diumumkan oleh Kader <?= htmlspecialchars($cfgNamaPosyandu) ?>.</p>
                        </div>
                    </div>
                <?php else: ?>
                    <?php foreach ($kegiatanList as $keg): ?>
                        <div class="col-md-4">
                            <div class="card-modern h-100 p-4">
                                <div class="d-flex justify-content-between align-items-start gap-2 mb-3">
                                    <span class="badge bg-pink-subtle text-pink px-3 py-1.5 rounded-pill fw-bold">
                                        <i class="bi bi-clock me-1"></i> <?= substr($keg['waktu_mulai'], 0, 5) ?> - <?= substr($keg['waktu_selesai'], 0, 5) ?> WIB
                                    </span>
                                    <?= badge_status_kegiatan($keg['status_kegiatan']) ?>
                                </div>
                                <h5 class="fw-bold text-dark mb-2"><?= htmlspecialchars($keg['nama_kegiatan']) ?></h5>
                                <div class="small text-muted mb-3"><i class="bi bi-geo-alt-fill text-pink me-1"></i> <?= htmlspecialchars($keg['lokasi']) ?></div>
                                <div class="p-3 rounded-4 small text-secondary mb-3" style="background:#fff8fc;border:1px solid #fce7f3;">
                                    <?= htmlspecialchars($keg['keterangan'] ?: 'Pelayanan rutin bagi balita, ibu hamil, dan lansia.') ?>
                                </div>
                                <div class="border-top border-pink-subtle pt-3 small text-muted d-flex justify-content-between align-items-center">
                                    <span><i class="bi bi-calendar-event me-1 text-pink"></i> <strong><?= tgl_indo($keg['tanggal_kegiatan']) ?></strong></span>
                                    <span class="fw-semibold text-dark"><i class="bi bi-person-badge me-1"></i> <?= htmlspecialchars($keg['nama_petugas']) ?></span>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- Edukasi Keluarga -->
    <section class="py-5" id="edukasi">
        <div class="container">
            <div class="text-center mb-4">
                <span class="badge bg-pink-subtle text-pink border border-pink-subtle px-3 py-1.5 rounded-pill fw-bold mb-2">
                    <i class="fa-solid fa-heart me-1"></i> Edukasi Keluarga
                </span>
                <h2 class="fw-extrabold text-dark mb-2">Tips Gizi &amp; Kesehatan Keluarga</h2>
            </div>

            <div class="row g-4">
                <div class="col-md-4">
                    <div class="bento-service-soft">
                        <span class="badge bg-pink-subtle text-pink px-3 py-1 rounded-pill mb-3 fw-bold">1000 HPK</span>
                        <h5 class="fw-bold text-dark mb-2">Periode Emas 1000 Hari Pertama</h5>
                        <p class="text-muted small mb-0">Masa sejak dalam kandungan hingga usia 2 tahun menentukan 80% perkembangan otak dan daya tahan tubuh anak di masa depan.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="bento-service-soft">
                        <span class="badge bg-success-subtle text-success px-3 py-1 rounded-pill mb-3 fw-bold">MPASI Seimbang</span>
                        <h5 class="fw-bold text-dark mb-2">Protein Hewani Setiap Hari</h5>
                        <p class="text-muted small mb-0">Telur, ikan lokal, hati ayam, dan susu pada menu harian anak sangat efektif mempercepat pertumbuhan tinggi badan dan mencegah stunting.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="bento-service-soft">
                        <span class="badge rounded-pill px-3 py-1 mb-3 fw-bold" style="background:#f3e8ff;color:#9333ea;">Lansia Sehat</span>
                        <h5 class="fw-bold text-dark mb-2">Cek Tensi &amp; Gula Rutin</h5>
                        <p class="text-muted small mb-0">Kontrol tekanan darah, kadar gula, serta aktivitas fisik ringan setiap bulan membantu menjaga kebugaran dan kemandirian warga lansia.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Organic Plum-Rose Wave Footer -->
    <footer class="portal-footer">
        <svg class="footer-top-wave" viewBox="0 0 1440 60" preserveAspectRatio="none">
            <path d="M0,0 L1440,0 L1440,25 C1160,65 820,-5 480,35 C240,60 90,25 0,15 Z" fill="#fff7fb"/>
        </svg>
        <div class="container pt-4 pb-4">
            <div class="row g-4 mb-4">
                <div class="col-lg-5">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="brand-icon-wrapper" style="width:42px;height:42px;">
                            <i class="fa-solid fa-heart-pulse"></i>
                        </div>
                        <h5 class="fw-bold text-white mb-0"><?= htmlspecialchars(strtoupper($cfgNamaPosyandu)) ?></h5>
                    </div>
                    <p class="small mb-0" style="color:rgba(248,231,242,0.75);max-width:420px;">
                        Pelayanan kesehatan berbasis masyarakat terintegrasi digital untuk pemantauan balita, ibu hamil, dan lansia secara modern dan akuntabel.
                    </p>
                </div>
                <div class="col-lg-3 col-md-6">
                    <h6 class="fw-bold text-white mb-3">Tautan Cepat</h6>
                    <ul class="list-unstyled small d-flex flex-column gap-2">
                        <li><a href="#beranda" class="text-decoration-none" style="color:rgba(248,231,242,0.78);">Beranda Utama</a></li>
                        <li><a href="#skrining" class="text-decoration-none" style="color:rgba(248,231,242,0.78);">Skrining Stunting Mandiri</a></li>
                        <li><a href="#layanan" class="text-decoration-none" style="color:rgba(248,231,242,0.78);">Daftar Pelayanan</a></li>
                        <li><a href="#jadwal" class="text-decoration-none" style="color:rgba(248,231,242,0.78);">Jadwal Posyandu</a></li>
                        <li><a href="<?= base_url('auth/login.php') ?>" class="fw-bold text-decoration-none" style="color:#f9a8d4;">Login Sistem Kader &rarr;</a></li>
                    </ul>
                </div>
                <div class="col-lg-4 col-md-6">
                    <h6 class="fw-bold text-white mb-3">Hubungi Posyandu</h6>
                    <div class="small mb-2" style="color:rgba(248,231,242,0.8);"><i class="bi bi-geo-alt-fill me-2" style="color:#f472b6;"></i> <?= htmlspecialchars($cfgAlamat) ?></div>
                    <div class="small mb-2" style="color:rgba(248,231,242,0.8);"><i class="bi bi-whatsapp me-2" style="color:#f472b6;"></i> WhatsApp Bidan: <?= htmlspecialchars($cfgNoWa) ?></div>
                    <div class="small" style="color:rgba(248,231,242,0.8);"><i class="bi bi-clock-fill me-2" style="color:#f472b6;"></i> Pelayanan: <?= htmlspecialchars($cfgJadwalRutin) ?></div>
                </div>
            </div>
            <div class="border-top pt-3 text-center small" style="border-color:rgba(255,255,255,0.14) !important; color:rgba(248,231,242,0.65);">
                &copy; <?= date('Y') ?> <strong class="text-white"><?= htmlspecialchars($cfgNamaPosyandu) ?></strong>. Sistem Informasi Posyandu Digital.
            </div>
        </div>
    </footer>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
    <script src="<?= base_url('assets/js/modern-ui.js?v=7.2') ?>"></script>

    <script>
        if (typeof AOS !== 'undefined') {
            AOS.init({ duration: 650, once: true, easing: 'ease-out-cubic' });
        }

        document.querySelectorAll('#navbarPortal .nav-link').forEach(function (link) {
            link.addEventListener('click', function () {
                const navCollapse = document.getElementById('navbarPortal');
                if (navCollapse && navCollapse.classList.contains('show')) {
                    bootstrap.Collapse.getOrCreateInstance(navCollapse).hide();
                }
            });
        });

        ['calc_usia', 'calc_bb', 'calc_tb'].forEach(function (id) {
            const el = document.getElementById(id);
            if (el) el.addEventListener('input', function () { this.classList.remove('input-invalid-glow'); });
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

            const invalidFields = [];
            [usiaEl, bbEl, tbEl].forEach(el => el.classList.remove('input-invalid-glow'));

            if (usiaRaw === '' || isNaN(usia) || usia < 0 || usia > 60) invalidFields.push({ el: usiaEl, label: 'Usia (0–60 bulan)' });
            if (bbRaw === '' || isNaN(bb) || bb <= 0) invalidFields.push({ el: bbEl, label: 'Berat Badan (kg)' });
            if (tbRaw === '' || isNaN(tb) || tb <= 0) invalidFields.push({ el: tbEl, label: 'Tinggi Badan (cm)' });

            if (invalidFields.length > 0) {
                invalidFields.forEach(item => { void item.el.offsetWidth; item.el.classList.add('input-invalid-glow'); });
                invalidFields[0].el.focus();
                ModernUI.toast({
                    type: 'warning',
                    title: 'Data Belum Lengkap',
                    message: 'Harap lengkapi ' + invalidFields.map(i => `<strong>${i.label}</strong>`).join(', ') + ' terlebih dahulu.',
                    duration: 4200
                });
                return;
            }

            let tbStandar, bbStandar;
            if (usia <= 6)       { tbStandar = 50 + (usia * 2.8);         bbStandar = 3.3 + (usia * 0.75); }
            else if (usia <= 12) { tbStandar = 67 + ((usia - 6) * 1.5);   bbStandar = 7.8 + ((usia - 6) * 0.3); }
            else if (usia <= 24) { tbStandar = 76 + ((usia - 12) * 1.0);  bbStandar = 9.6 + ((usia - 12) * 0.22); }
            else                 { tbStandar = 88 + ((usia - 24) * 0.65); bbStandar = 12.2 + ((usia - 24) * 0.17); }

            if (jk === 'P') { tbStandar -= 1.0; bbStandar -= 0.5; }
            const sdTb = (usia <= 12) ? 3.0 : 4.0;
            const sdBb = (usia <= 12) ? 1.0 : 1.5;
            const deviasiTb = (tb - tbStandar) / sdTb;
            const deviasiBb = (bb - bbStandar) / sdBb;

            let status = 'Gizi Baik (Normal)', accentBg = '#ecfdf5', accentBorder = '#a7f3d0', accentText = '#059669',
                icon = 'bi-shield-check', toastType = 'success', meterPct = 86, meterGrad = 'linear-gradient(90deg,#10b981,#34d399)',
                penjelasan = 'Selamat! Tinggi dan berat badan ananda sesuai kurva pertumbuhan normal standar Kemenkes RI. Lanjutkan gizi seimbang dan imunisasi rutin.';

            if (deviasiTb < -2.0) {
                status = 'Perhatian: Berisiko Stunting'; accentBg = '#fff1f2'; accentBorder = '#fecdd3'; accentText = '#e11d48';
                icon = 'bi-exclamation-triangle-fill'; toastType = 'danger'; meterPct = 28; meterGrad = 'linear-gradient(90deg,#f43f5e,#e11d48)';
                penjelasan = `Tinggi badan ananda (${tb} cm) berada di bawah ambang median normal untuk usia ${usia} bulan. Disarankan segera konsultasi ke Posyandu atau Puskesmas untuk pendampingan PMT tinggi protein hewani.`;
            } else if (deviasiBb < -2.0) {
                status = 'Perhatian: Gizi Kurang'; accentBg = '#fffbeb'; accentBorder = '#fde68a'; accentText = '#d97706';
                icon = 'bi-exclamation-circle-fill'; toastType = 'warning'; meterPct = 48; meterGrad = 'linear-gradient(90deg,#f59e0b,#fbbf24)';
                penjelasan = `Berat badan ananda (${bb} kg) berada di bawah garis standar normal. Disarankan meningkatkan asupan kalori & protein hewani harian.`;
            } else if (deviasiBb > 2.0) {
                status = 'Gizi Lebih / Berat Berlebih'; accentBg = '#faf5ff'; accentBorder = '#e9d5ff'; accentText = '#9333ea';
                icon = 'bi-arrow-up-circle-fill'; toastType = 'info'; meterPct = 94; meterGrad = 'linear-gradient(90deg,#a855f7,#ec4899)';
                penjelasan = 'Berat badan ananda berada di atas kurva median. Seimbangkan asupan nutrisi dan kurangi minuman/makanan berpemanis.';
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
                                <span class="badge bg-white text-dark border rounded-pill px-3 py-1">Usia ${usia} Bln &bull; ${bb} kg &bull; ${tb} cm</span>
                            </div>
                            <div class="my-2.5" style="height:9px;background:rgba(255,255,255,0.85);border-radius:999px;overflow:hidden;">
                                <div style="width:${meterPct}%;height:100%;background:${meterGrad};border-radius:999px;transition:width 0.7s ease;"></div>
                            </div>
                            <p class="mb-0 small text-dark">${penjelasan}</p>
                        </div>
                    </div>
                </div>
            `;

            ModernUI.toast({
                type: toastType,
                title: 'Hasil Skrining Selesai',
                message: `Status pertumbuhan ananda: <strong>${status}</strong>.`,
                duration: 4200
            });
            resultBox.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        }
    </script>
</body>
</html>
