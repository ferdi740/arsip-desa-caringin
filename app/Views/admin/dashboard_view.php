<?= $this->extend('layout/template_admin'); ?>

<?= $this->section('content'); ?>

<div class="row fade-in">

    <!-- Statistics Cards -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card stat-card border-left-primary h-100">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                            Total Arsip</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $totalArsip; ?></div>
                        <div class="mt-2">
                            <span class="text-success text-sm">
                                <i class="bi bi-arrow-up me-1"></i>5.2%
                            </span>
                            <span class="text-muted text-sm">dari bulan lalu</span>
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="bi bi-file-earmark-zip-fill fs-2 text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card stat-card border-left-success h-100">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                            Arsip Masuk</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $totalArsipMasuk; ?></div>
                        <div class="mt-2">
                            <span class="text-success text-sm">
                                <i class="bi bi-arrow-up me-1"></i>12.4%
                            </span>
                            <span class="text-muted text-sm">dari bulan lalu</span>
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="bi bi-folder-symlink-fill fs-2 text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card stat-card border-left-info h-100">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                            Arsip Keluar</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $totalArsipKeluar; ?></div>
                        <div class="mt-2">
                            <span class="text-success text-sm">
                                <i class="bi bi-arrow-up me-1"></i>3.8%
                            </span>
                            <span class="text-muted text-sm">dari bulan lalu</span>
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="bi bi-folder-check fs-2 text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card stat-card border-left-warning h-100">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                            Kategori Aktif</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $totalBagian; ?></div>
                        <div class="mt-2">
                            <span class="text-success text-sm">
                                <i class="bi bi-plus-circle me-1"></i>2 baru
                            </span>
                            <span class="text-muted text-sm">bulan ini</span>
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="bi bi-tags-fill fs-2 text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

<!-- Recent Archives Card -->
<div class="card shadow mb-4 fade-in">
    <div class="card-header py-3 d-flex justify-content-between align-items-center">
        <h6 class="m-0 font-weight-bold text-white">Daftar Arsip Terbaru</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover" id="tabel-arsip">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Judul Arsip</th>
                        <th>Kategori</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>1</td>
                        <td>Surat Keputusan Kepala Desa</td>
                        <td><span class="badge bg-primary">Surat</span></td>
                        <td>15 Mar 2024</td>
                        <td><span class="badge bg-success">Aktif</span></td>
                        <td>
                            <button class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-eye"></i>
                            </button>
                            <button class="btn btn-sm btn-outline-warning">
                                <i class="bi bi-pencil"></i>
                            </button>
                        </td>
                    </tr>
                    <tr>
                        <td>2</td>
                        <td>Laporan Keuangan Bulanan</td>
                        <td><span class="badge bg-info">Laporan</span></td>
                        <td>14 Mar 2024</td>
                        <td><span class="badge bg-success">Aktif</span></td>
                        <td>
                            <button class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-eye"></i>
                            </button>
                            <button class="btn btn-sm btn-outline-warning">
                                <i class="bi bi-pencil"></i>
                            </button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="row fade-in">
    <div class="col-lg-6 mb-4">
        <div class="card">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-white">Aksi Cepat</h6>
            </div>
            <div class="card-body">
                <div class="row text-center">
    <div class="col-6 mb-3">
        <a href="<?= base_url('admin/arsip/new'); ?>" class="btn btn-outline-primary btn-lg p-3 w-100 h-100 d-flex flex-column justify-content-center align-items-center">
            <i class="bi bi-upload fs-3 d-block mb-2"></i>
            <span class="fw-bold">Upload</span>
        </a>
    </div>
    <div class="col-6 mb-3">
         <a href="<?= base_url('admin/arsip'); ?>" class="btn btn-outline-success btn-lg p-3 w-100 h-100 d-flex flex-column justify-content-center align-items-center">
            <i class="bi bi-search fs-3 d-block mb-2"></i>
            <span class="fw-bold">Cari</span>
        </a>
    </div>
</div>
            </div>
        </div>
    </div>
    
    <div class="col-lg-6 mb-4">
        <div class="card">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-white">Statistik Mingguan</h6>
            </div>
            <div class="card-body">
    <canvas id="myWeeklyChart"></canvas>
</div>
        </div>
    </div>
</div>

<?= $this->endSection(); ?>

<?= $this->section('page_scripts'); ?>
<script>
    $(document).ready(function() {
        // Ambil data chart yang sudah di-encode dari Controller
        const labels = <?= $chartLabels; ?>;
        const data = <?= $chartData; ?>;

        // Dapatkan elemen canvas
        const ctx = document.getElementById('myWeeklyChart');

        // Buat grafiknya!
        new Chart(ctx, {
            type: 'line', // Kita pakai 'line chart' untuk time-series
            data: {
                labels: labels,
                datasets: [{
                    label: 'Dokumen Diupload',
                    data: data,
                    fill: true,
                    // Warna dari template kamu
                    backgroundColor: 'rgba(52, 152, 219, 0.2)', 
                    borderColor: 'rgba(52, 152, 219, 1)',
                    tension: 0.1 // Bikin garisnya sedikit melengkung
                }]
            },
            options: {
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            // Pastikan sumbu Y hanya angka bulat
                            precision: 0 
                        }
                    }
                },
                plugins: {
                    legend: {
                        display: false // Sembunyikan label "Dokumen Diupload"
                    }
                }
            }
        });
    });
</script>
<?= $this->endSection(); ?>