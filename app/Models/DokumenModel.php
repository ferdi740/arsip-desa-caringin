<?php

namespace App\Models;

use CodeIgniter\Model;

class DokumenModel extends Model
{
    protected $table            = 'dokumen';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'object';
    protected $useTimestamps    = true; // Otomatis isi created_at & updated_at

    // Sesuaikan dengan SEMUA kolom di migrasi kamu (kecuali id, created_at, updated_at)
    protected $allowedFields    = [
        'id_user',
        'bagian_id',
        'nama_dokumen',
        'tanggal_upload',
        'asal_dokumen',
        'deskripsi',
        'path_file',
        'identifier_1'
    ];

    /**
     * Fungsi khusus untuk mengambil data dokumen LENGKAP dengan detail
     * (JOIN dengan tabel users dan bagian)
     */
    public function getDokumenDetail()
    {
        // Query Builder
        return $this->db->table('dokumen')
            ->select('
                dokumen.*, 
                users.username, 
                bagian.nama_bagian
            ')
            ->join('users', 'users.id = dokumen.id_user')
            ->join('bagian', 'bagian.id = dokumen.bagian_id')
            ->orderBy('dokumen.id', 'DESC') // Tampilkan yang terbaru di atas
            ->get()
            ->getResult(); // Ambil semua hasil
    }
    public function getDetailById($id)
{
    return $this->db->table('dokumen')
        ->select('
            dokumen.*, 
            users.username, 
            bagian.nama_bagian
        ')
        ->join('users', 'users.id = dokumen.id_user')
        ->join('bagian', 'bagian.id = dokumen.bagian_id')
        ->where('dokumen.id', $id) // Hanya ambil 1 data
        ->get()
        ->getRow(); // Ambil satu baris hasil
}
    public function getWeeklyUploadStats()
{
    // Tentukan tanggal 6 hari yang lalu (total 7 hari termasuk hari ini)
    $sevenDaysAgo = date('Y-m-d', strtotime('-6 days'));

    return $this->db->table('dokumen')
        ->select('DATE(created_at) as tanggal, COUNT(id) as total')
        ->where('created_at >=', $sevenDaysAgo) // Hanya ambil 7 hari terakhir
        ->groupBy('DATE(created_at)') // Kelompokkan per hari
        ->orderBy('tanggal', 'ASC') // Urutkan dari yang terlama
        ->get()
        ->getResultObject(); // Ambil hasilnya sebagai object
}

}