<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\DokumenModel; // PANGGIL MODEL DOKUMEN
use App\Models\BagianModel;  // PANGGIL MODEL BAGIAN

class Dashboard extends BaseController
{
    protected $dokumenModel;
    protected $bagianModel;

    public function __construct()
    {
        // Buat instance model di constructor
        $this->dokumenModel = new DokumenModel();
        $this->bagianModel  = new BagianModel();
    }

    public function index()
{
    // --- AMBIL DATA STATISTIK KARTU (KODE LAMA) ---
    $totalArsip       = $this->dokumenModel->countAllResults();
    $totalBagian      = $this->bagianModel->countAllResults();
    $totalArsipMasuk  = $this->dokumenModel->where('bagian_id', 1)->countAllResults();
    $totalArsipKeluar = $this->dokumenModel->where('bagian_id', 2)->countAllResults();

    // ---------------------------------------------
    // --- LOGIKA BARU UNTUK GRAFIK MINGGUAN ---
    // ---------------------------------------------

    // 1. Siapkan array untuk 7 hari (label & data awal 0)
    $chartLabels = [];
    $dbData      = []; // Array sementara untuk mapping data

    for ($i = 6; $i >= 0; $i--) {
        $date = date('Y-m-d', strtotime("-$i days"));
        // Label: "24 Okt", "25 Okt", ...
        $chartLabels[] = date('d M', strtotime($date)); 
        // Data: inisialisasi 0 untuk setiap tanggal
        $dbData[$date] = 0; 
    }

    // 2. Ambil data asli dari Model
    $stats = $this->dokumenModel->getWeeklyUploadStats();

    // 3. Timpa data 0 dengan data asli dari database
    foreach ($stats as $stat) {
        if (isset($dbData[$stat->tanggal])) {
            $dbData[$stat->tanggal] = (int) $stat->total;
        }
    }

    // 4. Ubah array $dbData menjadi array data final
    $chartData = array_values($dbData);

    // --- KIRIM SEMUA DATA KE VIEW ---
    $data = [
        'title'             => 'Dashboard Admin',
        'totalArsip'        => $totalArsip,
        'totalBagian'       => $totalBagian,
        'totalArsipMasuk'   => $totalArsipMasuk,
        'totalArsipKeluar'  => $totalArsipKeluar,
        // Kirim data grafik (sudah di-encode jadi JSON)
        'chartLabels'       => json_encode($chartLabels), 
        'chartData'         => json_encode($chartData),
    ];

    return view('admin/dashboard_view', $data);
}
}