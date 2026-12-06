<?php
/**
 * SISTEM INFORMASI POSYANDU DIGITAL
 * File: modules/laporan/cetak.php
 * Halaman Cetak Resmi / Cetak ke PDF
 */
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/functions.php';

require_login();
$user = current_user();
$db = get_db();
ensure_lansia_tables($db);

// Parameter
$jenis_laporan = clean($_GET['jenis'] ?? 'pemeriksaan');
$tgl_mulai     = clean($_GET['tgl_mulai'] ?? date('Y-m-01'));
$tgl_selesai   = clean($_GET['tgl_selesai'] ?? date('Y-m-d'));
$filter_extra  = clean($_GET['filter_extra'] ?? '');

$reportData = [];
$reportTitle = '';

if ($jenis_laporan === 'pemeriksaan') {
    $reportTitle = 'LAPORAN HASIL PEMERIKSAAN & TUMBUH KEMBANG BALITA';
    $sql = "
        SELECT pb.*, b.nama_balita, b.nik as nik_balita, b.jenis_kelamin, b.nama_ibu, k.nama_kader
        FROM pemeriksaan_balita pb
        JOIN balita b ON pb.balita_id = b.id
        LEFT JOIN kader k ON pb.kader_id = k.id
        WHERE pb.tanggal_pemeriksaan BETWEEN :mulai AND :selesai
    ";
    $params = [':mulai' => $tgl_mulai, ':selesai' => $tgl_selesai];
    if (!empty($filter_extra)) {
        $sql .= " AND pb.status_gizi = :extra";
        $params[':extra'] = $filter_extra;
    }
    $sql .= " ORDER BY pb.tanggal_pemeriksaan ASC";
    $stmt = $db->prepare($sql);
    $stmt->execute($params);
    $reportData = $stmt->fetchAll();

} elseif ($jenis_laporan === 'ibu_hamil') {
    $reportTitle = 'LAPORAN PEMANTAUAN KESEHATAN IBU HAMIL & DETEKSI RISIKO';
    $sql = "SELECT * FROM ibu_hamil WHERE 1=1";
    $params = [];
    if (!empty($filter_extra)) {
        $sql .= " AND status_kehamilan = :extra";
        $params[':extra'] = $filter_extra;
    }
    $sql .= " ORDER BY hpl ASC";
    $stmt = $db->prepare($sql);
    $stmt->execute($params);
    $reportData = $stmt->fetchAll();

} elseif ($jenis_laporan === 'imunisasi') {
    $reportTitle = 'LAPORAN REKAPITULASI CAKUPAN IMUNISASI BALITA';
    $sql = "
        SELECT i.*, b.nama_balita, b.nik as nik_balita, b.jenis_kelamin, b.nama_ibu
        FROM imunisasi i
        JOIN balita b ON i.balita_id = b.id
        WHERE i.tanggal_pemberian BETWEEN :mulai AND :selesai
    ";
    $params = [':mulai' => $tgl_mulai, ':selesai' => $tgl_selesai];
    if (!empty($filter_extra)) {
        $sql .= " AND i.jenis_imunisasi LIKE :extra";
        $params[':extra'] = "%{$filter_extra}%";
    }
    $sql .= " ORDER BY i.tanggal_pemberian ASC";
    $stmt = $db->prepare($sql);
    $stmt->execute($params);
    $reportData = $stmt->fetchAll();

} elseif ($jenis_laporan === 'kegiatan') {
    $reportTitle = 'LAPORAN PELAKSANAAN AGENDA KEGIATAN POSYANDU';
    $sql = "SELECT * FROM kegiatan_posyandu WHERE tanggal_kegiatan BETWEEN :mulai AND :selesai";
    $params = [':mulai' => $tgl_mulai, ':selesai' => $tgl_selesai];
    if (!empty($filter_extra)) {
        $sql .= " AND status_kegiatan = :extra";
        $params[':extra'] = $filter_extra;
    }
    $sql .= " ORDER BY tanggal_kegiatan ASC";
    $stmt = $db->prepare($sql);
    $stmt->execute($params);
    $reportData = $stmt->fetchAll();

} elseif ($jenis_laporan === 'lansia') {
    $reportTitle = 'LAPORAN PELAYANAN & PEMANTAUAN KESEHATAN POSYANDU LANSIA';
    $sql = "
        SELECT l.*,
            (SELECT COUNT(*) FROM pemeriksaan_lansia pl WHERE pl.lansia_id = l.id) as total_kunjungan,
            (SELECT pl.tekanan_darah FROM pemeriksaan_lansia pl WHERE pl.lansia_id = l.id ORDER BY pl.tanggal_pemeriksaan DESC, pl.id DESC LIMIT 1) as tensi_terakhir,
            (SELECT pl.gula_darah FROM pemeriksaan_lansia pl WHERE pl.lansia_id = l.id ORDER BY pl.tanggal_pemeriksaan DESC, pl.id DESC LIMIT 1) as gula_terakhir,
            (SELECT pl.status_kesehatan FROM pemeriksaan_lansia pl WHERE pl.lansia_id = l.id ORDER BY pl.tanggal_pemeriksaan DESC, pl.id DESC LIMIT 1) as status_terakhir
        FROM lansia l
        WHERE l.status_aktif = 1
        ORDER BY l.nama_lansia ASC
    ";
    $reportData = $db->query($sql)->fetchAll();
    if (!empty($filter_extra)) {
        $reportData = array_values(array_filter($reportData, fn($r) => ($r['status_terakhir'] ?? '') === $filter_extra));
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($reportTitle) ?> - Posyandu Digital</title>
    <style>
        body {
            font-family: 'Times New Roman', Times, serif;
            font-size: 11pt;
            color: #000;
            margin: 20px;
            background: #fff;
        }
        .no-print-bar {
            background: #f1f5f9;
            padding: 12px 20px;
            margin-bottom: 25px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border: 1px solid #cbd5e1;
            font-family: Arial, sans-serif;
            font-size: 10pt;
        }
        .btn {
            padding: 8px 16px;
            border-radius: 6px;
            border: none;
            cursor: pointer;
            font-weight: bold;
            font-size: 9.5pt;
        }
        .btn-print { background: #ec4899; color: #fff; }
        .btn-back { background: #e2e8f0; color: #334155; text-decoration: none; display: inline-block; }
        
        /* Kop Surat */
        .kop-surat {
            text-align: center;
            border-bottom: 3px double #000;
            padding-bottom: 10px;
            margin-bottom: 18px;
        }
        .kop-surat h3 {
            margin: 0;
            font-size: 15pt;
            letter-spacing: 0.5px;
        }
        .kop-surat h4 {
            margin: 3px 0;
            font-size: 12pt;
        }
        .kop-surat p {
            margin: 2px 0;
            font-size: 9.5pt;
            font-style: italic;
        }

        .judul-laporan {
            text-align: center;
            margin-bottom: 20px;
        }
        .judul-laporan h4 {
            margin: 0 0 5px 0;
            text-transform: uppercase;
            font-size: 12pt;
            text-decoration: underline;
        }
        .judul-laporan .periode {
            font-size: 10pt;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }
        th, td {
            border: 1px solid #333;
            padding: 6px 8px;
            font-size: 9pt;
        }
        th {
            background-color: #f2f2f2;
            text-align: center;
            font-weight: bold;
        }
        .text-center { text-align: center; }
        .text-right { text-align: right; }

        /* Tanda Tangan */
        .signature-container {
            display: flex;
            justify-content: space-between;
            margin-top: 30px;
            page-break-inside: avoid;
        }
        .signature-box {
            width: 250px;
            text-align: center;
            font-size: 10pt;
        }
        .signature-space {
            height: 65px;
        }

        @media print {
            .no-print-bar {
                display: none !important;
            }
            body {
                margin: 0;
                padding: 10mm;
            }
        }
    </style>
</head>
<body>

    <!-- Bar Aksi Layar -->
    <div class="no-print-bar">
        <div>
            <strong>Pratinjau Cetak / Export PDF Dokumen Resmi Posyandu</strong>
            <span style="color: #64748b; margin-left: 10px;">(Pilih printer "Save as PDF" di dialog browser untuk mengunduh PDF)</span>
        </div>
        <div>
            <a href="javascript:history.back()" class="btn btn-back">Kembali</a>
            <button onclick="window.print()" class="btn btn-print">Cetak Sekarang (Print / PDF)</button>
        </div>
    </div>

    <!-- Kop Surat Posyandu -->
    <?php
        $cfgPosyandu  = get_setting('nama_posyandu', 'Posyandu Desa Sanglar');
        $cfgDesa      = get_setting('nama_desa', 'Desa Sanglar');
        $cfgKec       = get_setting('kecamatan', '');
        $cfgKab       = get_setting('kabupaten', '');
        $cfgAlamat    = get_setting('alamat', 'Balai Posyandu Desa Sanglar');
        $cfgWa        = get_setting('no_wa', '0812-8912-3456');
        $cfgKetua     = get_setting('nama_ketua', 'Ratna Dewi Kusuma');
        $cfgNipKetua  = get_setting('nip_ketua', '3201014207900002');
        $kopAtasParts = array_filter([$cfgKab, $cfgKec, $cfgDesa]);
        $kopAtas      = 'PEMERINTAH ' . strtoupper(implode(' • ', $kopAtasParts));
    ?>
    <div class="kop-surat">
        <h3><?= htmlspecialchars($kopAtas) ?></h3>
        <h4>POS PELAYANAN TERPADU (<?= htmlspecialchars(strtoupper($cfgPosyandu)) ?>)</h4>
        <p>Alamat: <?= htmlspecialchars($cfgAlamat) ?> | Kontak: <?= htmlspecialchars($cfgWa) ?></p>
    </div>

    <!-- Judul Dokumen -->
    <div class="judul-laporan">
        <h4><?= htmlspecialchars($reportTitle) ?></h4>
        <div class="periode">
            <?php if (!in_array($jenis_laporan, ['ibu_hamil', 'lansia'])): ?>
                Periode: <?= tgl_indo($tgl_mulai) ?> s/d <?= tgl_indo($tgl_selesai) ?>
            <?php elseif ($jenis_laporan === 'ibu_hamil'): ?>
                Status Kehamilan: <?= !empty($filter_extra) ? htmlspecialchars($filter_extra) : 'Semua Kondisi' ?>
            <?php else: ?>
                Status Kesehatan Lansia: <?= !empty($filter_extra) ? htmlspecialchars($filter_extra) : 'Semua Kondisi' ?>
            <?php endif; ?>
        </div>
    </div>

    <!-- Konten Tabel -->
    <?php if ($jenis_laporan === 'pemeriksaan'): ?>
        <table>
            <thead>
                <tr>
                    <th style="width: 25px;">No</th>
                    <th>Tgl Periksa</th>
                    <th>Nama Balita</th>
                    <th>JK</th>
                    <th>Nama Ibu</th>
                    <th>Usia</th>
                    <th>BB (kg)</th>
                    <th>TB (cm)</th>
                    <th>LK (cm)</th>
                    <th>LiLA (cm)</th>
                    <th>Status Gizi</th>
                    <th>Vit A / Obat</th>
                    <th>Petugas</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($reportData)): ?>
                    <tr><td colspan="13" class="text-center">Tidak ada data untuk periode ini.</td></tr>
                <?php else: ?>
                    <?php $no = 1; foreach ($reportData as $r): ?>
                        <tr>
                            <td class="text-center"><?= $no++ ?></td>
                            <td class="text-center"><?= date('d/m/Y', strtotime($r['tanggal_pemeriksaan'])) ?></td>
                            <td><strong><?= htmlspecialchars($r['nama_balita']) ?></strong></td>
                            <td class="text-center"><?= $r['jenis_kelamin'] ?></td>
                            <td><?= htmlspecialchars($r['nama_ibu']) ?></td>
                            <td class="text-center"><?= $r['usia_bulan'] ?> bln</td>
                            <td class="text-center"><?= $r['berat_badan'] ?></td>
                            <td class="text-center"><?= $r['tinggi_badan'] ?></td>
                            <td class="text-center"><?= $r['lingkar_kepala'] ?: '-' ?></td>
                            <td class="text-center"><?= $r['lingkar_lengan'] ?: '-' ?></td>
                            <td><?= htmlspecialchars($r['status_gizi']) ?></td>
                            <td class="text-center"><?= ($r['vitamin_a'] === 'Ya' ? 'Vit A ' : '') . ($r['obat_cacing'] === 'Ya' ? 'Obat' : '') ?: '-' ?></td>
                            <td><?= htmlspecialchars($r['nama_kader'] ?? '-') ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>

    <?php elseif ($jenis_laporan === 'ibu_hamil'): ?>
        <table>
            <thead>
                <tr>
                    <th style="width: 25px;">No</th>
                    <th>Nama Ibu</th>
                    <th>NIK</th>
                    <th>Nama Suami</th>
                    <th>Usia Hamil</th>
                    <th>HPL</th>
                    <th>Telepon</th>
                    <th>Alamat</th>
                    <th>Status Kehamilan</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($reportData)): ?>
                    <tr><td colspan="9" class="text-center">Tidak ada data ibu hamil.</td></tr>
                <?php else: ?>
                    <?php $no = 1; foreach ($reportData as $r): ?>
                        <tr>
                            <td class="text-center"><?= $no++ ?></td>
                            <td><strong><?= htmlspecialchars($r['nama_ibu']) ?></strong></td>
                            <td style="color:#64748b;"><?= htmlspecialchars(mask_nik($r['nik'])) ?></td>
                            <td><?= htmlspecialchars($r['nama_suami'] ?: '-') ?></td>
                            <td class="text-center"><?= $r['usia_kehamilan'] ?> Minggu</td>
                            <td class="text-center"><?= tgl_indo($r['hpl']) ?></td>
                            <td><?= htmlspecialchars($r['no_telp']) ?></td>
                            <td><?= htmlspecialchars($r['alamat']) ?></td>
                            <td><?= htmlspecialchars($r['status_kehamilan']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>

    <?php elseif ($jenis_laporan === 'imunisasi'): ?>
        <table>
            <thead>
                <tr>
                    <th style="width: 25px;">No</th>
                    <th>Tgl Pemberian</th>
                    <th>Nama Balita</th>
                    <th>JK</th>
                    <th>Nama Ibu</th>
                    <th>Jenis Vaksin</th>
                    <th>Dosis</th>
                    <th>Petugas / Bidan</th>
                    <th>Jadwal Selanjutnya</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($reportData)): ?>
                    <tr><td colspan="10" class="text-center">Tidak ada catatan imunisasi.</td></tr>
                <?php else: ?>
                    <?php $no = 1; foreach ($reportData as $r): ?>
                        <tr>
                            <td class="text-center"><?= $no++ ?></td>
                            <td class="text-center"><?= tgl_indo($r['tanggal_pemberian']) ?></td>
                            <td><strong><?= htmlspecialchars($r['nama_balita']) ?></strong></td>
                            <td class="text-center"><?= $r['jenis_kelamin'] ?></td>
                            <td><?= htmlspecialchars($r['nama_ibu']) ?></td>
                            <td><?= htmlspecialchars($r['jenis_imunisasi']) ?></td>
                            <td class="text-center"><?= htmlspecialchars($r['dosis']) ?></td>
                            <td><?= htmlspecialchars($r['nama_petugas']) ?></td>
                            <td class="text-center"><?= $r['jadwal_berikutnya'] ? tgl_indo($r['jadwal_berikutnya']) : '-' ?></td>
                            <td class="text-center"><?= htmlspecialchars($r['status_imunisasi']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>

    <?php elseif ($jenis_laporan === 'kegiatan'): ?>
        <table>
            <thead>
                <tr>
                    <th style="width: 25px;">No</th>
                    <th>Tanggal</th>
                    <th>Nama Kegiatan</th>
                    <th>Waktu</th>
                    <th>Lokasi</th>
                    <th>Penanggung Jawab</th>
                    <th>Target Peserta</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($reportData)): ?>
                    <tr><td colspan="8" class="text-center">Tidak ada kegiatan.</td></tr>
                <?php else: ?>
                    <?php $no = 1; foreach ($reportData as $r): ?>
                        <tr>
                            <td class="text-center"><?= $no++ ?></td>
                            <td class="text-center"><?= tgl_indo($r['tanggal_kegiatan']) ?></td>
                            <td><strong><?= htmlspecialchars($r['nama_kegiatan']) ?></strong></td>
                            <td class="text-center"><?= substr($r['waktu_mulai'], 0, 5) ?> - <?= substr($r['waktu_selesai'], 0, 5) ?> WIB</td>
                            <td><?= htmlspecialchars($r['lokasi']) ?></td>
                            <td><?= htmlspecialchars($r['nama_petugas']) ?></td>
                            <td><?= htmlspecialchars($r['target_peserta']) ?></td>
                            <td class="text-center"><?= htmlspecialchars($r['status_kegiatan']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>

    <?php elseif ($jenis_laporan === 'lansia'): ?>
        <table>
            <thead>
                <tr>
                    <th style="width: 25px;">No</th>
                    <th>Nama Lansia</th>
                    <th>NIK (Privasi)</th>
                    <th>JK / Usia</th>
                    <th>Keluarga</th>
                    <th>Telepon</th>
                    <th>Tensi / Gula</th>
                    <th>Riwayat Penyakit</th>
                    <th>Status Kesehatan</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($reportData)): ?>
                    <tr><td colspan="9" class="text-center">Tidak ada data lansia terdaftar.</td></tr>
                <?php else: ?>
                    <?php $no = 1; foreach ($reportData as $r): ?>
                        <?php $umurThn = !empty($r['tanggal_lahir']) ? (new DateTime($r['tanggal_lahir']))->diff(new DateTime())->y : '-'; ?>
                        <tr>
                            <td class="text-center"><?= $no++ ?></td>
                            <td><strong><?= htmlspecialchars($r['nama_lansia']) ?></strong></td>
                            <td class="text-center" style="color:#64748b;"><?= htmlspecialchars(mask_nik($r['nik'])) ?></td>
                            <td class="text-center"><?= $r['jenis_kelamin'] ?> / <?= $umurThn ?> Thn</td>
                            <td><?= htmlspecialchars($r['nama_keluarga'] ?: '-') ?></td>
                            <td><?= htmlspecialchars($r['no_telp'] ?: '-') ?></td>
                            <td class="text-center">
                                <?= $r['tensi_terakhir'] ? htmlspecialchars($r['tensi_terakhir']) . ' mmHg' : '-' ?>
                                <?= $r['gula_terakhir'] ? ' / ' . (int)$r['gula_terakhir'] : '' ?>
                            </td>
                            <td><?= htmlspecialchars($r['riwayat_penyakit'] ?: '-') ?></td>
                            <td><?= htmlspecialchars($r['status_terakhir'] ?: 'Belum diperiksa') ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    <?php endif; ?>

    <!-- Tanda Tangan Resmi -->
    <div class="signature-container">
        <div class="signature-box">
            <div>Mengetahui,</div>
            <div style="font-weight: bold;">Ketua <?= htmlspecialchars($cfgPosyandu) ?></div>
            <div class="signature-space"></div>
            <div style="font-weight: bold; text-decoration: underline;"><?= htmlspecialchars($cfgKetua) ?></div>
            <div>NIP/NIK. <?= htmlspecialchars($cfgNipKetua) ?></div>
        </div>

        <div class="signature-box">
            <div><?= htmlspecialchars($cfgDesa) ?>, <?= tgl_indo(date('Y-m-d')) ?></div>
            <div>Petugas Pencatat Laporan,</div>
            <div class="signature-space"></div>
            <div style="font-weight: bold; text-decoration: underline;"><?= htmlspecialchars($user['nama_lengkap']) ?></div>
            <div>Jabatan: <?= ucfirst($user['role']) ?> Posyandu</div>
        </div>
    </div>

</body>
</html>
