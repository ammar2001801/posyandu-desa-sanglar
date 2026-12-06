<?php
/**
 * SISTEM INFORMASI POSYANDU DIGITAL
 * File: modules/laporan/export-excel.php
 * Export Laporan Langsung ke Format Microsoft Excel (.xls)
 */
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/functions.php';

require_login();
$db = get_db();
ensure_lansia_tables($db);

// Parameter
$jenis_laporan = clean($_GET['jenis'] ?? 'pemeriksaan');
$tgl_mulai     = clean($_GET['tgl_mulai'] ?? date('Y-m-01'));
$tgl_selesai   = clean($_GET['tgl_selesai'] ?? date('Y-m-d'));
$filter_extra  = clean($_GET['filter_extra'] ?? '');

$filename = "Laporan_Posyandu_" . $jenis_laporan . "_" . date('Ymd_His') . ".xls";

// Set Headers untuk file download Excel
header("Content-Type: application/vnd.ms-excel; charset=utf-8");
header("Content-Disposition: attachment; filename=\"{$filename}\"");
header("Pragma: no-cache");
header("Expires: 0");

$reportData = [];
$reportTitle = '';

if ($jenis_laporan === 'pemeriksaan') {
    $reportTitle = 'LAPORAN PEMERIKSAAN & PERTUMBUHAN BALITA';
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
    $reportTitle = 'LAPORAN DATA & PEMANTAUAN IBU HAMIL';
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
    $reportTitle = 'LAPORAN REKAPITULASI IMUNISASI BALITA';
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
    $reportTitle = 'LAPORAN PELAKSANAAN KEGIATAN POSYANDU';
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
    $reportTitle = 'LAPORAN DATA & PEMANTAUAN POSYANDU LANSIA';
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
<html>
<head>
    <meta charset="utf-8">
</head>
<body>
    <table border="0">
        <tr>
            <th colspan="10" style="font-size: 14pt; font-weight: bold; text-align: center;"><?= htmlspecialchars(strtoupper(get_setting('nama_posyandu', 'POSYANDU DESA SANGLAR'))) ?></th>
        </tr>
        <tr>
            <th colspan="10" style="font-size: 12pt; font-weight: bold; text-align: center;"><?= $reportTitle ?></th>
        </tr>
        <tr>
            <td colspan="10" style="text-align: center;">
                <?php if (!in_array($jenis_laporan, ['ibu_hamil', 'lansia'])): ?>
                    Periode: <?= $tgl_mulai ?> s/d <?= $tgl_selesai ?>
                <?php else: ?>
                    Kondisi: <?= !empty($filter_extra) ? htmlspecialchars($filter_extra) : 'Semua Kondisi' ?>
                <?php endif; ?>
            </td>
        </tr>
        <tr><td colspan="10"></td></tr>
    </table>

    <table border="1" cellpadding="5" cellspacing="0">
        <?php if ($jenis_laporan === 'pemeriksaan'): ?>
            <thead>
                <tr style="background-color: #fce7f3; font-weight: bold;">
                    <th>No</th>
                    <th>Tanggal Periksa</th>
                    <th>Nama Balita</th>
                    <th>NIK Balita</th>
                    <th>Jenis Kelamin</th>
                    <th>Nama Ibu</th>
                    <th>Usia (Bulan)</th>
                    <th>Berat Badan (kg)</th>
                    <th>Tinggi Badan (cm)</th>
                    <th>LK (cm)</th>
                    <th>LiLA (cm)</th>
                    <th>Status Gizi</th>
                    <th>ASI Eksklusif</th>
                    <th>Vitamin A</th>
                    <th>Obat Cacing</th>
                    <th>Kader Pemeriksa</th>
                    <th>Catatan</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = 1; foreach ($reportData as $r): ?>
                    <tr>
                        <td align="center"><?= $no++ ?></td>
                        <td align="center"><?= $r['tanggal_pemeriksaan'] ?></td>
                        <td><?= htmlspecialchars($r['nama_balita']) ?></td>
                        <td style="mso-number-format:'\@';"><?= htmlspecialchars(mask_nik($r['nik_balita'])) ?></td>
                        <td align="center"><?= ($r['jenis_kelamin'] === 'L') ? 'Laki-laki' : 'Perempuan' ?></td>
                        <td><?= htmlspecialchars($r['nama_ibu']) ?></td>
                        <td align="center"><?= $r['usia_bulan'] ?></td>
                        <td align="center"><?= $r['berat_badan'] ?></td>
                        <td align="center"><?= $r['tinggi_badan'] ?></td>
                        <td align="center"><?= $r['lingkar_kepala'] ?: '-' ?></td>
                        <td align="center"><?= $r['lingkar_lengan'] ?: '-' ?></td>
                        <td><?= htmlspecialchars($r['status_gizi']) ?></td>
                        <td align="center"><?= $r['asi_eksklusif'] ?></td>
                        <td align="center"><?= $r['vitamin_a'] ?></td>
                        <td align="center"><?= $r['obat_cacing'] ?></td>
                        <td><?= htmlspecialchars($r['nama_kader'] ?? '-') ?></td>
                        <td><?= htmlspecialchars($r['catatan'] ?: '-') ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>

        <?php elseif ($jenis_laporan === 'ibu_hamil'): ?>
            <thead>
                <tr style="background-color: #fce7f3; font-weight: bold;">
                    <th>No</th>
                    <th>Nama Ibu</th>
                    <th>NIK Ibu</th>
                    <th>Nama Suami</th>
                    <th>Tanggal Lahir</th>
                    <th>Usia Kehamilan (Minggu)</th>
                    <th>Hari Perkiraan Lahir (HPL)</th>
                    <th>No. Telepon</th>
                    <th>Golongan Darah</th>
                    <th>Tinggi Badan (cm)</th>
                    <th>Status Kehamilan</th>
                    <th>Alamat</th>
                    <th>Catatan Medis</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = 1; foreach ($reportData as $r): ?>
                    <tr>
                        <td align="center"><?= $no++ ?></td>
                        <td><?= htmlspecialchars($r['nama_ibu']) ?></td>
                        <td style="mso-number-format:'\@';"><?= htmlspecialchars(mask_nik($r['nik'])) ?></td>
                        <td><?= htmlspecialchars($r['nama_suami'] ?: '-') ?></td>
                        <td align="center"><?= $r['tanggal_lahir'] ?></td>
                        <td align="center"><?= $r['usia_kehamilan'] ?></td>
                        <td align="center"><?= $r['hpl'] ?></td>
                        <td style="mso-number-format:'\@';"><?= $r['no_telp'] ?></td>
                        <td align="center"><?= $r['golongan_darah'] ?></td>
                        <td align="center"><?= $r['tinggi_badan'] ?></td>
                        <td><?= htmlspecialchars($r['status_kehamilan']) ?></td>
                        <td><?= htmlspecialchars($r['alamat']) ?></td>
                        <td><?= htmlspecialchars($r['catatan_kesehatan'] ?: '-') ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>

        <?php elseif ($jenis_laporan === 'imunisasi'): ?>
            <thead>
                <tr style="background-color: #fce7f3; font-weight: bold;">
                    <th>No</th>
                    <th>Tanggal Pemberian</th>
                    <th>Nama Balita</th>
                    <th>NIK Balita</th>
                    <th>Jenis Kelamin</th>
                    <th>Nama Ibu</th>
                    <th>Jenis Imunisasi</th>
                    <th>Dosis</th>
                    <th>Petugas Pelaksana</th>
                    <th>Jadwal Berikutnya</th>
                    <th>Status Imunisasi</th>
                    <th>Keterangan</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = 1; foreach ($reportData as $r): ?>
                    <tr>
                        <td align="center"><?= $no++ ?></td>
                        <td align="center"><?= $r['tanggal_pemberian'] ?></td>
                        <td><?= htmlspecialchars($r['nama_balita']) ?></td>
                        <td style="mso-number-format:'\@';"><?= htmlspecialchars(mask_nik($r['nik_balita'])) ?></td>
                        <td align="center"><?= ($r['jenis_kelamin'] === 'L') ? 'Laki-laki' : 'Perempuan' ?></td>
                        <td><?= htmlspecialchars($r['nama_ibu']) ?></td>
                        <td><?= htmlspecialchars($r['jenis_imunisasi']) ?></td>
                        <td align="center"><?= htmlspecialchars($r['dosis']) ?></td>
                        <td><?= htmlspecialchars($r['nama_petugas']) ?></td>
                        <td align="center"><?= $r['jadwal_berikutnya'] ?: '-' ?></td>
                        <td align="center"><?= htmlspecialchars($r['status_imunisasi']) ?></td>
                        <td><?= htmlspecialchars($r['keterangan'] ?: '-') ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>

        <?php elseif ($jenis_laporan === 'kegiatan'): ?>
            <thead>
                <tr style="background-color: #fce7f3; font-weight: bold;">
                    <th>No</th>
                    <th>Tanggal Kegiatan</th>
                    <th>Nama Kegiatan</th>
                    <th>Waktu Mulai</th>
                    <th>Waktu Selesai</th>
                    <th>Lokasi</th>
                    <th>Penanggung Jawab</th>
                    <th>Target Peserta</th>
                    <th>Status Kegiatan</th>
                    <th>Keterangan</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = 1; foreach ($reportData as $r): ?>
                    <tr>
                        <td align="center"><?= $no++ ?></td>
                        <td align="center"><?= $r['tanggal_kegiatan'] ?></td>
                        <td><?= htmlspecialchars($r['nama_kegiatan']) ?></td>
                        <td align="center"><?= $r['waktu_mulai'] ?></td>
                        <td align="center"><?= $r['waktu_selesai'] ?></td>
                        <td><?= htmlspecialchars($r['lokasi']) ?></td>
                        <td><?= htmlspecialchars($r['nama_petugas']) ?></td>
                        <td><?= htmlspecialchars($r['target_peserta']) ?></td>
                        <td align="center"><?= htmlspecialchars($r['status_kegiatan']) ?></td>
                        <td><?= htmlspecialchars($r['keterangan'] ?: '-') ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>

        <?php elseif ($jenis_laporan === 'lansia'): ?>
            <thead>
                <tr style="background-color: #fce7f3; font-weight: bold;">
                    <th>No</th>
                    <th>Nama Lansia</th>
                    <th>NIK (Privasi)</th>
                    <th>Jenis Kelamin</th>
                    <th>Tanggal Lahir</th>
                    <th>Keluarga / Pendamping</th>
                    <th>No. Telepon</th>
                    <th>Gol. Darah</th>
                    <th>Riwayat Penyakit</th>
                    <th>Tensi Terakhir</th>
                    <th>Gula Darah Terakhir</th>
                    <th>Status Kesehatan</th>
                    <th>Total Kunjungan</th>
                    <th>Alamat</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = 1; foreach ($reportData as $r): ?>
                    <tr>
                        <td align="center"><?= $no++ ?></td>
                        <td><?= htmlspecialchars($r['nama_lansia']) ?></td>
                        <td style="mso-number-format:'\@';"><?= htmlspecialchars(mask_nik($r['nik'])) ?></td>
                        <td align="center"><?= ($r['jenis_kelamin'] === 'L') ? 'Laki-laki' : 'Perempuan' ?></td>
                        <td align="center"><?= $r['tanggal_lahir'] ?></td>
                        <td><?= htmlspecialchars($r['nama_keluarga'] ?: '-') ?></td>
                        <td style="mso-number-format:'\@';"><?= htmlspecialchars($r['no_telp'] ?: '-') ?></td>
                        <td align="center"><?= htmlspecialchars($r['golongan_darah'] ?: '-') ?></td>
                        <td><?= htmlspecialchars($r['riwayat_penyakit'] ?: '-') ?></td>
                        <td align="center"><?= htmlspecialchars($r['tensi_terakhir'] ?: '-') ?></td>
                        <td align="center"><?= $r['gula_terakhir'] ? (int)$r['gula_terakhir'] . ' mg/dL' : '-' ?></td>
                        <td><?= htmlspecialchars($r['status_terakhir'] ?: 'Belum diperiksa') ?></td>
                        <td align="center"><?= (int)$r['total_kunjungan'] ?></td>
                        <td><?= htmlspecialchars($r['alamat']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        <?php endif; ?>
    </table>
</body>
</html>
