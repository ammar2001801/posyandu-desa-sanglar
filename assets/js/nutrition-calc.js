/**
 * SISTEM INFORMASI POSYANDU DIGITAL (SIPOSYANDU)
 * Realtime Nutrition & Stunting Calculator Assistant (Kemenkes & WHO Standards)
 */

function hitungStatusGiziOtomatis() {
    const usiaInput = document.getElementById('usia_bulan');
    const bbInput = document.getElementById('berat_badan');
    const tbInput = document.getElementById('tinggi_badan');
    const jkInput = document.getElementById('jenis_kelamin');
    const selectStatus = document.getElementById('status_gizi');
    const previewBox = document.getElementById('statusGiziPreview');

    if (!usiaInput || !bbInput || !tbInput || !selectStatus) return;

    const usia = parseFloat(usiaInput.value) || 0;
    const bb = parseFloat(bbInput.value) || 0;
    const tb = parseFloat(tbInput.value) || 0;
    const jk = jkInput ? jkInput.value : 'L';

    if (usia < 0 || bb <= 0 || tb <= 0) {
        if (previewBox) {
            previewBox.innerHTML = '<span class="text-muted"><i class="bi bi-info-circle me-1"></i> Masukkan Usia, BB, dan TB untuk analisis otomatis status gizi.</span>';
        }
        return;
    }

    // Perhitungan Standar Median WHO / Kemenkes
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
    let badgeClass = 'bg-success text-white';
    let icon = 'bi-check-circle-fill';
    let rekomendasi = 'Pertumbuhan anak dalam batas normal. Lanjutkan asupan nutrisi seimbang dan pemantauan berkala.';

    if (deviasiTb < -2.0) {
        status = 'Berisiko Stunting';
        badgeClass = 'bg-danger text-white';
        icon = 'bi-exclamation-triangle-fill';
        rekomendasi = `Tinggi badan anak (${tb} cm) berada di bawah standar median (-2 SD). Perlu intervensi makanan tinggi protein hewani (telur, ikan, daging) dan pendampingan kader.`;
    } else if (deviasiBb < -3.0) {
        status = 'Gizi Buruk';
        badgeClass = 'bg-dark text-white';
        icon = 'bi-x-octagon-fill';
        rekomendasi = `Berat badan sangat rendah (${bb} kg). Segera rujuk ke Puskesmas untuk penanganan medis gizi buruk.`;
    } else if (deviasiBb < -2.0) {
        status = 'Gizi Kurang';
        badgeClass = 'bg-warning text-dark';
        icon = 'bi-exclamation-circle-fill';
        rekomendasi = `Berat badan kurang (${bb} kg). Berikan makanan tambahan (PMT) pemulihan kaya kalori.`;
    } else if (deviasiBb > 2.0) {
        status = 'Obesitas';
        badgeClass = 'bg-danger text-white';
        icon = 'bi-heart-pulse-fill';
        rekomendasi = 'Berat badan melebihi batas ideal. Batasi minuman/makanan manis dan optimalkan aktivitas bermain fisik.';
    } else if (deviasiBb > 1.3) {
        status = 'Gizi Lebih';
        badgeClass = 'bg-info text-dark';
        icon = 'bi-arrow-up-circle-fill';
        rekomendasi = 'Berat badan di atas rata-rata normal. Pantau pola makan dan camilan anak.';
    }

    // Set nilai select secara otomatis
    for (let i = 0; i < selectStatus.options.length; i++) {
        if (selectStatus.options[i].value === status) {
            selectStatus.selectedIndex = i;
            break;
        }
    }

    if (previewBox) {
        previewBox.innerHTML = `
            <div class="alert alert-light border d-flex align-items-center gap-3 p-3 rounded-3 shadow-sm mb-0">
                <span class="badge ${badgeClass} p-2 rounded-circle fs-5">
                    <i class="bi ${icon}"></i>
                </span>
                <div>
                    <div class="fw-bold fs-6">Hasil Analisis Otomatis: <span class="text-primary">${status}</span></div>
                    <div class="small text-muted">${rekomendasi}</div>
                </div>
            </div>
        `;
    }
}

// Pasang event listener saat DOM siap
document.addEventListener('DOMContentLoaded', function () {
    const inputs = ['usia_bulan', 'berat_badan', 'tinggi_badan', 'jenis_kelamin'];
    inputs.forEach(id => {
        const el = document.getElementById(id);
        if (el) {
            el.addEventListener('input', hitungStatusGiziOtomatis);
            el.addEventListener('change', hitungStatusGiziOtomatis);
        }
    });
});
